<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoPaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    private function checkout(User $user, Product $product, int $qty = 2, string $channel = 'bca'): Order
    {
        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => $qty]])
            ->post('/cart/checkout', [
                'nama_pembeli' => 'Dina',
                'alamat' => 'Jalan Merdeka 10',
                'payment_channel' => $channel,
            ])
            ->assertRedirect();

        return Order::query()->latest('id')->firstOrFail();
    }

    public function test_checkout_requires_a_valid_payment_channel(): void
    {
        $product = Product::factory()->create(['stok' => 5]);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => 1]])
            ->post('/cart/checkout', ['nama_pembeli' => 'Dina', 'alamat' => 'Jl. A'])
            ->assertSessionHasErrors('payment_channel');

        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => 1]])
            ->post('/cart/checkout', ['nama_pembeli' => 'Dina', 'alamat' => 'Jl. A', 'payment_channel' => 'bitcoin'])
            ->assertSessionHasErrors('payment_channel');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(5, $product->fresh()->stok);
    }

    public function test_checkout_redirects_to_payment_page_and_reserves_stock(): void
    {
        $product = Product::factory()->create(['stok' => 5]);
        $user = User::factory()->create(['role' => 'user']);

        $order = $this->checkout($user, $product, 2);

        $this->get('/user/orders/'.$order->id.'/pay')
            ->assertOk()
            ->assertSee('Selesaikan pembayaran')
            ->assertSee($order->payment_reference)
            ->assertSee('BCA Virtual Account');

        $this->assertSame(3, $product->fresh()->stok);
    }

    public function test_each_payment_method_renders_its_own_instructions(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        foreach (['qris' => 'Kode QR demo', 'gopay' => 'Kode referensi tagihan', 'mandiri' => 'Nomor Virtual Account'] as $channel => $expected) {
            $order = $this->checkout($user, Product::factory()->create(['stok' => 5]), 1, $channel);

            $this->get('/user/orders/'.$order->id.'/pay')->assertOk()->assertSee($expected);
        }
    }

    public function test_simulated_payment_marks_order_paid_and_shows_in_admin(): void
    {
        $product = Product::factory()->create(['stok' => 5]);
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->checkout($user, $product, 2);

        $this->actingAs($user)
            ->post('/user/orders/'.$order->id.'/pay')
            ->assertRedirect('/user/orders/'.$order->id)
            ->assertSessionHas('status');

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('diproses', $order->status);
        $this->assertNotNull($order->paid_at);
        $this->assertSame(3, $product->fresh()->stok);

        $this->actingAs($admin)
            ->get('/admin/orders')
            ->assertOk()
            ->assertSee('#'.$order->id)
            ->assertSee($product->nama)
            ->assertSee('Lunas');

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Perlu diproses');
    }

    public function test_paying_twice_is_harmless(): void
    {
        $product = Product::factory()->create(['stok' => 5]);
        $user = User::factory()->create(['role' => 'user']);
        $order = $this->checkout($user, $product, 1);

        $this->post('/user/orders/'.$order->id.'/pay');
        $paidAt = $order->fresh()->paid_at;
        $this->post('/user/orders/'.$order->id.'/pay')->assertRedirect();

        $this->assertEquals($paidAt, $order->fresh()->paid_at);
        $this->assertSame(4, $product->fresh()->stok);
    }

    public function test_user_cancel_restores_stock_once(): void
    {
        $product = Product::factory()->create(['stok' => 5]);
        $user = User::factory()->create(['role' => 'user']);
        $order = $this->checkout($user, $product, 3);
        $this->assertSame(2, $product->fresh()->stok);

        $this->post('/user/orders/'.$order->id.'/cancel')->assertRedirect();
        $this->post('/user/orders/'.$order->id.'/cancel')->assertSessionHasErrors('payment');

        $order->refresh();
        $this->assertSame('dibatalkan', $order->status);
        $this->assertSame('cancelled', $order->payment_status);
        $this->assertSame(5, $product->fresh()->stok);
    }

    public function test_paid_order_cannot_be_cancelled_by_user(): void
    {
        $product = Product::factory()->create(['stok' => 5]);
        $user = User::factory()->create(['role' => 'user']);
        $order = $this->checkout($user, $product, 1);
        $this->post('/user/orders/'.$order->id.'/pay');

        $this->post('/user/orders/'.$order->id.'/cancel')->assertSessionHasErrors('payment');

        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame(4, $product->fresh()->stok);
    }

    public function test_overdue_orders_expire_and_restore_stock(): void
    {
        $product = Product::factory()->create(['stok' => 5]);
        $user = User::factory()->create(['role' => 'user']);
        $order = $this->checkout($user, $product, 2);
        $order->update(['payment_expires_at' => now()->subMinute()]);

        $this->artisan('orders:expire-unpaid')->assertSuccessful();
        $this->artisan('orders:expire-unpaid')->assertSuccessful();

        $order->refresh();
        $this->assertSame('dibatalkan', $order->status);
        $this->assertSame('expired', $order->payment_status);
        $this->assertSame(5, $product->fresh()->stok);

        $this->post('/user/orders/'.$order->id.'/pay')
            ->assertRedirect('/user/orders/'.$order->id)
            ->assertSessionHasErrors('payment');
        $this->assertSame('expired', $order->fresh()->payment_status);
    }

    public function test_expired_order_is_cancelled_when_user_tries_to_pay_it(): void
    {
        $product = Product::factory()->create(['stok' => 5]);
        $user = User::factory()->create(['role' => 'user']);
        $order = $this->checkout($user, $product, 2);
        $order->update(['payment_expires_at' => now()->subMinute()]);

        $this->post('/user/orders/'.$order->id.'/pay')->assertSessionHasErrors('payment');

        $this->assertSame('expired', $order->fresh()->payment_status);
        $this->assertSame(5, $product->fresh()->stok);
    }

    public function test_admin_can_confirm_or_cancel_pending_orders(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $productA = Product::factory()->create(['stok' => 5]);
        $productB = Product::factory()->create(['stok' => 5]);
        $orderA = $this->checkout($user, $productA, 2);
        $orderB = $this->checkout($user, $productB, 2);

        $this->actingAs($admin)
            ->patch('/admin/orders/'.$orderA->id.'/payment-status', ['payment_status' => 'paid'])
            ->assertSessionHas('status');
        $this->patch('/admin/orders/'.$orderB->id.'/payment-status', ['payment_status' => 'cancelled'])
            ->assertSessionHas('status');

        $this->assertSame('paid', $orderA->fresh()->payment_status);
        $this->assertSame(3, $productA->fresh()->stok);
        $this->assertSame('dibatalkan', $orderB->fresh()->status);
        $this->assertSame(5, $productB->fresh()->stok);

        $this->patch('/admin/orders/'.$orderB->id.'/status', ['status' => 'diproses'])
            ->assertSessionHasErrors('status');
        $this->patch('/admin/orders/'.$orderA->id.'/payment-status', ['payment_status' => 'cancelled'])
            ->assertSessionHasErrors('payment_status');
    }

    public function test_admin_order_list_can_be_filtered_by_status(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $paid = $this->checkout($user, Product::factory()->create(['nama' => 'Produk Lunas', 'stok' => 5]), 1);
        $this->post('/user/orders/'.$paid->id.'/pay');
        $this->checkout($user, Product::factory()->create(['nama' => 'Produk Menunggu', 'stok' => 5]), 1);

        $this->actingAs($admin)
            ->get('/admin/orders?status=diproses')
            ->assertOk()
            ->assertSee('Produk Lunas')
            ->assertDontSee('Produk Menunggu');
    }

    public function test_other_users_cannot_pay_or_cancel_an_order(): void
    {
        $product = Product::factory()->create(['stok' => 5]);
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);
        $order = $this->checkout($owner, $product, 1);

        $this->actingAs($other)->get('/user/orders/'.$order->id.'/pay')->assertForbidden();
        $this->actingAs($other)->post('/user/orders/'.$order->id.'/pay')->assertForbidden();
        $this->actingAs($other)->post('/user/orders/'.$order->id.'/cancel')->assertForbidden();

        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_simulation_is_disabled_when_demo_mode_is_off(): void
    {
        config(['services.payment.demo' => false]);
        $product = Product::factory()->create(['stok' => 5]);
        $user = User::factory()->create(['role' => 'user']);
        $order = $this->checkout($user, $product, 1);

        $this->post('/user/orders/'.$order->id.'/pay')->assertNotFound();
        $this->assertSame('pending', $order->fresh()->payment_status);
    }
}

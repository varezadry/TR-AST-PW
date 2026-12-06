<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderPaymentsAndSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_can_search_filter_by_category_and_price(): void
    {
        $category = Category::factory()->create(['nama' => 'Ruang Makan']);
        Product::factory()->create([
            'nama' => 'Meja Makan Jati',
            'harga' => 2500000,
            'kategori_id' => $category->id,
        ]);
        Product::factory()->create([
            'nama' => 'Kursi Tamu',
            'harga' => 900000,
        ]);

        $this->get('/products?q=Meja&category_id='.$category->id.'&min_price=2000000&max_price=3000000')
            ->assertOk()
            ->assertSee('Meja Makan Jati')
            ->assertDontSee('Kursi Tamu');
    }

    public function test_checkout_includes_shipping_fee_in_order_total(): void
    {
        config(['services.shipping.flat_rate' => 25000]);
        $product = Product::factory()->create(['harga' => 100000, 'stok' => 2]);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => 1]])
            ->post('/cart/checkout', [
                'nama_pembeli' => 'Dina',
                'alamat' => 'Jalan Merdeka 10',
                'payment_channel' => 'bca',
            ])
            ->assertRedirect();

        $order = Order::query()->firstOrFail();
        $this->assertSame('25000.00', $order->ongkir);
        $this->assertSame('125000.00', $order->total_harga);
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame('virtual_account', $order->payment_method);
        $this->assertSame('bca', $order->payment_channel);
        $this->assertNotEmpty($order->payment_reference);
        $this->assertNotNull($order->payment_expires_at);
        $this->assertSame('pending', $order->status);
    }

    public function test_checkout_page_shows_shipping_and_summary(): void
    {
        config(['services.shipping.flat_rate' => 25000]);
        $product = Product::factory()->create(['harga' => 100000]);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => 1]])
            ->get('/cart/checkout')
            ->assertOk()
            ->assertSee('Ringkasan pesanan')
            ->assertSee('Ongkos kirim')
            ->assertSee('Rp125.000');
    }

    public function test_admin_can_update_fulfillment_status_only_after_payment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->makeOrder();

        $this->actingAs($admin)
            ->patch('/admin/orders/'.$order->id.'/status', ['status' => 'dikirim'])
            ->assertSessionHasErrors('status');

        $order->update(['payment_status' => 'paid']);

        $this->actingAs($admin)
            ->patch('/admin/orders/'.$order->id.'/status', ['status' => 'dikirim'])
            ->assertSessionHas('status');

        $this->assertSame('dikirim', $order->fresh()->status);

        $this->actingAs($admin)
            ->get('/admin/orders')
            ->assertOk()
            ->assertSee('Kelola pesanan');
    }

    public function test_user_can_only_view_their_own_order(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $order = $this->makeOrder(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->get('/user/orders/'.$order->id)
            ->assertOk()
            ->assertSee('Status pesanan')
            ->assertSee('Ongkos kirim');

        $this->actingAs($otherUser)
            ->get('/user/orders/'.$order->id)
            ->assertForbidden();
    }

    public function test_admin_dashboard_omzet_counts_only_paid_orders_today(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->makeOrder(['total_harga' => 250000, 'payment_status' => 'paid', 'paid_at' => now()]);
        $this->makeOrder(['total_harga' => 990000, 'payment_status' => 'unpaid']);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Rp250.000')
            ->assertDontSee('Rp1.240.000');
    }

    private function makeOrder(array $attributes = []): Order
    {
        $userId = $attributes['user_id'] ?? User::factory()->create(['role' => 'user'])->id;

        return Order::create(array_merge([
            'nama_pembeli' => 'Test Buyer',
            'alamat' => 'Jalan Contoh 1',
            'total_harga' => 275000,
            'ongkir' => 25000,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'user_id' => $userId,
        ], $attributes));
    }
}
<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManualPaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_upload_private_payment_proof(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['role' => 'user']);
        $order = $this->makeOrder($user);

        $this->actingAs($user)
            ->post('/user/orders/'.$order->id.'/payment-proof', [
                'payment_proof' => UploadedFile::fake()->image('transfer.jpg'),
            ])
            ->assertRedirect('/user/orders/'.$order->id)
            ->assertSessionHas('status');

        $order->refresh();
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame('bank_transfer', $order->payment_method);
        Storage::disk('local')->assertExists($order->payment_proof);
    }

    public function test_user_cannot_submit_proof_for_another_users_order(): void
    {
        Storage::fake('local');
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $order = $this->makeOrder($owner);

        $this->actingAs($otherUser)
            ->post('/user/orders/'.$order->id.'/payment-proof', [
                'payment_proof' => UploadedFile::fake()->image('transfer.jpg'),
            ])
            ->assertForbidden();

        $this->assertNull($order->fresh()->payment_proof);
    }

    public function test_admin_confirms_payment_and_starts_fulfillment(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['role' => 'user']);
        $order = $this->makeOrder($user, ['payment_proof' => 'payment-proofs/transfer.jpg']);
        Storage::disk('local')->put($order->payment_proof, 'proof');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch('/admin/orders/'.$order->id.'/payment-status', ['payment_status' => 'paid'])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
            'status' => 'diproses',
        ]);
        $this->assertNotNull($order->fresh()->paid_at);
    }

    public function test_admin_cannot_confirm_payment_without_proof(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $order = $this->makeOrder($user);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch('/admin/orders/'.$order->id.'/payment-status', ['payment_status' => 'paid'])
            ->assertSessionHasErrors('payment_status');

        $this->assertSame('unpaid', $order->fresh()->payment_status);
    }

    public function test_only_admin_can_download_payment_proof(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['role' => 'user']);
        $order = $this->makeOrder($user, ['payment_proof' => 'payment-proofs/transfer.pdf']);
        Storage::disk('local')->put($order->payment_proof, 'proof');

        $this->actingAs($user)
            ->get('/admin/orders/'.$order->id.'/payment-proof')
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get('/admin/orders/'.$order->id.'/payment-proof')
            ->assertOk();
    }

    private function makeOrder(User $user, array $attributes = []): Order
    {
        return Order::create(array_merge([
            'nama_pembeli' => $user->name,
            'alamat' => 'Jalan Contoh 1',
            'total_harga' => 275000,
            'ongkir' => 25000,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_method' => 'bank_transfer',
            'user_id' => $user->id,
        ], $attributes));
    }
}
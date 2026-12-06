<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductCartAndAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_and_product_detail_render_database_products(): void
    {
        $product = Product::factory()->create([
            'nama' => 'Meja Jati',
            'harga' => 1250000,
        ]);

        $this->get('/products')
            ->assertOk()
            ->assertSee('Meja Jati')
            ->assertSee('1.250.000');

        $this->get('/products/'.$product->id)
            ->assertOk()
            ->assertSee('Meja Jati')
            ->assertSee($product->category->nama);
    }

    public function test_only_admin_can_manage_products(): void
    {
        $this->get('/admin/products')->assertRedirect('/login');

        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->get('/admin/products')
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get('/admin/products')
            ->assertOk();
    }

    public function test_admin_can_create_product_and_store_image(): void
    {
        Storage::fake('public');
        $category = Category::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/products', [
                'nama' => 'Kursi Anyam',
                'deskripsi' => 'Kursi kayu untuk ruang makan.',
                'harga' => '1500000.00',
                'stok' => 4,
                'kategori_id' => $category->id,
                'gambar' => UploadedFile::fake()->image('kursi.jpg'),
            ])
            ->assertRedirect('/admin/products');
        $product = Product::query()->where('nama', 'Kursi Anyam')->firstOrFail();
        $this->assertSame($category->id, $product->kategori_id);
        Storage::disk('public')->assertExists($product->gambar);
    }

    public function test_admin_can_update_and_delete_product(): void
    {
        Storage::fake('public');
        $category = Category::factory()->create();
        $product = Product::factory()->create(['gambar' => 'images/old.jpg']);
        Storage::disk('public')->put($product->gambar, 'old image');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put('/admin/products/'.$product->id, [
                'nama' => 'Meja Revisi',
                'deskripsi' => 'Kayu solid.',
                'harga' => '2100000.00',
                'stok' => 7,
                'kategori_id' => $category->id,
                'gambar' => UploadedFile::fake()->image('meja-baru.png'),
            ])
            ->assertRedirect('/admin/products');

        $product->refresh();
        $this->assertSame('Meja Revisi', $product->nama);
        $this->assertSame(7, $product->stok);
        Storage::disk('public')->assertMissing('images/old.jpg');
        Storage::disk('public')->assertExists($product->gambar);

        $this->delete('/admin/products/'.$product->id)
            ->assertRedirect('/admin/products');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($product->gambar);
    }

    public function test_admin_cannot_delete_a_product_in_order_history(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create(['role' => 'user']);
        $order = Order::create([
            'nama_pembeli' => $user->name,
            'alamat' => 'Jalan Melati 10',
            'total_harga' => $product->harga,
            'status' => 'pending',
            'user_id' => $user->id,
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'nama_produk' => $product->nama,
            'harga_satuan' => $product->harga,
            'jumlah' => 1,
            'subtotal' => $product->harga,
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->delete('/admin/products/'.$product->id)
            ->assertSessionHasErrors('product');

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_user_can_add_product_to_session_cart(): void
    {
        $product = Product::factory()->create(['stok' => 3]);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->post('/cart/items', [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertRedirect('/cart')
            ->assertSessionHas('cart', [$product->id => 2]);

        $this->get('/cart')->assertOk()->assertSee($product->nama);
    }

    public function test_checkout_creates_order_items_and_decrements_stock(): void
    {
        config(['services.shipping.flat_rate' => 25000]);
        $product = Product::factory()->create([
            'harga' => '1250.50',
            'stok' => 4,
        ]);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => 2]])
            ->post('/cart/checkout', [
                'nama_pembeli' => 'Rina',
                'alamat' => 'Jalan Melati 10',
                'payment_channel' => 'qris',
            ])
            ->assertRedirect()
            ->assertSessionMissing('cart');

        $order = Order::query()->with('items')->firstOrFail();
        $this->assertSame('25000.00', $order->ongkir);
        $this->assertSame('27501.00', $order->total_harga);
        $this->assertSame(1, $order->items->count());
        $this->assertSame(2, $order->items->first()->jumlah);
        $this->assertTrue($order->user->is($user));
        $this->assertTrue($order->items->first()->product->is($product));
        $this->assertSame(2, $product->fresh()->stok);
    }

    public function test_checkout_rejects_insufficient_stock_without_partial_order(): void
    {
        $product = Product::factory()->create(['stok' => 1]);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => 2]])
            ->post('/cart/checkout', [
                'nama_pembeli' => 'Rina',
                'alamat' => 'Jalan Melati 10',
                'payment_channel' => 'qris',
            ])
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $product->fresh()->stok);
    }
}
<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductPresentationAndReviewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_uploads_webp_images_scaled_down_with_product_specs(): void
    {
        Storage::fake('public');
        $category = Category::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/products', [
                'nama' => 'Meja WebP',
                'deskripsi' => 'Meja kayu solid.',
                'harga' => 2500000,
                'stok' => 2,
                'kategori_id' => $category->id,
                'jenis_kayu' => 'Jati',
                'dimensi' => '140 × 70 × 75 cm',
                'berat' => '28.50',
                'gambar' => UploadedFile::fake()->image('meja.jpg', 1600, 900),
                'galeri' => [UploadedFile::fake()->image('detail.png', 1400, 900)],
            ])
            ->assertRedirect('/admin/products');

        $product = Product::query()->where('nama', 'Meja WebP')->firstOrFail();
        $this->assertSame('Jati', $product->jenis_kayu);
        $this->assertSame('140 × 70 × 75 cm', $product->dimensi);
        $this->assertStringEndsWith('.webp', $product->gambar);
        $this->assertCount(1, $product->galeri);

        $imagePath = Storage::disk('public')->path($product->gambar);
        $imageInfo = getimagesize($imagePath);
        $this->assertSame('image/webp', $imageInfo['mime']);
        $this->assertLessThanOrEqual(1200, max($imageInfo[0], $imageInfo[1]));
        Storage::disk('public')->assertExists($product->galeri[0]);
    }

    public function test_admin_upload_rejects_images_with_excessive_dimensions(): void
    {
        Storage::fake('public');
        $category = Category::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/products', [
                'nama' => 'Foto Terlalu Besar',
                'harga' => 100000,
                'stok' => 1,
                'kategori_id' => $category->id,
                'gambar' => UploadedFile::fake()->image('oversized.jpg', 4001, 100),
            ])
            ->assertSessionHasErrors('gambar');

        $this->assertDatabaseMissing('products', ['nama' => 'Foto Terlalu Besar']);
    }

    public function test_catalog_filters_by_wood_material(): void
    {
        Product::factory()->create([
            'nama' => 'Meja Jati',
            'jenis_kayu' => 'Jati',
        ]);
        Product::factory()->create([
            'nama' => 'Kursi Mahoni',
            'jenis_kayu' => 'Mahoni',
        ]);

        $this->get('/products?jenis_kayu=Jati')
            ->assertOk()
            ->assertSee('Meja Jati')
            ->assertDontSee('Kursi Mahoni');
    }

    public function test_only_user_with_paid_purchase_can_review_and_update_their_review(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create(['role' => 'user']);
        $order = Order::create([
            'nama_pembeli' => $user->name,
            'alamat' => 'Jalan Melati 10',
            'total_harga' => $product->harga,
            'ongkir' => 0,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'user_id' => $user->id,
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'nama_produk' => $product->nama,
            'harga_satuan' => $product->harga,
            'jumlah' => 1,
            'subtotal' => $product->harga,
        ]);

        $this->actingAs($user)
            ->post('/products/'.$product->id.'/reviews', ['rating' => 5, 'ulasan' => 'Produk sangat bagus'])
            ->assertForbidden();

        $order->update(['payment_status' => 'paid']);

        $this->post('/products/'.$product->id.'/reviews', ['rating' => 5, 'ulasan' => 'Produk sangat bagus'])
            ->assertRedirect();
        $this->post('/products/'.$product->id.'/reviews', ['rating' => 4, 'ulasan' => 'Produk masih sangat bagus'])
            ->assertRedirect();

        $this->assertDatabaseCount('product_reviews', 1);
        $this->assertSame(4, ProductReview::query()->firstOrFail()->rating);
        $this->get('/products/'.$product->id)
            ->assertOk()
            ->assertSee('Spesifikasi')
            ->assertSee('Produk masih sangat bagus');
    }

    public function test_admin_cannot_use_user_cart_or_review_actions(): void
    {
        $product = Product::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/products/'.$product->id)
            ->assertOk()
            ->assertSee('Ulasan hanya dapat diberikan oleh user')
            ->assertDontSee('Masuk untuk menulis ulasan');

        $this->post('/products/'.$product->id.'/reviews', [
            'rating' => 5,
            'ulasan' => 'Ulasan admin tidak diperbolehkan.',
        ])->assertForbidden();

        $this->get('/cart')->assertForbidden();
        $this->get('/user/dashboard')->assertForbidden();
        $this->assertDatabaseCount('product_reviews', 0);
    }

    public function test_failed_login_sets_global_error_flash(): void
    {
        $this->post('/login', [
            'email' => 'wrong@example.com',
            'password' => 'incorrect-password',
        ])
            ->assertRedirect('/login')
            ->assertSessionHas('error', 'Email atau kata sandi tidak sesuai.');

        $this->get('/login')->assertSee('Email atau kata sandi tidak sesuai.');
    }
}

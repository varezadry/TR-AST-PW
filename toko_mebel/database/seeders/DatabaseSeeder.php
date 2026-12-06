<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminEmail = config('auth.admin.email');
        $adminPassword = config('auth.admin.password');

        if (filled($adminPassword)) {
            $admin = User::query()->where('role', 'admin')->first();

            if ($admin) {
                $admin->forceFill([
                    'email' => $adminEmail,
                    'password' => $adminPassword,
                ])->save();
            } else {
                User::create([
                    'name' => 'Administrator',
                    'email' => $adminEmail,
                    'password' => $adminPassword,
                    'role' => 'admin',
                ]);
            }
        }

        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'RuangKayuDemo2026!',
                'role' => 'user',
            ],
        );

        $livingRoom = Category::query()->firstOrCreate(
            ['slug' => 'ruang-tamu'],
            ['nama' => 'Ruang Tamu'],
        );
        $diningRoom = Category::query()->firstOrCreate(
            ['slug' => 'ruang-makan'],
            ['nama' => 'Ruang Makan'],
        );
        $bedroom = Category::query()->firstOrCreate(
            ['slug' => 'kamar-tidur'],
            ['nama' => 'Kamar Tidur'],
        );

        Product::query()->firstOrCreate(
            ['nama' => 'Sofa Kayu Rona'],
            [
                'deskripsi' => 'Sofa berbingkai kayu solid dengan dudukan nyaman untuk ruang keluarga.',
                'dimensi' => '180 × 80 × 75 cm',
                'jenis_kayu' => 'Jati',
                'berat' => 28.5,
                'harga' => 4850000,
                'stok' => 4,
                'gambar' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1200&q=85',
                'kategori_id' => $livingRoom->id,
            ],
        );
        Product::query()->firstOrCreate(
            ['nama' => 'Kursi Makan Nara'],
            [
                'deskripsi' => 'Kursi makan minimalis dengan konstruksi kokoh dan profil yang ringan.',
                'dimensi' => '45 × 50 × 82 cm',
                'jenis_kayu' => 'Mahoni',
                'berat' => 8.0,
                'harga' => 1250000,
                'stok' => 10,
                'gambar' => 'https://images.unsplash.com/photo-1503602642458-232111445657?auto=format&fit=crop&w=1200&q=85',
                'kategori_id' => $diningRoom->id,
            ],
        );
        Product::query()->firstOrCreate(
            ['nama' => 'Meja Samping Aruna'],
            [
                'deskripsi' => 'Meja samping ringkas untuk menyimpan buku dan barang esensial.',
                'dimensi' => '50 × 40 × 55 cm',
                'jenis_kayu' => 'Jati',
                'berat' => 7.5,
                'harga' => 780000,
                'stok' => 6,
                'gambar' => 'https://images.unsplash.com/photo-1499933374294-4584851497cc?auto=format&fit=crop&w=1200&q=85',
                'kategori_id' => $bedroom->id,
            ],
        );

        foreach (['Sofa Kayu Rona', 'Kursi Makan Nara', 'Meja Samping Aruna'] as $name) {
            $product = Product::query()->where('nama', $name)->whereNull('jenis_kayu')->first();

            if ($product) {
                $product->update(match ($name) {
                    'Sofa Kayu Rona' => ['dimensi' => '180 × 80 × 75 cm', 'jenis_kayu' => 'Jati', 'berat' => 28.5],
                    'Kursi Makan Nara' => ['dimensi' => '45 × 50 × 82 cm', 'jenis_kayu' => 'Mahoni', 'berat' => 8.0],
                    default => ['dimensi' => '50 × 40 × 55 cm', 'jenis_kayu' => 'Jati', 'berat' => 7.5],
                });
            }
        }
    }
}

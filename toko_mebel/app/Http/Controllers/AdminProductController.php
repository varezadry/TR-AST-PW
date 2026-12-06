<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::query()->with('category')->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product,
            'categories' => Category::query()->orderBy('nama')->get(),
        ]);
    }

    public function store(StoreProductRequest $request, ProductImageOptimizer $imageOptimizer): RedirectResponse
    {
        $data = $request->validated();
        $galleryUploads = $data['galeri'] ?? [];
        unset($data['gambar'], $data['galeri']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $imageOptimizer->store($request->file('gambar'));
        }

        $data['galeri'] = collect($galleryUploads)
            ->map(fn ($upload) => $imageOptimizer->store($upload))
            ->all();

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->orderBy('nama')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product, ProductImageOptimizer $imageOptimizer): RedirectResponse
    {
        $data = $request->validated();
        $galleryUploads = $data['galeri'] ?? [];
        unset($data['gambar'], $data['galeri']);
        $oldImage = $product->gambar;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $imageOptimizer->store($request->file('gambar'));
        }

        if ($galleryUploads !== []) {
            $data['galeri'] = array_merge(
                $product->galeri ?? [],
                collect($galleryUploads)->map(fn ($upload) => $imageOptimizer->store($upload))->all(),
            );
        }

        $product->update($data);

        if (isset($data['gambar']) && $oldImage) {
            $imageOptimizer->delete($oldImage);
        }

        return redirect()->route('admin.products.index')
            ->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product, ProductImageOptimizer $imageOptimizer): RedirectResponse
    {
        if ($product->orderItems()->exists()) {
            return back()->withErrors([
                'product' => 'Produk sudah masuk ke pesanan dan tidak dapat dihapus. Atur stok menjadi 0 jika produk tidak dijual lagi.',
            ]);
        }

        $image = $product->gambar;
        $product->delete();

        if ($image) {
            $imageOptimizer->delete($image);
        }

        foreach ($product->galeri ?? [] as $galleryImage) {
            $imageOptimizer->delete($galleryImage);
        }

        return redirect()->route('admin.products.index')
            ->with('status', 'Produk berhasil dihapus.');
    }
}

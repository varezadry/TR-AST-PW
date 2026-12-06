<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'gte:min_price'],
            'jenis_kayu' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Product::query()->with('category');

        if ($filters['q'] ?? false) {
            $query->where(function ($query) use ($filters) {
                $query->where('nama', 'like', '%'.$filters['q'].'%')
                    ->orWhere('deskripsi', 'like', '%'.$filters['q'].'%');
            });
        }

        if ($filters['category_id'] ?? false) {
            $query->where('kategori_id', $filters['category_id']);
        }

        if (isset($filters['min_price'])) {
            $query->where('harga', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('harga', '<=', $filters['max_price']);
        }

        if ($filters['jenis_kayu'] ?? false) {
            $query->where('jenis_kayu', $filters['jenis_kayu']);
        }

        return view('products.index', [
            'products' => $query
                ->latest()
                ->paginate(12)
                ->withQueryString(),
            'categories' => Category::query()->orderBy('nama')->get(),
            'materials' => Product::query()->whereNotNull('jenis_kayu')->distinct()->orderBy('jenis_kayu')->pluck('jenis_kayu'),
            'filters' => $filters,
        ]);
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'reviews.user'])->loadAvg('reviews', 'rating')->loadCount('reviews');
        $userReview = null;
        $canReview = false;

        if (Auth::check() && Auth::user()->role === 'user') {
            $userReview = ProductReview::query()
                ->where('product_id', $product->id)
                ->where('user_id', Auth::id())
                ->first();
            $canReview = $product->orderItems()
                ->whereHas('order', fn ($query) => $query
                    ->where('user_id', Auth::id())
                    ->where('payment_status', 'paid'))
                ->exists();
        }

        return view('products.show', [
            'product' => $product,
            'canReview' => $canReview,
            'userReview' => $userReview,
        ]);
    }
}

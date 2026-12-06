<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductReviewRequest;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ProductReviewController extends Controller
{
    public function store(StoreProductReviewRequest $request, Product $product): RedirectResponse
    {
        $hasPaidPurchase = $product->orderItems()
            ->whereHas('order', fn ($query) => $query
                ->where('user_id', Auth::id())
                ->where('payment_status', 'paid'))
            ->exists();

        abort_unless($hasPaidPurchase, 403, 'Ulasan hanya tersedia untuk pembeli yang sudah membayar produk ini.');

        ProductReview::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => Auth::id()],
            $request->validated(),
        );

        return back()->with('status', 'Ulasan berhasil disimpan. Terima kasih!');
    }
}

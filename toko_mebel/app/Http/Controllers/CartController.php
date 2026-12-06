<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\Product;
use App\Support\PaymentChannels;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        return view('cart.index', $this->cartSummary($request));
    }

    public function add(AddToCartRequest $request): RedirectResponse
    {
        $product = Product::findOrFail($request->integer('product_id'));
        $cart = $request->session()->get('cart', []);
        $quantity = (int) $request->validated('quantity');
        $newQuantity = ($cart[$product->id] ?? 0) + $quantity;

        if ($newQuantity > $product->stok) {
            return back()->withErrors([
                'cart' => "Stok {$product->nama} yang tersedia hanya {$product->stok}.",
            ]);
        }

        $cart[$product->id] = $newQuantity;
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('status', 'Produk ditambahkan ke keranjang.');
    }

    public function remove(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('status', 'Produk dihapus dari keranjang.');
    }

    public function showCheckout(Request $request): View|RedirectResponse
    {
        if (empty($request->session()->get('cart', []))) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        return view('cart.checkout', $this->cartSummary($request) + [
            'channelGroups' => PaymentChannels::grouped(),
            'methodLabels' => PaymentChannels::METHODS,
        ]);
    }

    public function checkout(CheckoutRequest $request): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if ($cart === []) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        $order = DB::transaction(function () use ($cart, $request): Order {
            $order = Order::create([
                'nama_pembeli' => $request->validated('nama_pembeli'),
                'alamat' => $request->validated('alamat'),
                'total_harga' => 0,
                'ongkir' => $this->centsToAmount($this->amountToCents(config('services.shipping.flat_rate', 25000))),
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => PaymentChannels::methodOf($request->validated('payment_channel')),
                'payment_channel' => $request->validated('payment_channel'),
                'payment_expires_at' => now()->addHours((int) config('services.payment.expiry_hours', 24)),
                'user_id' => Auth::id(),
            ]);
            $totalCents = 0;

            foreach ($cart as $productId => $quantity) {
                $quantity = filter_var($quantity, FILTER_VALIDATE_INT, [
                    'options' => ['min_range' => 1, 'max_range' => 99],
                ]);
                $product = Product::query()->lockForUpdate()->find($productId);

                if (! $quantity || ! $product) {
                    throw ValidationException::withMessages([
                        'cart' => 'Keranjang berisi produk yang tidak lagi tersedia.',
                    ]);
                }

                $stockUpdated = Product::query()
                    ->whereKey($product->id)
                    ->where('stok', '>=', $quantity)
                    ->decrement('stok', $quantity);

                if (! $stockUpdated) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$product->nama} tidak mencukupi untuk pesanan ini.",
                    ]);
                }

                $unitCents = $this->amountToCents($product->harga);
                $subtotalCents = $unitCents * $quantity;
                $totalCents += $subtotalCents;

                $order->items()->create([
                    'product_id' => $product->id,
                    'nama_produk' => $product->nama,
                    'harga_satuan' => $this->centsToAmount($unitCents),
                    'jumlah' => $quantity,
                    'subtotal' => $this->centsToAmount($subtotalCents),
                ]);
            }

            $totalCents += $this->amountToCents($order->ongkir);
            $order->update([
                'total_harga' => $this->centsToAmount($totalCents),
                'payment_reference' => PaymentChannels::makeReference($order->payment_channel, $order->id),
            ]);

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('user.orders.pay', $order)
            ->with('status', "Pesanan #{$order->id} dibuat. Selesaikan pembayaran sebelum batas waktu.");
    }

    private function cartSummary(Request $request): array
    {
        $cart = collect($request->session()->get('cart', []))
            ->filter(fn ($quantity) => is_numeric($quantity) && (int) $quantity > 0);
        $products = Product::query()
            ->with('category')
            ->whereIn('id', $cart->keys())
            ->get()
            ->keyBy('id');
        $totalCents = 0;
        $items = $cart->map(function ($quantity, $productId) use ($products, &$totalCents) {
            $product = $products->get($productId);

            if (! $product) {
                return null;
            }

            $quantity = (int) $quantity;
            $unitCents = $this->amountToCents($product->harga);
            $subtotalCents = $unitCents * $quantity;
            $totalCents += $subtotalCents;

            return [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $this->centsToAmount($subtotalCents),
            ];
        })->filter()->values();
        $shippingCents = $items->isEmpty()
            ? 0
            : $this->amountToCents(config('services.shipping.flat_rate', 25000));

        return [
            'items' => $items,
            'subtotal' => $this->centsToAmount($totalCents),
            'ongkir' => $this->centsToAmount($shippingCents),
            'total' => $this->centsToAmount($totalCents + $shippingCents),
        ];
    }

    private function amountToCents(string|int|float $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', number_format((float) $amount, 2, '.', ''), 2), 2, '00');

        return ((int) $whole * 100) + (int) $fraction;
    }

    private function centsToAmount(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}

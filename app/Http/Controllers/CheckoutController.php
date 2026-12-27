<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutValidationException;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use App\Services\BiteshipService;
use App\Services\MidtransService;
use App\Services\OrderPaymentService;
use App\Services\OrderShipmentService;
use App\Support\SafeCache;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CheckoutController extends Controller
{
    public function index(
        Request $request,
        MidtransService $midtrans,
        OrderPaymentService $orderPaymentService,
        OrderShipmentService $orderShipmentService,
        BiteshipService $biteship
    ) {
        $orderPaymentService->cancelExpiredOrders();

        $cart = Cart::where('user_id', $request->user()->id)
            ->with('items.product')
            ->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanjamu masih kosong.');
        }

        if ($message = $this->unavailableItemMessage($cart)) {
            return redirect()->route('cart.index')->with('error', $message);
        }

        $subtotal = (int) $cart->items->sum('subtotal');
        $promoDiscounts = Promotion::available($request->user()->id)
            ->where('min_purchase', '<=', $subtotal)
            ->orderBy('id')
            ->get(['code', 'type', 'value', 'min_purchase', 'max_discount'])
            ->map(fn (Promotion $promo) => [
                'code' => $promo->code,
                'discount' => $promo->calculateDiscount($subtotal),
                'shipping_limit' => $promo->type === 'free_shipping' ? $promo->value : null,
            ]);

        return Inertia::render('Customer/Checkout', [
            'cart' => $cart,
            'promoDiscounts' => $promoDiscounts,
            'user' => $request->user(),
            'midtransConfigured' => $midtrans->isConfigured(),
            'biteshipConfigured' => $biteship->isConfigured(),
            'biteshipTestMode' => $biteship->isTestMode(),
            'fallbackCouriers' => OrderShipmentService::fallbackCouriers(),
            'totalWeight' => $orderShipmentService->calculateCartWeight($cart),
        ]);
    }

    public function searchAreas(Request $request, BiteshipService $biteship): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\pN\s,.\-\/]+$/u'],
        ], [
            'q.regex' => 'Kata kunci pencarian area hanya boleh berisi huruf, angka, spasi, koma, titik, atau tanda hubung.',
        ]);

        if (! $biteship->isConfigured()) {
            return response()->json(['success' => true, 'areas' => []]);
        }

        try {
            return response()->json([
                'success' => true,
                'areas' => $biteship->searchAreas(trim((string) $validated['q'])),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Biteship pencarian area gagal', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat daftar area pengiriman saat ini.',
                'areas' => [],
            ], 422);
        }
    }

    public function rates(
        Request $request,
        BiteshipService $biteship,
        OrderShipmentService $orderShipmentService
    ): JsonResponse {
        $validated = $request->validate([
            'destination_postal_code' => 'nullable|string|max:10',
            'destination_area_id' => 'nullable|string|max:100',
            'couriers' => 'nullable|string|max:200',
        ]);

        $postal = preg_replace('/\D/', '', (string) ($validated['destination_postal_code'] ?? ''));
        $areaId = trim((string) ($validated['destination_area_id'] ?? ''));

        if ($areaId === '' && strlen($postal) < 5) {
            return response()->json([
                'success' => false,
                'message' => 'Masukkan kode pos 5 digit atau pilih area tujuan terlebih dahulu.',
                'rates' => [],
            ], 422);
        }

        $cart = Cart::where('user_id', $request->user()->id)
            ->with('items.product')
            ->first();

        if (! $cart || $cart->items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang belanjamu masih kosong.',
                'rates' => [],
            ], 422);
        }

        $totalWeight = $orderShipmentService->calculateCartWeight($cart);

        try {
            $rates = $biteship->getRates([
                'destination_postal_code' => $postal !== '' ? (int) $postal : 0,
                'destination_area_id' => $areaId,
                'couriers' => $validated['couriers'] ?? null,
                'items' => $this->buildCartRateItems($cart),
            ]);

            return response()->json([
                'success' => true,
                'rates' => $rates,
                'weight' => $totalWeight,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Biteship cek ongkir gagal', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghitung tarif pengiriman saat ini. Silakan periksa kode pos atau coba lagi.',
                'rates' => [],
            ], 422);
        }
    }

    public function store(
        Request $request,
        MidtransService $midtrans,
        OrderPaymentService $orderPaymentService,
        BiteshipService $biteship
    ) {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:100',
            'shipping_province' => 'required|string|max:100',
            'shipping_postal_code' => 'required|string|max:10',
            'shipping_area_id' => 'nullable|string|max:100',
            'shipping_courier' => 'required|string|max:50',
            'shipping_service' => 'required|string|max:50',
            'expected_shipping_cost' => 'nullable|integer|min:0',
            'expected_total' => 'nullable|integer|min:0',
            'payment_method' => 'required|in:qris,bca_va',
            'notes' => 'nullable|string|max:1000',
            'promo_code' => 'nullable|string|max:50',
        ]);

        // Release stock from any expired unpaid Midtrans orders before validating stock.
        $orderPaymentService->cancelExpiredOrders();

        $cart = Cart::where('user_id', $request->user()->id)->with('items.product')->first();
        if (! $cart || $cart->items->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        if ($message = $this->unavailableItemMessage($cart)) {
            return redirect()->route('cart.index')->with('error', $message);
        }

        // A slow courier response must not hold the cart or promotion lock.
        try {
            $shippingCost = $this->resolveShippingCost($request, $cart, $biteship);
        } catch (CheckoutValidationException $e) {
            return back()->with('error', $e->getMessage());
        }
        if ($request->filled('expected_shipping_cost') && $request->integer('expected_shipping_cost') !== $shippingCost) {
            return back()->with('error', 'Tarif pengiriman berubah. Cek ongkir lagi dan periksa total sebelum membayar.');
        }

        $paymentMethod = (string) $request->payment_method;
        $promoCode = $request->filled('promo_code')
            ? strtoupper(trim((string) $request->input('promo_code')))
            : null;

        DB::beginTransaction();
        try {
            // Serialize checkout for the same user so one cart cannot be ordered twice.
            $lockedCart = Cart::whereKey($cart->id)->lockForUpdate()->first();
            if (! $lockedCart) {
                throw new CheckoutValidationException('Keranjang kosong.');
            }

            // Wait for a concurrent cancellation before MySQL takes the first read snapshot.
            // This keeps the per-user redemption count in sync with the locked promotion.
            $promo = $promoCode !== null
                ? Promotion::where('code', $promoCode)->lockForUpdate()->first()
                : null;

            $lockedCart->load(['items' => fn ($query) => $query->lockForUpdate(), 'items.product']);
            if ($lockedCart->items->isEmpty()) {
                throw new CheckoutValidationException('Keranjang kosong.');
            }

            if ($this->cartSnapshot($cart) !== $this->cartSnapshot($lockedCart)) {
                throw new CheckoutValidationException('Isi keranjang berubah. Periksa kembali pesanan dan ongkir sebelum membayar.');
            }

            $subtotal = (int) $lockedCart->items->sum('subtotal');
            $discountAmount = 0;
            $promotionId = null;
            $promotionSlot = null;

            if ($promo && $promo->isValid($request->user()->id) && $subtotal >= $promo->min_purchase) {
                $nextSlot = $promo->nextAvailableRedemptionSlotForUser($request->user()->id);
                $withinUserLimit = $promo->per_user_limit <= 0 || $nextSlot <= $promo->per_user_limit;

                if ($withinUserLimit) {
                    $promotionId = $promo->id;
                    $promotionSlot = $nextSlot;
                    $discountAmount = $promo->calculateDiscount($subtotal, $shippingCost);
                }
            }

            $total = max(0, $subtotal - $discountAmount + $shippingCost);
            if ($request->filled('expected_total') && $request->integer('expected_total') !== $total) {
                throw new CheckoutValidationException('Total pesanan berubah. Periksa isi keranjang, kode promo, dan ongkir sebelum membayar.');
            }

            if ($promo && $promotionId !== null) {
                $promo->increment('usage_count');
            }

            $order = Order::create([
                'order_number' => 'NP-'.strtoupper(Str::random(8)),
                'user_id' => $request->user()->id,
                'promotion_id' => $promotionId,
                'promotion_slot' => $promotionSlot,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'shipping_name' => $request->shipping_name,
                'shipping_phone' => $request->shipping_phone,
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_province' => $request->shipping_province,
                'shipping_postal_code' => $request->shipping_postal_code,
                'shipping_area_id' => $request->shipping_area_id,
                'shipping_courier' => $request->shipping_courier,
                'shipping_service' => $request->shipping_service,
                'notes' => $request->notes,
            ]);

            // Reserve products in the same order as cancellation, regardless of cart insertion order.
            foreach ($lockedCart->items->sortBy('product_id') as $item) {
                $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
                if ($product?->status !== 'active') {
                    throw new CheckoutValidationException($this->unavailableProductMessage($item));
                }
                if ($product->stock < $item->quantity) {
                    $available = $product->stock;
                    throw new CheckoutValidationException("Stok produk \"{$item->product?->name}\" tidak mencukupi (tersisa {$available}).");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $product->name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'variant_options' => $item->variant_options,
                    'subtotal' => $item->price * $item->quantity,
                ]);

                $product->decrement('stock', $item->quantity);
                $product->increment('sold_count', $item->quantity);
            }

            $isBcaVa = $paymentMethod === 'bca_va';
            $midtransResponse = $isBcaVa
                ? $midtrans->createBcaVaCharge($order)
                : $midtrans->createQrisCharge($order);

            // Midtrans returns expiry_time in Asia/Jakarta (+07:00) without offset.
            $expiredAt = ! empty($midtransResponse['expiry_time'])
                ? Carbon::parse($midtransResponse['expiry_time'], 'Asia/Jakarta')->utc()
                : now()->addMinutes(MidtransService::EXPIRY_MINUTES);

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $paymentMethod,
                'payment_channel' => $isBcaVa ? 'midtrans_bca_va' : 'midtrans_qris',
                'transaction_id' => $midtransResponse['transaction_id'] ?? null,
                'status' => 'pending',
                'amount' => $total,
                'midtrans_response' => $midtransResponse,
                'expired_at' => $expiredAt,
            ]);

            $lockedCart->items()->whereKey($lockedCart->items->modelKeys())->delete();
            DB::commit();
            SafeCache::forgetStorefrontAndAnalytics();

            $successMessage = $isBcaVa
                ? 'Pesanan dibuat! Selesaikan transfer BCA Virtual Account dalam 20 menit.'
                : 'Pesanan dibuat! Scan QRIS dalam 20 menit untuk menyelesaikan pembayaran.';

            return redirect()->route('orders.show', $order)
                ->with('success', $successMessage);
        } catch (CheckoutValidationException $e) {
            DB::rollBack();

            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::warning('Checkout Midtrans gagal', [
                'user_id' => $request->user()->id,
                'payment_method' => $paymentMethod,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Layanan pembayaran sedang sibuk atau mengalami gangguan. Silakan coba beberapa saat lagi.');
        }
    }

    private function unavailableItemMessage(Cart $cart): ?string
    {
        $item = $cart->items->first(fn (CartItem $item) => $item->product?->status !== 'active');

        return $item ? $this->unavailableProductMessage($item) : null;
    }

    private function unavailableProductMessage(CartItem $item): string
    {
        $name = $item->product?->name ?? 'Produk';

        return "{$name} sudah tidak tersedia. Hapus dari keranjang untuk melanjutkan.";
    }

    private function cartSnapshot(Cart $cart): array
    {
        return $cart->items->sortBy('id')->values()->map(fn ($item) => [
            $item->id, $item->product_id, $item->quantity, $item->price, $item->variant_options, $item->product?->weight,
        ])->all();
    }

    private function resolveShippingCost(Request $request, Cart $cart, BiteshipService $biteship): int
    {
        $courierCode = strtolower(trim((string) $request->shipping_courier));
        $serviceCode = strtolower(trim((string) $request->shipping_service));
        $postal = preg_replace('/\D/', '', (string) $request->shipping_postal_code);
        $areaId = trim((string) $request->input('shipping_area_id', ''));

        if ($biteship->isConfigured() && ($areaId !== '' || strlen($postal) >= 5)) {
            try {
                // Use the same courier list and cache key as the checkout quote.
                $rates = $biteship->getRates([
                    'destination_postal_code' => $postal !== '' ? (int) $postal : 0,
                    'destination_area_id' => $areaId,
                    'items' => $this->buildCartRateItems($cart),
                ]);
            } catch (\Throwable $e) {
                Log::warning('Fallback ongkir statis karena gagal cek tarif Biteship saat checkout', [
                    'error' => $e->getMessage(),
                ]);
                $rates = [];
            }

            if ($rates !== []) {
                $exactMatch = collect($rates)->first(
                    fn (array $r) => $r['courier_code'] === $courierCode && $r['courier_service_code'] === $serviceCode
                );
                if (! $exactMatch) {
                    throw new CheckoutValidationException('Layanan pengiriman yang dipilih tidak tersedia. Cek ongkir dan pilih layanan lain.');
                }

                return (int) $exactMatch['price'];
            }
        }

        return OrderShipmentService::fallbackPrice($courierCode);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildCartRateItems(Cart $cart): array
    {
        return $cart->items->map(function ($item) {
            return [
                'name' => $item->product?->name ?? 'K-Pop Merchandise',
                'description' => 'NAPIRIPU Merchandise',
                'value' => max(1, (int) $item->price),
                'length' => 20,
                'width' => 15,
                'height' => 5,
                'weight' => max(1, (int) ($item->product?->weight ?: OrderShipmentService::DEFAULT_ITEM_WEIGHT_GRAMS)),
                'quantity' => max(1, (int) $item->quantity),
            ];
        })->values()->all();
    }
}

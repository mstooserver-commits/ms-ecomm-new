<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ShippingMethod;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function __construct(
        protected CartService $cartService,
    ) {}

    public function calculateTotals(?int $shippingMethodId = null): array
    {
        $cart = $this->cartService->getCart()->load(['items.product', 'items.variant']);
        $subtotal = $cart->subtotal();
        $discount = $this->cartService->calculateDiscount($cart, $subtotal);
        $tax = $this->gstAmount($cart, $subtotal, $discount);
        $method = $shippingMethodId
            ? ShippingMethod::query()->where('is_active', true)->find($shippingMethodId)
            : ShippingMethod::defaultMethod();
        $shipping = $subtotal <= 0
            ? 0
            : ($method
                ? $method->priceFor($subtotal)
                : ($subtotal >= config('shop.free_shipping_threshold', 150) ? 0 : (float) config('shop.shipping_fee', 12.95)));

        $taxExtra = config('shop.tax_inclusive') ? 0 : $tax;

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'tax_inclusive' => (bool) config('shop.tax_inclusive'),
            'shipping' => $shipping,
            'shipping_method' => $method?->name,
            'total' => max(0, $subtotal - $discount + $taxExtra + $shipping),
            'cart' => $cart,
        ];
    }

    public function gstAmount($cart, float $subtotal, float $discount): float
    {
        if ($subtotal <= 0) {
            return 0;
        }

        $ratio = max(0, $subtotal - $discount) / $subtotal;
        $tax = 0;

        foreach ($cart->items as $item) {
            $line = (float) $item->unit_price * $item->quantity * $ratio;
            $rate = $this->gstRate((float) $item->unit_price);
            $tax += config('shop.tax_inclusive')
                ? $line - ($line * 100 / (100 + $rate))
                : $line * ($rate / 100);
        }

        return round($tax, 2);
    }

    public function gstRate(float $unitPrice): float
    {
        foreach (config('shop.gst_slabs', []) as $slab) {
            if ($slab['max'] === null || $unitPrice <= (float) $slab['max']) {
                return (float) $slab['rate'];
            }
        }

        return (float) config('shop.tax_rate', 5);
    }

    public function placeOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $totals = $this->calculateTotals(isset($data['shipping_method_id']) ? (int) $data['shipping_method_id'] : null);
            $cart = $totals['cart'];

            if ($cart->items->isEmpty()) {
                throw new \RuntimeException('Cart is empty.');
            }

            $walletUsed = 0;
            $user = Auth::user();

            if ($user && ($data['use_wallet'] ?? false)) {
                $walletUsed = min((float) $user->wallet_balance, $totals['total']);
            }

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => $user?->id,
                'guest_email' => $data['guest_email'] ?? null,
                'status' => OrderStatus::Pending,
                'payment_status' => PaymentStatus::Pending,
                'payment_method' => $data['payment_method'] ?? PaymentGateway::Cod->value,
                'currency' => $data['currency'] ?? config('shop.currency', 'INR'),
                'subtotal' => $totals['subtotal'],
                'discount_amount' => $totals['discount'],
                'tax_amount' => $totals['tax'],
                'shipping_amount' => $totals['shipping'],
                'wallet_used' => $walletUsed,
                'total' => $totals['total'] - $walletUsed,
                'coupon_code' => $cart->coupon_code,
                'shipping_address' => $data['shipping_address'],
                'billing_address' => $data['billing_address'] ?? $data['shipping_address'],
                'notes' => $data['notes'] ?? null,
                'shipping_method' => $totals['shipping_method'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $product = Product::query()->whereKey($item->product_id)->lockForUpdate()->first();
                $variant = $item->product_variant_id
                    ? ProductVariant::query()->whereKey($item->product_variant_id)->lockForUpdate()->first()
                    : null;

                if (! $product || ! $product->is_active) {
                    throw new \RuntimeException('A product in your bag is no longer available.');
                }

                $available = $variant ? (int) $variant->stock : (int) $product->stock;
                if ($available < $item->quantity) {
                    throw new \RuntimeException($product->name.' does not have enough stock.');
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'product_name' => $item->product->name,
                    'variant_label' => $item->variant
                        ? trim(($item->variant->size ?? '').' '.($item->variant->color ?? ''))
                        : null,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total' => $item->lineTotal(),
                ]);

                $item->product->increment('sales_count', $item->quantity);
                $item->product->decrement('stock', $item->quantity);
                if ($item->product_variant_id) {
                    $item->variant?->decrement('stock', $item->quantity);
                }
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => OrderStatus::Pending->value,
                'note' => 'Order placed',
                'created_by' => $user?->id,
            ]);

            if ($cart->coupon_code) {
                Coupon::where('code', $cart->coupon_code)->increment('used_count');
            }

            $cart->items()->delete();
            $cart->update(['coupon_code' => null]);

            return $order;
        });
    }
}

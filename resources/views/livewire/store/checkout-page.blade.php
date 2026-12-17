<div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-5">
    <h1 class="mb-10 text-4xl font-semibold">Checkout</h1>

    @if($totals['cart']->items->isEmpty())
        <p class="text-zinc-500">Your cart is empty. <a href="{{ route('shop') }}" class="text-zinc-900 underline">Shop now</a></p>
    @else
        <form wire:submit="placeOrder" class="grid lg:grid-cols-2 gap-10">
            <div class="space-y-6">
                @guest
                    <div>
                        <label class="text-xs uppercase tracking-widest text-zinc-500">Email</label>
                        <input wire:model="guestEmail" type="email" required class="w-full mt-2 bg-white border border-zinc-300 text-zinc-900 px-4 py-3 text-sm">
                    </div>
                @endguest
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs uppercase tracking-widest text-zinc-500">First Name</label>
                        <input wire:model="shipping.first_name" required class="w-full mt-2 bg-white border border-zinc-300 text-zinc-900 px-4 py-3 text-sm">
                    </div>
                    <div>
                        <label class="text-xs uppercase tracking-widest text-zinc-500">Last Name</label>
                        <input wire:model="shipping.last_name" required class="w-full mt-2 bg-white border border-zinc-300 text-zinc-900 px-4 py-3 text-sm">
                    </div>
                </div>
                <div>
                    <label class="text-xs uppercase tracking-widest text-zinc-500">Phone</label>
                    <input wire:model="shipping.phone" required class="w-full mt-2 bg-white border border-zinc-300 text-zinc-900 px-4 py-3 text-sm">
                </div>
                <div>
                    <label class="text-xs uppercase tracking-widest text-zinc-500">Address</label>
                    <input wire:model="shipping.address_line_1" required class="w-full mt-2 bg-white border border-zinc-300 text-zinc-900 px-4 py-3 text-sm">
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="text-xs uppercase tracking-widest text-zinc-500">City</label>
                        <input wire:model="shipping.city" required class="w-full mt-2 bg-white border border-zinc-300 text-zinc-900 px-4 py-3 text-sm">
                    </div>
                    <div>
                        <label class="text-xs uppercase tracking-widest text-zinc-500">State</label>
                        <input wire:model="shipping.state" required class="w-full mt-2 bg-white border border-zinc-300 text-zinc-900 px-4 py-3 text-sm">
                    </div>
                    <div>
                        <label class="text-xs uppercase tracking-widest text-zinc-500">Postcode</label>
                        <input wire:model="shipping.postal_code" required class="w-full mt-2 bg-white border border-zinc-300 text-zinc-900 px-4 py-3 text-sm">
                    </div>
                </div>
                <div>
                    <label class="text-xs uppercase tracking-widest text-zinc-500 mb-3 block">Shipping method</label>
                    <div class="space-y-2">
                        @foreach($shippingMethods as $method)
                            <label class="flex items-center justify-between gap-3 border border-zinc-200 p-4 cursor-pointer">
                                <span class="flex items-center gap-3">
                                    <input type="radio" wire:model.live="shippingMethodId" value="{{ $method->id }}" class="accent-zinc-900">
                                    <span>
                                        <span class="block text-sm font-semibold">{{ $method->name }}</span>
                                        <span class="block text-xs text-zinc-500">{{ $method->eta }}@if($method->description) · {{ $method->description }}@endif</span>
                                    </span>
                                </span>
                                <span class="text-sm">{{ $method->priceFor($totals['subtotal']) > 0 ? '₹'.number_format($method->priceFor($totals['subtotal']), 0) : 'Free' }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('shippingMethodId') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-xs uppercase tracking-widest text-zinc-500 mb-3 block">Payment Method</label>
                    <div class="space-y-2">
                        <label class="flex items-center gap-3 p-4 border border-zinc-200 cursor-pointer">
                            <input type="radio" wire:model="paymentMethod" value="cod" class="accent-zinc-900">
                            <span class="text-sm">Cash on Delivery</span>
                        </label>
                        @if($stripeEnabled)
                            <label class="flex items-center gap-3 p-4 border border-zinc-200 cursor-pointer">
                                <input type="radio" wire:model="paymentMethod" value="stripe" class="accent-zinc-900">
                                <span class="text-sm">Secure card checkout</span>
                            </label>
                        @endif
                        @if($razorpayEnabled)
                            <label class="flex items-center gap-3 p-4 border border-zinc-200 cursor-pointer">
                                <input type="radio" wire:model="paymentMethod" value="razorpay" class="accent-zinc-900">
                                <span class="text-sm">Pay online · UPI, cards, net banking, wallets</span>
                            </label>
                        @endif
                    </div>
                </div>
            </div>
            <div class="h-fit bg-[#f7f7f7] p-6 sm:p-8">
                <h2 class="text-xs uppercase tracking-widest text-zinc-500 mb-6">Order Total</h2>
                <div class="space-y-3 text-sm mb-6 border-b border-zinc-200 pb-4">
                    @foreach($totals['cart']->items as $item)
                        <div class="flex justify-between gap-4">
                            <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                            <span>₹{{ number_format($item->lineTotal(), 0) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="space-y-3 text-sm mb-6">
                    <div class="flex justify-between"><span class="text-zinc-500">Subtotal</span><span>₹{{ number_format($totals['subtotal'], 2) }}</span></div>
                    @if($totals['discount'] > 0)<div class="flex justify-between text-emerald-700"><span>Discount</span><span>−₹{{ number_format($totals['discount'], 2) }}</span></div>@endif
                    <div class="flex justify-between"><span class="text-zinc-500">GST {{ ($totals['tax_inclusive'] ?? false) ? '(included)' : '' }}</span><span>₹{{ number_format($totals['tax'], 2) }}</span></div>
                    <div class="flex justify-between"><span class="text-zinc-500">Shipping</span><span>₹{{ number_format($totals['shipping'], 2) }}</span></div>
                    <div class="flex justify-between text-xl font-semibold pt-3 border-t border-zinc-200">
                        <span>Total</span><span>₹{{ number_format($totals['total'], 2) }}</span>
                    </div>
                </div>
                <button type="submit" class="w-full bg-zinc-900 text-white py-4 text-xs uppercase tracking-widest hover:bg-zinc-800 transition">Place Order</button>
            </div>
        </form>
    @endif
</div>

@if($razorpayEnabled)
    @script
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        $wire.on('razorpay-checkout', event => {
            const data = event.payload;
            const checkout = new Razorpay({
                key: data.key,
                amount: data.amount,
                currency: data.currency,
                order_id: data.order_id,
                name: data.name,
                prefill: { email: data.email || '', contact: data.phone || '' },
                theme: { color: '#732E3E' },
                config: { display: { preferences: { show_default_blocks: true } } },
                handler: response => $wire.confirmRazorpay(
                    response.razorpay_payment_id,
                    response.razorpay_order_id,
                    response.razorpay_signature
                )
            });
            checkout.open();
        });
    </script>
    @endscript
@endif

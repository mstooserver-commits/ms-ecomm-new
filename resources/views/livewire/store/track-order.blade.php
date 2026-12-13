<div class="mx-auto max-w-2xl px-4 py-12 sm:px-6">
    <h1 class="font-display text-4xl sm:text-5xl">Track an order</h1>
    <p class="mt-4 text-[15px] leading-7 text-black/70">Enter the order number from your confirmation and the email used at checkout.</p>

    <form wire:submit="lookup" class="mt-8 space-y-4">
        <div>
            <label class="text-[11px] font-semibold uppercase tracking-[.14em]" for="track-number">Order number</label>
            <input id="track-number" wire:model="orderNumber" class="mt-2 w-full border border-black/15 px-4 py-3 text-sm" placeholder="ZR-">
            @error('orderNumber') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="text-[11px] font-semibold uppercase tracking-[.14em]" for="track-email">Email</label>
            <input id="track-email" wire:model="email" type="email" class="mt-2 w-full border border-black/15 px-4 py-3 text-sm">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="btn-dark">Track</button>
    </form>

    @if($message)
        <p class="mt-6 text-sm">{{ $message }}</p>
    @endif

    @if($order)
        <div class="mt-10 border border-black/10 p-6">
            <p class="text-[12px] font-semibold uppercase tracking-[.14em]">{{ $order->order_number }}</p>
            <p class="mt-2 text-2xl font-semibold">{{ $order->status->label() }}</p>
            <p class="mt-2 text-sm text-black/60">Placed {{ $order->created_at->format('j M Y') }}</p>
            @if($order->shipping_method)
                <p class="mt-4 text-sm">Shipping: {{ $order->shipping_method }}</p>
            @endif
            @if($order->carrier || $order->tracking_number)
                <p class="mt-2 text-sm">
                    {{ $order->carrier ?: 'Carrier' }}
                    @if($order->tracking_number)
                        · {{ $order->tracking_number }}
                    @endif
                </p>
                @if($order->tracking_url)
                    <a href="{{ $order->tracking_url }}" class="mt-3 inline-block border-b border-black text-[12px] font-semibold uppercase tracking-[.12em]" target="_blank" rel="noopener">Open tracking link</a>
                @endif
            @else
                <p class="mt-4 text-sm text-black/60">A tracking number appears here once the order ships.</p>
            @endif
            <ul class="mt-6 space-y-2 border-t border-black/10 pt-4 text-sm">
                @foreach($order->items as $item)
                    <li class="flex justify-between gap-4">
                        <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                        <span>₹{{ number_format($item->total, 0) }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

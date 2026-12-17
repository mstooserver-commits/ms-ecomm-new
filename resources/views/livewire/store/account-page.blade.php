<div class="mx-auto max-w-6xl px-4 py-12">
    <p class="eyebrow text-[#B59360]">Atelier account</p>
    <h1 class="font-display mt-2 text-5xl">Hello, {{ auth()->user()->name }}</h1>
    <div class="mt-10 grid gap-10 lg:grid-cols-[220px_1fr]">
        <nav class="space-y-3 text-sm">
            <a href="{{ route('account') }}" class="block">Orders & addresses</a>
            <a href="{{ route('wishlist') }}" class="block text-[#312420]/60">Wishlist</a>
            <a href="{{ route('profile') }}" class="block text-[#312420]/60">Profile & password</a>
            <a href="{{ route('track') }}" class="block text-[#312420]/60">Track an order</a>
        </nav>
        <div class="space-y-12">
            <section>
                <h2 class="font-display text-3xl">Orders</h2>
                <div class="mt-4 divide-y divide-[#732E3E]/10 border-y border-[#732E3E]/10">
                    @forelse($orders as $order)
                        <div class="flex flex-wrap items-center justify-between gap-3 py-4 text-sm">
                            <div>
                                <a href="{{ route('orders.show', $order) }}" class="font-semibold">{{ $order->order_number }}</a>
                                <p class="text-[#312420]/60">{{ $order->status->label() }} · ₹{{ number_format($order->total, 0) }}</p>
                            </div>
                            <div class="flex gap-4 text-[12px] uppercase tracking-[.12em]">
                                <a href="{{ route('orders.invoice', $order) }}">Invoice</a>
                                <a href="{{ route('track') }}">Track</a>
                                @if(in_array($order->status->value, ['pending', 'confirmed']))
                                    <button type="button" wire:click="cancelOrder({{ $order->id }})" wire:confirm="Cancel this order?">Cancel</button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-sm text-[#312420]/60">No orders yet.</p>
                    @endforelse
                </div>
            </section>

            <section>
                <h2 class="font-display text-3xl">Saved addresses</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    @foreach($addresses as $saved)
                        <article class="border border-[#732E3E]/15 p-4 text-sm">
                            <p class="font-semibold">{{ $saved->label }} · {{ $saved->first_name }} {{ $saved->last_name }}</p>
                            <p class="mt-2 text-[#312420]/70">{{ $saved->address_line_1 }}, {{ $saved->city }}, {{ $saved->state }} {{ $saved->postal_code }}</p>
                            <button type="button" wire:click="deleteAddress({{ $saved->id }})" class="mt-3 text-[12px] uppercase tracking-[.12em]">Remove</button>
                        </article>
                    @endforeach
                </div>
                <form wire:submit="saveAddress" class="mt-6 grid gap-3 sm:grid-cols-2">
                    <input wire:model="address.label" placeholder="Label" class="border border-[#732E3E]/20 px-3 py-2 text-sm">
                    <input wire:model="address.phone" placeholder="Phone" class="border border-[#732E3E]/20 px-3 py-2 text-sm">
                    <input wire:model="address.first_name" placeholder="First name" class="border border-[#732E3E]/20 px-3 py-2 text-sm">
                    <input wire:model="address.last_name" placeholder="Last name" class="border border-[#732E3E]/20 px-3 py-2 text-sm">
                    <input wire:model="address.address_line_1" placeholder="Address" class="border border-[#732E3E]/20 px-3 py-2 text-sm sm:col-span-2">
                    <input wire:model="address.city" placeholder="City" class="border border-[#732E3E]/20 px-3 py-2 text-sm">
                    <input wire:model="address.state" placeholder="State" class="border border-[#732E3E]/20 px-3 py-2 text-sm">
                    <input wire:model="address.postal_code" placeholder="PIN code" class="border border-[#732E3E]/20 px-3 py-2 text-sm">
                    <button class="btn-dark">Save address</button>
                </form>
                @error('address.postal_code') <p class="mt-2 text-sm text-[#732E3E]">{{ $message }}</p> @enderror
            </section>

            <section>
                <h2 class="font-display text-3xl">Return or exchange</h2>
                <form wire:submit="requestReturn" class="mt-4 grid gap-3">
                    <select wire:model="returnOrderId" class="border border-[#732E3E]/20 px-3 py-2 text-sm">
                        <option value="">Select a delivered or shipped order</option>
                        @foreach($orders as $order)
                            <option value="{{ $order->id }}">{{ $order->order_number }}</option>
                        @endforeach
                    </select>
                    <select wire:model="returnReason" class="border border-[#732E3E]/20 px-3 py-2 text-sm">
                        <option>Size</option>
                        <option>Colour</option>
                        <option>Exchange</option>
                        <option>Damaged</option>
                    </select>
                    <textarea wire:model="returnDescription" rows="3" placeholder="Tell us what you need" class="border border-[#732E3E]/20 px-3 py-2 text-sm"></textarea>
                    <button class="btn-light w-fit">Submit request</button>
                </form>
                @foreach($returns as $return)
                    <p class="mt-3 text-sm">{{ $return->reason }} · {{ $return->status }}</p>
                @endforeach
            </section>
        </div>
    </div>
</div>

<div>
    <form action="{{ route('shop') }}" class="border-b border-[#732E3E]/30">
        <input wire:model.live.debounce.300ms="query" name="search" value="{{ $query }}" autofocus placeholder="Search suits, dupattas, jewellery" class="w-full border-0 bg-transparent px-0 py-3 text-sm focus:ring-0" autocomplete="off">
    </form>
    @if($results->isNotEmpty())
        <ul class="mt-3 divide-y divide-[#732E3E]/10">
            @foreach($results as $product)
                <li>
                    <a href="{{ route('products.show', $product) }}" class="flex items-center gap-3 py-2">
                        <img src="{{ \App\Support\StoreMedia::url($product->images->first()?->path) }}" alt="" class="h-12 w-10 object-cover">
                        <span>
                            <span class="block text-sm">{{ $product->name }}</span>
                            <span class="text-xs text-[#312420]/60">₹{{ number_format($product->effectivePrice(), 0) }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>

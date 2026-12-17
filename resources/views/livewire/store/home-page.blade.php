<div>
    <section class="relative bg-[#50212A] text-white" x-data="{ slide: 0, total: {{ max($banners->count(), 1) }} }">
        @if($banners->isNotEmpty())
            @foreach($banners as $index => $banner)
                <div x-show="slide === {{ $index }}" @if($index) x-cloak @endif class="relative min-h-[78vh]">
                    <img src="{{ \App\Support\StoreMedia::url($banner->image) }}" alt="" class="absolute inset-0 h-full w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#312420]/70 via-[#312420]/25 to-transparent"></div>
                    <div class="relative mx-auto flex min-h-[78vh] max-w-[1280px] items-end px-6 py-16">
                        <div class="max-w-xl">
                            <p class="eyebrow text-[#B59360]">Zorrusso</p>
                            <h1 class="font-display mt-3 text-5xl leading-none sm:text-7xl">{{ $banner->title }}</h1>
                            @if($banner->subtitle)<p class="mt-4 max-w-md text-sm leading-6 text-white/80">{{ $banner->subtitle }}</p>@endif
                            @if($banner->link)
                                <a href="{{ $banner->link }}" class="btn-dark mt-8 bg-[#FAF7F1] text-[#732E3E]">{{ $banner->button_text ?: 'Shop the edit' }}</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
            @if($banners->count() > 1)
                <div class="absolute bottom-6 right-6 flex gap-2">
                    @foreach($banners as $index => $banner)
                        <button type="button" @click="slide = {{ $index }}" class="h-1.5 w-8" :class="slide === {{ $index }} ? 'bg-white' : 'bg-white/40'" aria-label="Slide {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            @endif
        @else
            <div class="relative min-h-[78vh]">
                <img src="{{ asset('images/fashion/hero.jpg') }}" alt="Zorrusso festive campaign" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-[#312420]/70 to-transparent"></div>
                <div class="relative mx-auto flex min-h-[78vh] max-w-[1280px] items-end px-6 py-16">
                    <div>
                        <h1 class="font-display text-6xl">The festive edit</h1>
                        <a href="{{ route('shop') }}" class="btn-dark mt-6">Shop now</a>
                    </div>
                </div>
            </div>
        @endif
    </section>

    <section class="mx-auto max-w-[1280px] px-4 py-16 sm:px-6">
        <div class="mb-8 flex items-end justify-between">
            <h2 class="font-display text-4xl">Shop by category</h2>
            <a href="{{ route('shop') }}" class="text-[12px] uppercase tracking-[.16em] text-[#732E3E]">View all</a>
        </div>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            @foreach($categories->take(8) as $category)
                <a href="{{ route('shop.category', $category->slug) }}" class="group">
                    <span class="block aspect-[3/4] overflow-hidden bg-[#f3efe7]">
                        <img src="{{ \App\Support\StoreMedia::url($category->image ?: 'images/fashion/suit.jpg') }}" alt="" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                    </span>
                    <span class="mt-3 block text-sm">{{ $category->name }}</span>
                </a>
            @endforeach
        </div>
    </section>

    @foreach([
        ['New arrivals', $newArrivals],
        ['Trending now', $trending],
        ['Best sellers', $bestSellers],
    ] as [$heading, $items])
        @if($items->isNotEmpty())
            <section class="mx-auto max-w-[1280px] px-4 py-6 sm:px-6">
                <h2 class="font-display mb-6 text-4xl">{{ $heading }}</h2>
                <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach($items->take(4) as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach

    @if($festive->isNotEmpty() || $collections->isNotEmpty())
        <section class="mx-auto grid max-w-[1280px] gap-6 px-4 py-12 md:grid-cols-2 sm:px-6">
            <div>
                <h2 class="font-display text-4xl">Festive collections</h2>
                <div class="mt-6 space-y-4">
                    @foreach($collections as $collection)
                        <a href="{{ route('collections.show', $collection) }}" class="flex items-center justify-between border-b border-[#732E3E]/15 py-3">
                            <span>{{ $collection->name }}</span><span class="text-[#B59360]">Shop</span>
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                @foreach($festive as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    <section class="bg-white py-16">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6">
            <h2 class="font-display text-4xl">Shop by occasion</h2>
            <div class="mt-8 grid gap-4 md:grid-cols-3">
                @foreach(['Festive' => 'festive.jpg', 'Party' => 'hero.jpg', 'Wedding' => 'suit.jpg'] as $occasion => $image)
                    <a href="{{ route('shop', ['occasion' => $occasion]) }}" class="relative block min-h-64 overflow-hidden">
                        <img src="{{ asset('images/fashion/'.$image) }}" alt="{{ $occasion }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                        <span class="absolute inset-0 bg-[#312420]/30"></span>
                        <span class="font-display absolute bottom-5 left-5 text-4xl text-white">{{ $occasion }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    @if($accessories->isNotEmpty())
        <section class="mx-auto max-w-[1280px] px-4 py-16 sm:px-6">
            <h2 class="font-display text-4xl">Featured accessories</h2>
            <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach($accessories as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    @if($promoBanners->isNotEmpty())
        <section class="mx-auto grid max-w-[1280px] gap-4 px-4 pb-8 md:grid-cols-2 sm:px-6">
            @foreach($promoBanners as $banner)
                <a href="{{ $banner->link ?: route('shop') }}" class="relative block min-h-72 overflow-hidden">
                    <img src="{{ \App\Support\StoreMedia::url($banner->image) }}" alt="" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                    <span class="absolute inset-0 bg-[#312420]/35"></span>
                    <span class="relative flex h-full min-h-72 flex-col justify-end p-6 text-white">
                        <span class="font-display text-4xl">{{ $banner->title }}</span>
                        @if($banner->subtitle)<span class="mt-2 text-sm">{{ $banner->subtitle }}</span>@endif
                    </span>
                </a>
            @endforeach
        </section>
    @endif

    <section class="mx-auto max-w-[1280px] px-4 py-16 sm:px-6">
        <h2 class="font-display text-4xl">Client notes</h2>
        <div class="mt-6 grid gap-4 md:grid-cols-3">
            @forelse($reviews as $review)
                <article class="bg-white p-6">
                    <p class="text-[#B59360]">{{ str_repeat('★', (int) $review->rating) }}</p>
                    <p class="mt-3 text-sm leading-6">{{ $review->body }}</p>
                    <p class="mt-4 text-[12px] uppercase tracking-[.14em]">{{ $review->user?->name ?: 'Customer' }}@if($review->product) · {{ $review->product->name }}@endif</p>
                </article>
            @empty
                <p class="text-sm text-[#312420]/60">Approved customer reviews will appear here.</p>
            @endforelse
        </div>
    </section>

    @if($instagram->isNotEmpty())
        <section class="px-4 pb-8 sm:px-6">
            <h2 class="font-display mb-6 text-center text-4xl">From the atelier</h2>
            <div class="grid grid-cols-2 gap-2 md:grid-cols-4">
                @foreach($instagram as $post)
                    <a href="{{ $post->link ?: ($storeSettings['instagram_url'] ?? '#') }}" class="block aspect-square overflow-hidden">
                        <img src="{{ \App\Support\StoreMedia::url($post->image) }}" alt="" class="h-full w-full object-cover" loading="lazy">
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="bg-[#732E3E] px-4 py-16 text-center text-[#FAF7F1]">
        <h2 class="font-display text-5xl">Join the list</h2>
        <p class="mx-auto mt-3 max-w-md text-sm text-white/75">First look at new suits, festive drops and private previews.</p>
        <div class="mx-auto mt-6 max-w-md">@livewire('store.newsletter-signup')</div>
    </section>
</div>

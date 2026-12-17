<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Zorrusso — Ethnicwear & accessories' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Zorrusso designs premium Indian ethnicwear, festive suits and fashion accessories.' }}">
    <link rel="icon" href="{{ asset('images/brand/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/favicon.png') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title ?? 'Zorrusso' }}">
    <meta property="og:description" content="{{ $metaDescription ?? 'Premium ethnicwear and fashion accessories.' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/fashion/hero.jpg') }}">
    @stack('meta')
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @livewireStyles
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --wine:#732E3E; --gold:#B59360; --ivory:#FAF7F1; --ink:#312420; --dark:#50212A; }
        * { box-sizing: border-box; }
        [x-cloak] { display: none !important; }
        body { font-family: Outfit, sans-serif; background: var(--ivory); color: var(--ink); }
        .font-display { font-family: "Cormorant Garamond", Georgia, serif; font-weight: 500; letter-spacing: -0.02em; }
        .eyebrow { font-size: .68rem; letter-spacing: .22em; text-transform: uppercase; }
        .btn-dark { display: inline-flex; align-items: center; justify-content: center; background: var(--wine); color: #fff; padding: .9rem 1.4rem; font-size: .68rem; letter-spacing: .16em; text-transform: uppercase; }
        .btn-dark:hover { background: var(--dark); }
        .btn-light { display: inline-flex; align-items: center; justify-content: center; border: 1px solid var(--wine); color: var(--wine); padding: .85rem 1.3rem; font-size: .68rem; letter-spacing: .16em; text-transform: uppercase; background: transparent; }
        .btn-light:hover { background: var(--wine); color: #fff; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        a, button { transition: color .2s, background-color .2s, opacity .2s; }
        :focus-visible { outline: 2px solid var(--gold); outline-offset: 3px; }
        img { max-width: 100%; }
    </style>
</head>
<body class="antialiased" x-data="{ mobileMenu: false, searchOpen: false, shopMenu: false }">
    @php
        $announcements = array_values(array_filter([
            $storeSettings['announcement'] ?? null,
            'Complimentary shipping on orders over ₹'.number_format(config('shop.free_shipping_threshold'), 0),
            'New festive suits and accessories',
        ]));
    @endphp
    <div class="bg-[#732E3E] text-[#FAF7F1]" x-data="{ i: 0, notes: @js($announcements) }" x-init="setInterval(() => i = (i + 1) % notes.length, 4200)">
        <p class="px-4 py-2 text-center text-[11px] tracking-[.14em] uppercase" x-text="notes[i]"></p>
    </div>

    <header class="sticky top-0 z-50 border-b border-[#732E3E]/10 bg-[#FAF7F1]/95 backdrop-blur" @mouseleave="shopMenu = false">
        <div class="mx-auto grid h-[84px] max-w-[1280px] grid-cols-[1fr_auto_1fr] items-center px-4 sm:px-6">
            <div class="flex items-center gap-5">
                <button type="button" class="lg:hidden" @click="mobileMenu = true" aria-label="Open menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h12"/></svg>
                </button>
                <nav class="hidden items-center gap-6 text-[12px] uppercase tracking-[.16em] lg:flex">
                    <button type="button" @mouseenter="shopMenu = true" class="pb-1">Shop</button>
                    <a href="{{ route('shop', ['occasion' => 'Festive']) }}">Festive</a>
                    <a href="{{ route('about') }}">The house</a>
                </nav>
            </div>
            <a href="{{ route('home') }}" aria-label="Zorrusso home">
                <img src="{{ asset('images/brand/logo.png') }}" alt="Zorrusso" class="h-10 w-auto sm:h-12">
            </a>
            <div class="flex items-center justify-end gap-3 sm:gap-4">
                <button type="button" @click="searchOpen = !searchOpen" aria-label="Search">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4 4"/></svg>
                </button>
                @auth
                    <a href="{{ route('account') }}" aria-label="Account" class="hidden sm:inline-flex">
                @else
                    <a href="{{ route('login') }}" aria-label="Account" class="hidden sm:inline-flex">
                @endauth
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="8" r="3"/><path d="M5 19.2c1.4-2.8 3.7-4.2 7-4.2s5.6 1.4 7 4.2"/></svg>
                </a>
                <a href="{{ auth()->check() ? route('wishlist') : route('login') }}" aria-label="Wishlist">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 20s-7-4.4-7-9a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 4.6-7 9-7 9Z"/></svg>
                </a>
                <button type="button" aria-label="Open bag" class="inline-flex items-center gap-1" x-on:click="Livewire.dispatch('open-cart')">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M6.5 8h11l-.8 11h-9.4L6.5 8Z"/><path d="M9 8V7a3 3 0 0 1 6 0v1"/></svg>
                    @livewire('store.cart-count')
                </button>
            </div>
        </div>
        <div x-show="searchOpen" x-cloak class="border-t border-[#732E3E]/10 px-4 py-4">
            <div class="mx-auto max-w-xl">@livewire('store.search-box')</div>
        </div>
        <div x-show="shopMenu" x-cloak class="absolute inset-x-0 top-full hidden border-t border-[#732E3E]/10 bg-[#FAF7F1] shadow-sm lg:block">
            <div class="mx-auto grid max-w-[1280px] grid-cols-4 gap-8 px-8 py-8">
                @foreach($navCategories->chunk(ceil(max($navCategories->count(), 1) / 3)) as $column)
                    <ul class="space-y-2 text-sm">
                        @foreach($column as $category)
                            <li>
                                <a href="{{ route('shop.category', $category->slug) }}" class="hover:text-[#732E3E]">{{ $category->name }}</a>
                                @if($category->subcategories->isNotEmpty())
                                    <p class="text-[12px] text-[#312420]/50">{{ $category->subcategories->pluck('name')->take(3)->join(' · ') }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endforeach
                <a href="{{ route('shop.category', 'festive-wear') }}" class="block">
                    <img src="{{ asset('images/fashion/festive.jpg') }}" alt="Festive edit" class="aspect-[4/5] w-full object-cover">
                    <span class="mt-3 block text-[12px] uppercase tracking-[.16em]">Festive edit</span>
                </a>
            </div>
        </div>
    </header>

    <div x-show="mobileMenu" x-cloak class="fixed inset-0 z-[70] lg:hidden">
        <div class="absolute inset-0 bg-[#312420]/40" @click="mobileMenu = false"></div>
        <aside class="absolute inset-y-0 left-0 w-[min(100%,420px)] overflow-y-auto bg-[#FAF7F1] p-6">
            <div class="mb-6 flex items-center justify-between">
                <img src="{{ asset('images/brand/logo.png') }}" alt="" class="h-10">
                <button type="button" @click="mobileMenu = false" aria-label="Close menu" class="text-3xl">×</button>
            </div>
            <div class="divide-y divide-[#732E3E]/10">
                @foreach($navCategories as $category)
                    <a href="{{ route('shop.category', $category->slug) }}" class="block py-3 text-sm">{{ $category->name }}</a>
                @endforeach
                <a href="{{ route('about') }}" class="block py-3 text-sm">The house</a>
                <a href="{{ route('contact') }}" class="block py-3 text-sm">Contact</a>
            </div>
        </aside>
    </div>

    <main>
        @if(session('success'))<div class="mx-auto max-w-[1280px] px-4 pt-4 text-sm text-[#732E3E]">{{ session('success') }}</div>@endif
        @hasSection('content')
            @yield('content')
        @else
            {{ $slot ?? '' }}
        @endif
    </main>

    <footer class="mt-16 bg-[#50212A] text-[#FAF7F1]">
        <div class="mx-auto grid max-w-[1280px] gap-10 px-6 py-16 md:grid-cols-4">
            <div>
                <img src="{{ asset('images/brand/logo.png') }}" alt="Zorrusso" class="h-12 rounded-sm bg-[#FAF7F1] px-3 py-1">
                <p class="mt-4 max-w-xs text-sm leading-6 text-[#FAF7F1]/70">{{ $storeSettings['footer_story'] }}</p>
            </div>
            <div>
                <p class="eyebrow text-[#B59360]">Shop</p>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach($navCategories->take(8) as $category)
                        <li><a href="{{ route('shop.category', $category->slug) }}">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <p class="eyebrow text-[#B59360]">Atelier</p>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="{{ route('about') }}">Our story</a></li>
                    <li><a href="{{ route('faq') }}">Shipping & returns</a></li>
                    <li><a href="{{ route('track') }}">Track an order</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('account') }}">Account</a></li>
                </ul>
            </div>
            <div>
                <p class="eyebrow text-[#B59360]">The list</p>
                <div class="mt-4">@livewire('store.newsletter-signup')</div>
                <p class="mt-6 text-sm leading-6 text-[#FAF7F1]/70">{{ $storeSettings['footer_address'] }}<br>{{ $storeSettings['footer_email'] }}</p>
            </div>
        </div>
        <div class="border-t border-white/10 px-6 py-4 text-center text-[11px] uppercase tracking-[.16em] text-[#FAF7F1]/50">© {{ date('Y') }} Zorrusso</div>
    </footer>
    @livewire('store.cart-drawer')
    @livewireScripts
</body>
</html>

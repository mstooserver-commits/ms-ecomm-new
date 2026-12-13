@extends('layouts.store')

@section('content')
<section class="mx-auto max-w-3xl px-6 py-16 lg:py-24">
    <p class="text-[12px] font-semibold uppercase tracking-[.16em]">Zorrusso</p>
    <h1 class="font-display mt-4 text-5xl lg:text-6xl">Materials</h1>
    <p class="mt-6 text-[15px] leading-7 text-black/70">Cases, sleeves and bands are built from materials chosen to stay slim, resist daily wear, and keep a finish you can see.</p>
    <div class="mt-12 space-y-8">
        <div>
            <h2 class="text-xl font-semibold">Polycarbonate and TPU</h2>
            <p class="mt-2 text-sm leading-7 text-black/70">A hard shell for impact, with a softer edge so the case stays comfortable in the hand.</p>
        </div>
        <div>
            <h2 class="text-xl font-semibold">Tempered glass</h2>
            <p class="mt-2 text-sm leading-7 text-black/70">Screen guards are cut to the display and sit flush, so touch and clarity stay intact.</p>
        </div>
        <div>
            <h2 class="text-xl font-semibold">Fabric and knit</h2>
            <p class="mt-2 text-sm leading-7 text-black/70">Sleeves, pouches and sport loops use woven cloth that folds without cracking.</p>
        </div>
    </div>
    <a href="{{ route('shop') }}" class="btn-dark mt-10">Shop the edit</a>
</section>
@endsection

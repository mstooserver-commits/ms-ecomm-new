@extends('layouts.store')

@section('content')
<section class="bg-black text-white">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-10 py-20 lg:py-32 grid lg:grid-cols-2 gap-14 items-center">
        <div>
            <p class="eyebrow text-[#84FC10] mb-5">Zorrusso</p>
            <h1 class="font-display text-5xl lg:text-7xl leading-[.95] mb-7">A custom piece</h1>
            <p class="text-white/70 leading-7 max-w-xl">Tell us the device, the finish you want, and a reference if you have one. The studio will reply with a quote for a made-to-order accessory.</p>
        </div>
        <div class="bg-white text-black p-7 sm:p-10">
            <form action="{{ route('inquiries.store') }}" method="post" enctype="multipart/form-data" class="grid sm:grid-cols-2 gap-5">
                @csrf
                <input type="hidden" name="type" value="custom">
                <div><label class="eyebrow block mb-2">Name *</label><input name="name" value="{{ old('name') }}" required class="w-full border border-black/20 px-4 py-3"></div>
                <div><label class="eyebrow block mb-2">WhatsApp / Phone *</label><input name="phone" value="{{ old('phone') }}" required class="w-full border border-black/20 px-4 py-3"></div>
                <div><label class="eyebrow block mb-2">Email</label><input name="email" type="email" value="{{ old('email') }}" class="w-full border border-black/20 px-4 py-3"></div>
                <div><label class="eyebrow block mb-2">City</label><input name="city" value="{{ old('city') }}" class="w-full border border-black/20 px-4 py-3"></div>
                <div><label class="eyebrow block mb-2">Piece</label><input name="furniture_type" value="{{ old('furniture_type') }}" placeholder="Phone case, sleeve, band" class="w-full border border-black/20 px-4 py-3"></div>
                <div><label class="eyebrow block mb-2">Device</label><input name="dimensions" value="{{ old('dimensions') }}" placeholder="Phone or laptop size" class="w-full border border-black/20 px-4 py-3"></div>
                <div><label class="eyebrow block mb-2">Approx. budget</label><input name="budget" value="{{ old('budget') }}" placeholder="₹" class="w-full border border-black/20 px-4 py-3"></div>
                <div><label class="eyebrow block mb-2">Reference image</label><input name="reference_image" type="file" accept="image/*" class="w-full text-sm border border-black/20 px-3 py-2.5"></div>
                <div class="sm:col-span-2"><label class="eyebrow block mb-2">Tell us about the piece</label><textarea name="message" rows="5" class="w-full border border-black/20 px-4 py-3">{{ old('message') }}</textarea></div>
                @if($errors->any())<div class="sm:col-span-2 text-sm text-red-700">{{ $errors->first() }}</div>@endif
                <div class="sm:col-span-2"><button class="btn-dark" type="submit">Send the request</button></div>
            </form>
        </div>
    </div>
</section>
@endsection

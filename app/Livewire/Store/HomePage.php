<?php

namespace App\Livewire\Store;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Collection;
use App\Models\InstagramPost;
use App\Models\Product;
use App\Models\Review;
use Livewire\Component;

class HomePage extends Component
{
    public function render()
    {
        return view('livewire.store.home-page', [
            'banners' => Banner::where('is_active', true)->where('placement', 'hero')->orderBy('sort_order')->get(),
            'trending' => Product::active()->where('is_trending', true)->with(['images', 'brand', 'category', 'variants'])->limit(8)->get(),
            'newArrivals' => Product::active()->where('is_new_arrival', true)->with(['images', 'brand', 'category', 'variants'])->limit(8)->get(),
            'bestSellers' => Product::active()->where('is_best_seller', true)->with(['images', 'brand', 'category', 'variants'])->limit(8)->get(),
            'festive' => Product::active()->where('occasion', 'Festive')->with(['images', 'category'])->limit(4)->get(),
            'accessories' => Product::active()->whereHas('category', fn ($q) => $q->whereIn('slug', ['dupattas', 'jewellery', 'earrings', 'bangles', 'handbags', 'potli-bags']))->with(['images', 'category'])->limit(4)->get(),
            'flashSale' => Product::active()->where('is_flash_sale', true)->with(['images', 'brand'])->limit(4)->get(),
            'categories' => Category::active()->where('is_featured', true)->orderBy('sort_order')->get(),
            'collections' => Collection::where('is_active', true)->where('is_featured', true)->orderBy('sort_order')->limit(4)->get(),
            'reviews' => Review::query()->where('is_approved', true)->with(['user', 'product'])->latest()->limit(6)->get(),
            'promoBanners' => Banner::where('is_active', true)->where('placement', 'promo')->orderBy('sort_order')->get(),
            'instagram' => InstagramPost::where('is_active', true)->orderBy('sort_order')->limit(8)->get(),
            'journal' => Blog::where('is_published', true)->whereNotNull('published_at')->where('published_at', '<=', now())
                ->with('blogCategory')->latest('published_at')->limit(3)->get(),
        ])->layout('layouts.store', [
            'title' => 'Zorrusso — Ethnicwear & accessories',
            'metaDescription' => 'Premium Indian ethnicwear, festive suits, dupattas and fashion accessories by Zorrusso.',
        ]);
    }
}

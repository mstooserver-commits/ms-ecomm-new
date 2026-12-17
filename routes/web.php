<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RazorpayWebhookController;
use App\Http\Controllers\ShipBestWebhookController;
use App\Http\Controllers\SitemapController;
use App\Livewire\Store\CartPage;
use App\Livewire\Store\CheckoutPage;
use App\Livewire\Store\HomePage;
use App\Livewire\Store\ProductShow;
use App\Livewire\Store\ShopPage;
use App\Livewire\Store\TrackOrder;
use App\Livewire\Store\WishlistPage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('home');
Route::get('/shop', ShopPage::class)->name('shop');
Route::get('/shop/{categorySlug}', ShopPage::class)->name('shop.category')->where('categorySlug', '[a-z0-9\-]+');
Route::get('/collections/all', ShopPage::class)->name('collections.all');
Route::get('/collections/{collection:slug}', ShopPage::class)->name('collections.show');
Route::get('/products/{product:slug}', ProductShow::class)->name('products.show');
Route::get('/cart', CartPage::class)->name('cart');
Route::get('/track', TrackOrder::class)->name('track');
Route::get('/checkout', CheckoutPage::class)->name('checkout');
Route::get('/checkout/success/{order}', [OrderController::class, 'success'])->name('checkout.success');
Route::get('/wishlist', WishlistPage::class)->middleware('auth')->name('wishlist');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/orders/{order}/invoice', [InvoiceController::class, 'download'])->name('orders.invoice');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/custom-furniture', [PageController::class, 'customFurniture'])->name('custom-furniture');
Route::get('/materials', [PageController::class, 'materials'])->name('materials');
Route::get('/pages/view-materials', [PageController::class, 'materials'])->name('pages.view-materials');
Route::redirect('/pages/contact', '/contact', 301);
Route::redirect('/pages/custom-furniture', '/custom-furniture', 301);
Route::post('/inquiries', [InquiryController::class, 'store'])->middleware('throttle:10,1')->name('inquiries.store');
Route::post('/webhooks/razorpay', RazorpayWebhookController::class)->middleware('throttle:120,1')->name('webhooks.razorpay');
Route::post('/webhooks/shipbest', ShipBestWebhookController::class)->middleware('throttle:120,1')->name('webhooks.shipbest');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

Route::get('account', \App\Livewire\Store\AccountPage::class)->middleware(['auth', 'verified'])->name('account');

Route::redirect('dashboard', '/account')->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

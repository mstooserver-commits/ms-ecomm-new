<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.store', 'livewire.store.home-page'], function ($view) {
            $defaults = [
                'announcement' => 'New tech drop · Phone cases, power and accessories',
                'footer_story' => 'Zorrusso makes phone cases, charging and accessories for everyday carry.',
                'footer_email' => 'hello@zorrusso.com',
                'facebook_pixel_id' => '',
                'footer_phone' => '+91 98886 73566',
                'whatsapp_number' => '919779696006',
                'footer_address' => 'Shop No. 5 & 6, Sector 74-A, Mohali, Punjab 160055',
                'instagram_url' => '#',
                'facebook_url' => '#',
                'pinterest_url' => '#',
            ];

            if (Schema::hasTable('settings')) {
                foreach ($defaults as $key => $default) {
                    $defaults[$key] = Setting::valueFor($key, $default);
                }
            }

            $categories = Schema::hasTable('categories')
                ? Category::active()->orderBy('sort_order')->orderBy('name')->get()
                : collect();

            $view->with('storeSettings', $defaults);
            $view->with('navCategories', $categories);
        });
    }
}

<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class ZorrussoStoreSetupSeeder extends Seeder
{
    public function run(): void
    {
        Brand::where('name', 'MS Furniture')->update(['name' => 'Zorrusso']);

        Product::query()
            ->where(function ($query) {
                $query->where('meta_title', 'like', '%MS Furniture%')
                    ->orWhere('meta_title', 'like', '%| MSF%');
            })
            ->get()
            ->each(function (Product $product) {
                $product->meta_title = str_replace(
                    ['MS Furniture', '| MSF'],
                    ['Zorrusso', '| Zorrusso'],
                    (string) $product->meta_title
                );
                $product->save();
            });

        Setting::query()->get()->each(function (Setting $setting) {
            $value = (string) $setting->value;
            $next = str_replace(['MS Furniture', 'msfurnitureworld.com'], ['Zorrusso', 'zorrusso.com'], $value);

            if ($setting->key === 'footer_story' && str_contains(strtolower($value), 'furniture')) {
                $next = 'Zorrusso makes phone cases, charging and accessories for everyday carry.';
            }

            if ($setting->key === 'about_content' && str_contains($value, 'MS Furniture')) {
                $next = 'Zorrusso makes phone cases, charging and accessories from Mohali, Punjab.';
            }

            if ($setting->key === 'announcement' && str_contains(strtolower($value), 'furniture')) {
                $next = 'New tech drop · Phone cases, power and accessories';
            }

            if ($next !== $value) {
                $setting->value = $next;
                $setting->save();
            }
        });

        Setting::updateOrCreate(['key' => 'facebook_pixel_id'], [
            'group' => 'store',
            'value' => Setting::valueFor('facebook_pixel_id', ''),
            'type' => 'text',
        ]);

        ShippingMethod::updateOrCreate(['name' => 'Standard delivery'], [
            'description' => 'Ships across India',
            'price' => 499,
            'free_over' => 15000,
            'eta' => '5–7 days',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ShippingMethod::updateOrCreate(['name' => 'Express delivery'], [
            'description' => 'Faster dispatch',
            'price' => 999,
            'free_over' => null,
            'eta' => '2–3 days',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $supplier = Vendor::updateOrCreate(['slug' => 'zorrusso-studio'], [
            'name' => 'Zorrusso Studio',
            'email' => 'hello@zorrusso.com',
            'is_active' => true,
        ]);

        Product::whereNull('vendor_id')->update(['vendor_id' => $supplier->id]);
    }
}

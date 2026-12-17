<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection;
use App\Models\InstagramPost;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\Subcategory;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FashionCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Punjabi Suits', 'Straight and patiala sets cut for everyday elegance.', true],
            ['Pakistani Suits', 'Clean lines and considered embroidery.', true],
            ['Anarkali Suits', 'Floor-grazing silhouettes for festive evenings.', true],
            ['Designer Suits', 'Limited atelier pieces.', true],
            ['Cotton Suits', 'Breathable cotton for warm days.', false],
            ['Printed Suits', 'Block and digital prints.', false],
            ['Embroidered Suits', 'Zari, thread and sequin work.', true],
            ['Ready-to-Wear Suits', 'Finished sizes, ready to wear.', false],
            ['Unstitched Suits', 'Fabric sets for your tailor.', false],
            ['Kurta Sets', 'Kurta, bottom and dupatta.', true],
            ['Festive Wear', 'Occasion dressing for the season.', true],
            ['Party Wear', 'Evening colour and light.', false],
            ['Dupattas', 'Silks and organza to finish a look.', false],
            ['Jewellery', 'Gold-toned pieces for the edit.', true],
            ['Earrings', 'Jhumkas and studs.', false],
            ['Bangles', 'Stacks for festive wrists.', false],
            ['Handbags', 'Structured bags for the day.', false],
            ['Potli Bags', 'Drawstring bags for celebrations.', false],
            ['New Arrivals', 'Just in from the atelier.', false],
            ['Sale', 'Pieces currently reduced.', false],
        ];

        $fashionSlugs = [];
        foreach ($categories as $index => [$name, $description, $featured]) {
            $slug = Str::slug($name);
            $fashionSlugs[] = $slug;
            Category::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'description' => $description,
                'image' => in_array($slug, ['jewellery', 'earrings', 'bangles', 'handbags', 'potli-bags'], true)
                    ? 'images/fashion/jewellery.jpg'
                    : 'images/fashion/suit.jpg',
                'is_featured' => $featured,
                'is_active' => true,
                'sort_order' => $index + 1,
                'meta_title' => $name.' | Zorrusso',
                'meta_description' => $description,
            ]);
        }

        Category::query()->whereNotIn('slug', $fashionSlugs)->update(['is_active' => false]);

        $subs = [
            'punjabi-suits' => ['Patiala', 'Straight', 'Palazzo'],
            'anarkali-suits' => ['Floor Length', 'Jacket Style'],
            'kurta-sets' => ['Cotton', 'Silk'],
            'earrings' => ['Jhumka', 'Studs'],
        ];
        foreach ($subs as $categorySlug => $names) {
            $category = Category::where('slug', $categorySlug)->first();
            if (! $category) {
                continue;
            }
            foreach ($names as $order => $name) {
                Subcategory::updateOrCreate(['slug' => Str::slug($categorySlug.'-'.$name)], [
                    'category_id' => $category->id,
                    'name' => $name,
                    'is_active' => true,
                    'sort_order' => $order + 1,
                ]);
            }
        }

        Product::query()->whereHas('category', fn ($query) => $query->where('is_active', false))->update(['is_active' => false]);
        Product::query()->where('is_active', true)->where(function ($query) {
            foreach (['phone', 'earbud', 'cable', 'charger', 'power bank', 'laptop', 'tablet', 'screen guard', 'watch band', 'tempered'] as $term) {
                $query->orWhere('name', 'like', '%'.$term.'%');
            }
        })->update(['is_active' => false]);

        Banner::query()->where('is_active', true)->update(['is_active' => false]);
        Banner::updateOrCreate(['title' => 'The festive edit'], [
            'subtitle' => 'Anarkalis, punjabi suits and gold-toned accessories.',
            'image' => 'images/fashion/hero.jpg',
            'link' => '/shop/festive-wear',
            'button_text' => 'Shop festive',
            'placement' => 'hero',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        Banner::updateOrCreate(['title' => 'Jewellery, considered'], [
            'subtitle' => 'Earrings, bangles and potli bags for the same evening.',
            'image' => 'images/fashion/festive.jpg',
            'link' => '/shop/jewellery',
            'button_text' => 'Shop accessories',
            'placement' => 'hero',
            'is_active' => true,
            'sort_order' => 2,
        ]);
        Banner::updateOrCreate(['title' => 'A quieter luxury'], [
            'subtitle' => 'Ivory embroidery and warm gold.',
            'image' => 'images/fashion/festive.jpg',
            'link' => '/shop/embroidered-suits',
            'button_text' => 'Explore',
            'placement' => 'promo',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $brand = Brand::updateOrCreate(['slug' => 'zorrusso'], ['name' => 'Zorrusso', 'is_active' => true]);
        $vendor = Vendor::updateOrCreate(['slug' => 'zorrusso-studio'], [
            'name' => 'Zorrusso Studio',
            'email' => 'hello@zorrusso.com',
            'is_active' => true,
        ]);

        $pieces = [
            ['Chandni Embroidered Anarkali', 'anarkali-suits', 'anarkali-suits-floor-length', 18990, 22990, 'Silk blend', 'Festive', 'Stitched', true, true, false, 'images/fashion/suit.jpg'],
            ['Noor Punjabi Suit', 'punjabi-suits', 'punjabi-suits-patiala', 8990, 10990, 'Cotton silk', 'Everyday', 'Stitched', true, false, true, 'images/fashion/suit.jpg'],
            ['Meher Pakistani Straight Suit', 'pakistani-suits', null, 12490, null, 'Lawn', 'Party', 'Stitched', false, true, true, 'images/fashion/hero.jpg'],
            ['Saffron Printed Suit', 'printed-suits', null, 7490, 8990, 'Cotton', 'Everyday', 'Ready to wear', false, false, true, 'images/fashion/suit.jpg'],
            ['Ivory Kurta Set', 'kurta-sets', 'kurta-sets-cotton', 9990, null, 'Cotton', 'Festive', 'Stitched', true, false, true, 'images/fashion/suit.jpg'],
            ['Zari Silk Dupatta', 'dupattas', null, 3490, null, 'Silk', 'Wedding', 'Ready to wear', false, true, false, 'images/fashion/festive.jpg'],
            ['Kundan Jhumkas', 'earrings', 'earrings-jhumka', 2490, 2990, 'Brass', 'Festive', 'Ready to wear', true, false, false, 'images/fashion/jewellery.jpg'],
            ['Maroon Potli', 'potli-bags', null, 1990, null, 'Silk', 'Party', 'Ready to wear', false, true, false, 'images/fashion/jewellery.jpg'],
        ];

        foreach ($pieces as $index => [$name, $categorySlug, $subSlug, $price, $compare, $fabric, $occasion, $stitching, $best, $trending, $fresh, $image]) {
            $category = Category::where('slug', $categorySlug)->first();
            $sub = $subSlug ? Subcategory::where('slug', $subSlug)->first() : null;
            $product = Product::updateOrCreate(['slug' => Str::slug($name)], [
                'vendor_id' => $vendor->id,
                'brand_id' => $brand->id,
                'category_id' => $category?->id,
                'subcategory_id' => $sub?->id,
                'name' => $name,
                'sku' => 'ZR-ETH-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'short_description' => $name.' in '.$fabric.', made for '.$occasion.' dressing.',
                'description' => $name.' is part of the Zorrusso ethnicwear edit. The piece is offered with size variants and can be altered through custom sizing.',
                'price' => $price,
                'compare_at_price' => $compare,
                'stock' => 24,
                'fabric' => $fabric,
                'occasion' => $occasion,
                'stitching_type' => $stitching,
                'wash_care' => 'Dry clean only. Store folded, away from direct sun.',
                'shipping_info' => 'Ships across India. Free shipping on orders over ₹15,000. Easy returns within 7 days of delivery on unworn pieces.',
                'size_guide' => "XS 32 · S 34 · M 36 · L 38 · XL 40 · XXL 42\nCustom measurements are confirmed after the order.",
                'is_active' => true,
                'is_featured' => $best,
                'is_trending' => $trending,
                'is_new_arrival' => $fresh,
                'is_best_seller' => $best,
                'meta_title' => $name.' | Zorrusso',
                'meta_description' => $name.' — '.$fabric.' '.$occasion.' wear by Zorrusso.',
            ]);

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'path' => $image],
                ['alt' => $name, 'is_primary' => true, 'sort_order' => 1]
            );

            $colors = str_contains($categorySlug, 'earring') || str_contains($categorySlug, 'potli')
                ? [['Gold', '#B59360']]
                : [['Ivory', '#F4EFE6'], ['Maroon', '#732E3E']];
            $sizes = str_contains($categorySlug, 'earring') || str_contains($categorySlug, 'potli') || $categorySlug === 'dupattas'
                ? ['Free']
                : ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'Custom'];

            foreach ($colors as [$color, $hex]) {
                foreach ($sizes as $size) {
                    ProductVariant::updateOrCreate(
                        ['sku' => $product->sku.'-'.Str::upper(Str::slug($color)).'-'.$size],
                        [
                            'product_id' => $product->id,
                            'size' => $size,
                            'color' => $color,
                            'color_hex' => $hex,
                            'price' => $price,
                            'stock' => $size === 'Custom' ? 5 : 4,
                            'is_active' => true,
                        ]
                    );
                }
            }
        }

        foreach ([
            ['Festive', 'festive', 'Celebration suits and colour.'],
            ['Party', 'party', 'Evening pieces.'],
            ['Wedding', 'wedding', 'Guest and bridal-adjacent dressing.'],
        ] as $order => [$name, $slug, $description]) {
            Collection::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'description' => $description,
                'image' => 'images/fashion/festive.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => $order + 1,
            ]);
        }

        $festive = Collection::where('slug', 'festive')->first();
        if ($festive) {
            $ids = Product::where('occasion', 'Festive')->pluck('id');
            $festive->products()->syncWithoutDetaching($ids);
        }

        foreach (['images/fashion/hero.jpg', 'images/fashion/suit.jpg', 'images/fashion/festive.jpg', 'images/fashion/jewellery.jpg'] as $order => $image) {
            InstagramPost::updateOrCreate(['image' => $image], [
                'link' => 'https://instagram.com',
                'sort_order' => $order + 1,
                'is_active' => true,
            ]);
        }

        Setting::updateOrCreate(['key' => 'announcement'], ['group' => 'store', 'value' => 'The festive edit is here', 'type' => 'string']);
        Setting::updateOrCreate(['key' => 'footer_story'], ['group' => 'store', 'value' => 'Zorrusso is a house of ethnic suits, festive wear and fashion accessories, designed in Mohali.', 'type' => 'string']);
        Setting::updateOrCreate(['key' => 'about_content'], ['group' => 'store', 'value' => 'Zorrusso designs Indian ethnicwear and accessories with a quiet, modern hand.', 'type' => 'text']);
    }
}

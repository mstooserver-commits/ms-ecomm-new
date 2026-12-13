<?php

namespace Tests\Feature\Store;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_materials_page_and_shopify_compatible_url_are_available(): void
    {
        $this->get('/materials')->assertOk()->assertSee('Polycarbonate and TPU');
        $this->get('/pages/view-materials')->assertOk()->assertSee('Tempered glass');
    }

    public function test_all_products_shopify_compatible_url_is_available(): void
    {
        $this->get('/collections/all')->assertOk()->assertSee('All products')->assertSee('Choose your piece');
    }

    public function test_contact_page_contains_the_showroom_details(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('Sector 74-A')
            ->assertSee('+91 98886 73566');
    }

    public function test_homepage_contains_the_premium_tech_shopping_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Zorrusso — Tech accessories</title>', false)
            ->assertSee('images/brand/favicon.png', false)
            ->assertDontSee('MS Furniture')
            ->assertSee('Everyday tech')
            ->assertSee('Phone Cases')
            ->assertSee('Shop All Tech');
    }
}

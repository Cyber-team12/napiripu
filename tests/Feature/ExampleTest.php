<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_selected_commissions_and_the_testimonial_gallery(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Customer/Home')
            ->has('commissionPorto.CHIBI', 10)
            ->has('commissionPorto.NORMAL', 7)
            ->missing('commissionPorto.CHIBI.0.jenis')
            ->where('commissionPorto.CHIBI.1.subcat', 'Carabiner')
            ->where('commissionPorto.CHIBI.0.img', fn ($path) => str_starts_with($path, '/images/'))
            ->has('testiGallery', 32)
            ->where('testiGallery.0', '/images/Testi/Instagram/Screenshot 2026-10-19 161903.png')
            ->where('testiGallery.31', '/images/Testi/Instagram/Screenshot 2026-10-19 162353.png')
        );
    }
}

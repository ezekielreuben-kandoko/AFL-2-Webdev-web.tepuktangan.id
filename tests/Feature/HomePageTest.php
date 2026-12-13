<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_serves_responsive_webp_images(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('assets/Home/opt/DIA00001-800.webp', false)
            ->assertSee('imagesizes="100vw"', false)
            ->assertDontSee('scroll-reveal', false);
    }

    public function test_home_gallery_uses_compressed_photos(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('assets/Home/opt/DSC04594-480.webp', false)
            ->assertSee('assets/Home/opt/DSC04726-ps-480.webp', false)
            ->assertDontSee('assets/Home/opt/_DSC8838-480.webp', false)
            ->assertDontSee('Home_gallery', false);
    }
}

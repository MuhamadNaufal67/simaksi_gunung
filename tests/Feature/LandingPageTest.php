<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    private function landing(): string
    {
        return $this->get('/')->assertOk()->getContent();
    }

    /** Inner HTML of the first <section> that carries $attribute. */
    private function section(string $html, string $attribute): string
    {
        $this->assertMatchesRegularExpression('/<section[^>]*\b'.$attribute.'\b[^>]*>/', $html, "no section with {$attribute}");
        preg_match('/<section[^>]*\b'.$attribute.'\b[^>]*>(.*?)<\/section>/s', $html, $m);

        return $m[1];
    }

    public function test_landing_renders(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_hero_has_three_parallax_layers_slowest_first(): void
    {
        $hero = $this->section($this->landing(), 'data-hero');

        preg_match_all('/data-parallax-layer[^>]*data-speed="([^"]+)"/', $hero, $m);
        $this->assertSame(['0.15', '0.3', '0.45'], $m[1]);
    }

    public function test_feature_stage_has_three_panels(): void
    {
        $features = $this->section($this->landing(), 'data-feature-pin');

        $this->assertSame(3, preg_match_all('/\bdata-feature-panel\b/', $features));
        $this->assertSame(3, preg_match_all('/\bdata-feature-step\b/', $features));
        $this->assertStringContainsString('data-feature-progress', $features);
        foreach (['Pendaftaran Mudah', 'Aman &amp; Terpercaya', 'Panduan Lengkap'] as $title) {
            $this->assertStringContainsString($title, $features);
        }
    }

    public function test_gunung_track_has_eight_cards(): void
    {
        $gunung = $this->section($this->landing(), 'data-hscroll');

        $this->assertStringContainsString('data-hscroll-track', $gunung);
        $this->assertSame(8, substr_count($gunung, 'class="landing-gunung-card"'));
    }

    public function test_low_resolution_photos_are_not_used(): void
    {
        $this->get('/')
            ->assertDontSee('GunungRinjani.jpg', false)
            ->assertDontSee('GunungBromo.jpg', false);
    }

    /** The hero photo fills a card about 520px wide and tall on desktop: a small source turns to mush. */
    public function test_hero_photo_is_large_enough_for_its_card(): void
    {
        $hero = $this->section($this->landing(), 'data-hero');

        $this->assertMatchesRegularExpression('/<img\b[^>]*\bsrc="[^"]*\/(images\/[^"]+)"/', $hero);
        preg_match('/<img\b[^>]*\bsrc="[^"]*\/(images\/[^"]+)"/', $hero, $m);
        [$width, $height] = getimagesize(public_path($m[1]));
        $this->assertGreaterThanOrEqual(1000, $width, $m[1]);
        $this->assertGreaterThanOrEqual(800, $height, $m[1]);
    }

    public function test_gunung_images_are_lazy_and_sized(): void
    {
        $gunung = $this->section($this->landing(), 'data-hscroll');

        preg_match_all('/<img\b[^>]*>/', $gunung, $m);
        $this->assertCount(8, $m[0]);
        foreach ($m[0] as $img) {
            $this->assertStringContainsString('loading="lazy"', $img);
            $this->assertMatchesRegularExpression('/\swidth="\d+"/', $img);
            $this->assertMatchesRegularExpression('/\sheight="\d+"/', $img);
        }
    }

    public function test_gsap_is_pinned_and_landing_only(): void
    {
        $this->get('/')
            ->assertSee('https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js', false)
            ->assertSee('https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js', false);

        $this->get('/panduan')->assertDontSee('gsap', false);
        $this->get('/login')->assertDontSee('gsap', false);
    }

    public function test_motion_respects_reduced_motion(): void
    {
        $this->get('/')
            ->assertSee('(prefers-reduced-motion: no-preference)', false)
            ->assertSee('(min-width: 768px)', false);
    }

    public function test_hero_decoration_is_hidden_from_assistive_tech(): void
    {
        $hero = $this->section($this->landing(), 'data-hero');

        preg_match_all('/<svg\b[^>]*>/', $hero, $m);
        $this->assertNotEmpty($m[0], 'hero has no ridge svg');
        foreach ($m[0] as $tag) {
            $this->assertStringContainsString('aria-hidden="true"', $tag);
        }
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;

class RegisterPageTest extends TestCase
{
    public function test_register_has_brand_panel_without_nested_scroll(): void
    {
        $html = $this->get('/register')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<div class="[^"]*\bauth-split\b/', $html);
        $this->assertStringContainsString('class="auth-panel"', $html);
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('id="registerForm"', $html);
        $this->assertStringNotContainsString('max-height:76vh', $html);
    }
}

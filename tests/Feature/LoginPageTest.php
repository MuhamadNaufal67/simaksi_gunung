<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginPageTest extends TestCase
{
    public function test_login_page_renders(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_login_has_brand_panel_and_one_h1(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<div class="[^"]*\bauth-split\b/', $html);
        $this->assertStringContainsString('class="auth-panel"', $html);
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('for="email"', $html);
        $this->assertStringContainsString('id="email"', $html);
        $this->assertStringContainsString('id="loginForm"', $html);
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Shared look-and-feel pieces that every layout pulls in through
 * resources/views/partials/simaksi-tokens.blade.php (and layouts/main).
 */
class UiFoundationTest extends TestCase
{
    /** The body::before rule that paints the grain (not the print override). */
    private function grainRule(string $html): string
    {
        preg_match_all('/body::before\s*\{([^}]*)\}/', $html, $m);
        foreach ($m[1] as $rule) {
            if (str_contains($rule, 'position')) {
                return $rule;
            }
        }
        $this->fail('no body::before grain rule found');
    }

    public function test_grain_layer_never_captures_input(): void
    {
        $rule = $this->grainRule($this->get('/panduan')->assertOk()->getContent());

        $this->assertStringContainsString('pointer-events:none', $rule);
        $this->assertStringContainsString('position:fixed', $rule);
        $this->assertStringContainsString('z-index:-1', $rule);
    }

    public function test_grain_is_hidden_when_printing(): void
    {
        $html = $this->get('/panduan')->getContent();

        $this->assertMatchesRegularExpression('/@media print\s*\{[^}]*body::before\s*\{[^}]*display:\s*none/', $html);
    }

    public function test_foundation_tokens_exist(): void
    {
        $html = $this->get('/panduan')->getContent();

        foreach (['--simaksi-fs-display:', '--simaksi-shadow-lg:', '--simaksi-ease:', '.table-stack'] as $needle) {
            $this->assertStringContainsString($needle, $html);
        }
    }

    public function test_active_nav_link_is_announced(): void
    {
        $html = $this->get('/panduan')->getContent();

        // once in the desktop menu, once in the mobile panel
        $this->assertSame(2, substr_count($html, 'aria-current="page"'));
        $this->assertMatchesRegularExpression('/href="[^"]*\/panduan"[^>]*aria-current="page"/', $html);
    }

    public function test_skip_link_targets_main(): void
    {
        $this->get('/panduan')
            ->assertSee('class="skip-link" href="#main-content"', false)
            ->assertSee('id="main-content"', false);
    }

    public function test_grain_reaches_standalone_auth_pages(): void
    {
        $this->get('/login')->assertOk()->assertSee('body::before', false);
    }

    public function test_hero_band_uses_ridge_art(): void
    {
        $html = $this->get('/login')->getContent();

        $this->assertStringContainsString('--simaksi-ridge:url("data:image/svg+xml', $html);
        $this->assertMatchesRegularExpression('/\.simaksi-hero\{[^}]*var\(--simaksi-ridge\)/', $html);
    }

    public function test_card_lift_respects_reduced_motion(): void
    {
        $html = $this->get('/login')->getContent();

        $this->assertStringContainsString('.card-lift:hover', $html);
        $this->assertStringContainsString('.card-lift:focus-within', $html);
        $this->assertMatchesRegularExpression(
            '/prefers-reduced-motion: reduce\)\{[^@]*\.card-lift:hover[^{]*\{transform:none/',
            $html
        );
    }

    public function test_stacked_cells_keep_every_value_in_the_value_column(): void
    {
        $html = $this->get('/login')->getContent();

        // A labelled cell with several children must not wrap the second child into the label column.
        $this->assertStringContainsString(
            '.table-stack tbody td[data-label]:not([data-label=""]):not([colspan]):not(.table-stack-actions) > *{grid-column:2;}',
            $html
        );
    }

    public function test_stacked_cells_do_not_stretch_badges(): void
    {
        $html = $this->get('/login')->getContent();

        $this->assertMatchesRegularExpression('/\.table-stack tbody td\{display:grid;[^}]*justify-items:start;/', $html);
    }

    public function test_stacked_action_buttons_fill_the_row(): void
    {
        $html = $this->get('/login')->getContent();

        $this->assertStringContainsString('.table-stack tbody td.table-stack-actions .btn{flex:1 1 auto;}', $html);
    }

    public function test_stacked_empty_rows_stay_centred(): void
    {
        $html = $this->get('/login')->getContent();

        $this->assertStringContainsString('.table-stack tbody td[colspan]{text-align:center !important;}', $html);
    }

    public function test_table_columns_do_not_split_words_at_table_widths(): void
    {
        $html = $this->get('/login')->getContent();

        // Bootstrap's .text-break (word-break:break-word) lets a column shrink to one letter; at table widths
        // only a word that cannot fit may break, so the column keeps its longest word whole.
        $this->assertMatchesRegularExpression(
            '/@media \(min-width: 768px\)\{[^@]*\.table-stack \.text-break\{word-break:normal !important; overflow-wrap:break-word !important;\}/',
            $html
        );
    }

    public function test_thumbnail_columns_give_way_at_narrow_table_widths(): void
    {
        $html = $this->get('/login')->getContent();

        // Hidden only while the table is a table and too narrow; phones keep the thumbnail in the stacked card.
        $this->assertMatchesRegularExpression(
            '/@media \(min-width: 768px\) and \(max-width: 1599\.98px\)\{[^@]*\.table-stack \.table-col-thumb\{display:none;\}/',
            $html
        );
    }

    public function test_select_text_stops_before_the_arrow(): void
    {
        $html = $this->get('/login')->getContent();

        // The shared padding shorthand gives selects 12px on the right, but Bootstrap's arrow sits 12-28px from the
        // right edge; the select needs its own right padding that clears the arrow.
        $this->assertMatchesRegularExpression('/\.form-control,\.form-select\{[^}]*\}\s*\.form-select\{padding-right:2\.5rem;\}/', $html);
    }

    public function test_stacked_actions_select_fills_row(): void
    {
        $html = $this->get('/login')->getContent();

        $this->assertStringContainsString('.table-stack tbody td.table-stack-actions .form-select{', $html);
    }

    public function test_detail_list_rule_exists(): void
    {
        $html = $this->get('/login')->getContent();

        $this->assertStringContainsString('.simaksi-dl{', $html);
    }

    public function test_sticky_cards_stay_under_sticky_bars(): void
    {
        $html = $this->get('/login')->getContent();

        // Bootstrap's sticky-*-top uses z-index 1020, the same as the admin topbar; cards must sit below it
        $this->assertMatchesRegularExpression('/\.simaksi-sticky\{[^}]*z-index:1;/', $html);
    }

    public function test_auth_split_rules_exist(): void
    {
        $html = $this->get('/login')->getContent();

        $this->assertStringContainsString('.auth-split{', $html);
        $this->assertStringContainsString('.auth-panel{', $html);
        $this->assertMatchesRegularExpression('/@media \(max-width: 991\.98px\)\{[^@]*\.auth-panel\{display:none;\}/', $html);
    }
}

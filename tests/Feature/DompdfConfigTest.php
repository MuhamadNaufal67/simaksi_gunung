<?php

namespace Tests\Feature;

use Barryvdh\DomPDF\Facade\Pdf;
use Tests\TestCase;

class DompdfConfigTest extends TestCase
{
    public function test_font_and_temp_dirs_are_writable(): void
    {
        foreach (['font_dir', 'font_cache', 'temp_dir'] as $key) {
            $dir = config("dompdf.options.{$key}");

            $this->assertIsString($dir, "dompdf.options.{$key} is not set");
            $this->assertTrue(is_dir($dir) && is_writable($dir), "dompdf.options.{$key} ({$dir}) is not a writable directory");
        }
    }

    public function test_pdf_renders(): void
    {
        $output = Pdf::loadHTML('<p>ok</p>')->output();

        $this->assertStringStartsWith('%PDF', $output);
    }
}

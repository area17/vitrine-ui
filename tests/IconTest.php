<?php

namespace A17\VitrineUI\Tests;

use Orchestra\Testbench\TestCase;
use Illuminate\Support\Facades\Blade;
use A17\VitrineUI\VitrineUIServiceProvider;

class IconTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [VitrineUIServiceProvider::class];
    }

    public function test_the_sprite_icon_uses_href_and_an_img_role_when_labelled(): void
    {
        $labelled = Blade::render('<x-vui-icon-output name="close" ariaLabel="Close" />');
        $decorative = Blade::render('<x-vui-icon-output name="close" />');

        $this->assertStringContainsString('<use href="#close">', $labelled);
        $this->assertStringNotContainsString('xlink', $labelled);
        $this->assertStringContainsString('role="img" aria-label="Close"', $labelled);
        $this->assertStringContainsString('aria-hidden="true"', $decorative);
        $this->assertStringNotContainsString('role="img"', $decorative);
    }
}

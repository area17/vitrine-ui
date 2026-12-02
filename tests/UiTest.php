<?php

namespace A17\VitrineUI\Tests;

use A17\VitrineUI\VitrineUI;
use Orchestra\Testbench\TestCase;
use A17\VitrineUI\VitrineUIServiceProvider;

class UiTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [VitrineUIServiceProvider::class];
    }

    public function test_zero_is_a_valid_option_value(): void
    {
        $preset = ['demo' => ['level' => ['0' => 'text-a', '1' => 'text-b'], 'default' => ['level' => '1']]];

        $this->assertSame('text-a', VitrineUI::ui('demo', 'base', ['level' => 0], $preset));
        $this->assertSame('text-a', VitrineUI::ui('demo', 'base', ['level' => '0'], $preset));
        $this->assertSame('text-b', VitrineUI::ui('demo', 'base', ['level' => 1], $preset));
        // Empty values still fall back to the default
        $this->assertSame('text-b', VitrineUI::ui('demo', 'base', ['level' => null], $preset));
        $this->assertSame('text-b', VitrineUI::ui('demo', 'base', ['level' => ''], $preset));
        $this->assertSame('text-b', VitrineUI::ui('demo', 'base', ['level' => false], $preset));
    }
}

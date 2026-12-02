<?php

namespace A17\VitrineUI\Tests;

use Orchestra\Testbench\TestCase;
use Illuminate\Support\Facades\Blade;
use A17\VitrineUI\VitrineUIServiceProvider;

class TabsTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [VitrineUIServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['VitrineUI' => \A17\VitrineUI\Facades\VitrineUI::class];
    }

    public function test_aria_label_and_start_index_reach_the_tab_list(): void
    {
        $html = Blade::render(
            '<x-vui-tabs :tabs-names="[\'One\', \'Two\']" name="demo" ariaLabel="My tabs" :startIndex="1" />',
        );

        $this->assertStringContainsString('aria-label="My tabs"', $html);
        // The second tab is the selected one
        $this->assertMatchesRegularExpression('/id="demo_tab-0"[^>]*aria-selected="false"/s', $html);
        $this->assertMatchesRegularExpression('/id="demo_tab-1"[^>]*aria-selected="true"/s', $html);
    }
}

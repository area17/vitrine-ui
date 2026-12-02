<?php

namespace A17\VitrineUI\Tests;

use Orchestra\Testbench\TestCase;
use Illuminate\Support\Facades\Blade;
use A17\VitrineUI\VitrineUIServiceProvider;

class DateRangeTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [VitrineUIServiceProvider::class];
    }

    public function test_the_range_renders_the_from_and_to_hooks_its_behavior_needs(): void
    {
        $html = Blade::render(
            '<x-vui-form-date-range legend="Dates" :from="[\'name\' => \'from\']" :to="[\'name\' => \'to\']" />',
        );

        // DateRange.js calls getChild('from') and getChild('to') and throws at init when one is missing
        $this->assertSame(1, substr_count($html, 'data-DateRange-from="'));
        $this->assertSame(1, substr_count($html, 'data-DateRange-to="'));
    }

    public function test_the_date_picker_gets_the_max_date(): void
    {
        $html = Blade::render('<x-vui-form-date name="d" picker="true" minDate="2026-01-01" maxDate="2026-12-31" />');

        $this->assertStringContainsString('data-DatePicker-max="2026-12-31"', $html);
    }

    public function test_the_picker_trigger_exposes_its_popup_state(): void
    {
        $html = Blade::render('<x-vui-datepicker />');

        $this->assertStringContainsString('aria-haspopup="dialog"', $html);
        $this->assertStringContainsString('aria-expanded="false"', $html);
    }
}

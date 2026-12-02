<?php

namespace A17\VitrineUI\Tests;

use Orchestra\Testbench\TestCase;
use A17\VitrineUI\Components\Dropdown;
use A17\VitrineUI\VitrineUIServiceProvider;

class DropdownTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [VitrineUIServiceProvider::class];
    }

    public function test_the_default_label_is_translated_and_labels_the_button(): void
    {
        $dropdown = new Dropdown();

        $this->assertSame('Select an option', $dropdown->label);
        $this->assertSame('Select an option', $dropdown->ariaLabel);
        $this->assertSame('Pick', (new Dropdown(label: 'Pick'))->ariaLabel);
        $this->assertSame('Custom', (new Dropdown(ariaLabel: 'Custom', label: 'Pick'))->ariaLabel);
    }
}

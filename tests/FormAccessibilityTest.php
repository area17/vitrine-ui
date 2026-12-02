<?php

namespace A17\VitrineUI\Tests;

use Orchestra\Testbench\TestCase;
use Illuminate\Support\Facades\Blade;
use A17\VitrineUI\VitrineUIServiceProvider;

class FormAccessibilityTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [VitrineUIServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['VitrineUI' => \A17\VitrineUI\Facades\VitrineUI::class];
    }

    public function test_textarea_renders_maxlength_and_minlength(): void
    {
        $html = Blade::render('<x-vui-form-field type="textarea" name="bio" maxlength="200" minlength="0" />');

        $this->assertStringContainsString('maxlength="200"', $html);
        $this->assertStringContainsString('minlength="0"', $html);
    }

    public function test_controls_with_a_server_error_are_invalid(): void
    {
        $this->assertStringContainsString(
            'aria-invalid="true"',
            Blade::render('<x-vui-form-field name="a" error="Required" />'),
        );
        $this->assertStringContainsString(
            'aria-invalid="true"',
            Blade::render('<x-vui-form-field type="textarea" name="a" error="Required" />'),
        );
        $this->assertStringContainsString(
            'aria-invalid="true"',
            Blade::render('<x-vui-form-select name="a" error="Required" :options="[]" />'),
        );
        $this->assertStringContainsString(
            'aria-invalid="true"',
            Blade::render('<x-vui-form-upload name="a" error="Required" />'),
        );

        // Without error, the attribute is not rendered
        $this->assertStringNotContainsString('aria-invalid', Blade::render('<x-vui-form-field name="a" />'));
        $this->assertStringNotContainsString(
            'aria-invalid',
            Blade::render('<x-vui-form-select name="a" :options="[]" />'),
        );
    }

    public function test_password_renders_its_error_hint_and_note(): void
    {
        $html = Blade::render('<x-vui-form-password name="pw" error="Too short" hint="Hint text" note="Note text" />');

        $this->assertStringContainsString('Too short', $html);
        $this->assertStringContainsString('Hint text', $html);
        $this->assertStringContainsString('Note text', $html);
        // The description points at elements that exist
        preg_match('/aria-describedby="([^"]+)"/', $html, $match);
        foreach (explode(' ', $match[1]) as $id) {
            $this->assertStringContainsString('id="' . $id . '"', $html);
        }
    }

    public function test_select_has_no_invalid_readonly_attribute(): void
    {
        $html = Blade::render('<x-vui-form-select name="a" :readonly="true" :options="[]" />');

        $this->assertDoesNotMatchRegularExpression('/<select[^>]*\sreadonly/s', $html);
        $this->assertStringContainsString('aria-readonly="true"', $html);
    }

    public function test_upload_declares_its_behaviors_once(): void
    {
        $html = Blade::render('<x-vui-form-upload name="a" />');

        $this->assertSame(1, substr_count($html, 'data-behavior='));
        $this->assertStringContainsString('data-behavior="Input FileUpload"', $html);
    }
}

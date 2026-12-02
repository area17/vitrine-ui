<?php

namespace A17\VitrineUI\Tests;

use Orchestra\Testbench\TestCase;
use Illuminate\Support\Facades\Blade;
use A17\VitrineUI\Components\Pagination;
use A17\VitrineUI\VitrineUIServiceProvider;

class PaginationTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [VitrineUIServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['VitrineUI' => \A17\VitrineUI\Facades\VitrineUI::class];
    }

    private function pages(): array
    {
        return [1 => ['url' => '/?page=1'], 2 => ['url' => '/?page=2'], 3 => ['url' => '/?page=3']];
    }

    public function test_string_pages_from_the_query_string_are_compared_as_numbers(): void
    {
        $first = new Pagination(pages: $this->pages(), currentPage: '1', lastPage: '3');
        $this->assertTrue($first->onFirstPage);
        $this->assertFalse($first->onLastPage);
        $this->assertSame('/?page=2', $first->nextPageUrl());
        $this->assertNull($first->prevPageUrl());

        $last = new Pagination(pages: $this->pages(), currentPage: '3', lastPage: '3');
        $this->assertTrue($last->onLastPage);
        $this->assertSame('/?page=2', $last->prevPageUrl());

        $selected = array_column(
            array_filter(
                (new Pagination(pages: $this->pages(), currentPage: '2', lastPage: '3'))->dropdownItems,
                fn($item) => $item['selected'],
            ),
            'value',
        );
        $this->assertSame(['/?page=2'], array_values($selected));
    }

    public function test_numbered_pagination_disables_the_first_and_last_links_with_a_string_page(): void
    {
        $render = fn(string $current) => Blade::render(
            '<x-vui-pagination-numbered :pages="$pages" currentPage="' . $current . '" :lastPage="3" />',
            ['pages' => $this->pages()],
        );

        // The disabled previous or next link is rendered as a span, only on the first and last page
        $this->assertSame(1, substr_count($render('1'), 'disabled="disabled"'));
        $this->assertSame(0, substr_count($render('2'), 'disabled="disabled"'));
        $this->assertSame(1, substr_count($render('3'), 'disabled="disabled"'));
    }

    public function test_numbered_pagination_page_links_are_labelled_with_a_translation(): void
    {
        $html = Blade::render('<x-vui-pagination-numbered :pages="$pages" :currentPage="1" :lastPage="3" />', [
            'pages' => $this->pages(),
        ]);

        $this->assertStringContainsString('aria-label="Page 2"', $html);
        $this->assertStringNotContainsString('fe.pagination.page', $html);
    }
}

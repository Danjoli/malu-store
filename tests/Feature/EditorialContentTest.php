<?php

namespace Tests\Feature;

use App\Support\EditorialContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorialContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_editorial_and_trust_pages_are_public_and_indexable(): void
    {
        $routes = [
            'about',
            'contact',
            'faq',
            'size-guide',
            'fabric-guide',
            'inspiration.index',
        ];

        foreach ($routes as $route) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee('name="description"', false)
                ->assertSee('content="index, follow, max-image-preview:large"', false);
        }
    }

    public function test_every_editorial_article_has_substantial_visible_content(): void
    {
        $this->assertCount(10, EditorialContent::all());

        foreach (EditorialContent::all() as $article) {
            $response = $this->get(route('inspiration.show', $article['slug']))
                ->assertOk()
                ->assertSee($article['title'])
                ->assertSee('application/ld+json', false);

            $response->assertSee($article['sections'][0]['paragraphs'][0]);
        }
    }

    public function test_private_customer_flows_are_not_indexed(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('content="noindex, nofollow"', false);
    }

    public function test_filtered_catalog_is_not_indexed(): void
    {
        $this->get(route('catalog.index', ['search' => 'vestido']))
            ->assertOk()
            ->assertSee('content="noindex, follow"', false);
    }
}

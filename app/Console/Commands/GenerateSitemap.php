<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Support\EditorialContent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Gera o sitemap.xml automaticamente da loja Malu Store';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Mantém somente rotas públicas que existem na aplicação.
        $urls = [
            ['loc' => route('home'), 'lastmod' => now()],
            ['loc' => route('catalog.index'), 'lastmod' => now()],
            ['loc' => route('policy'), 'lastmod' => now()],
            ['loc' => route('terms'), 'lastmod' => now()],
            ['loc' => route('privacy'), 'lastmod' => now()],
            ['loc' => route('about'), 'lastmod' => now()],
            ['loc' => route('contact'), 'lastmod' => now()],
            ['loc' => route('faq'), 'lastmod' => now()],
            ['loc' => route('size-guide'), 'lastmod' => now()],
            ['loc' => route('fabric-guide'), 'lastmod' => now()],
            ['loc' => route('inspiration.index'), 'lastmod' => now()],
        ];

        foreach (EditorialContent::all() as $article) {
            $urls[] = [
                'loc' => route('inspiration.show', $article['slug']),
                'lastmod' => $article['updated_at'],
            ];
        }

        $products = Product::query()->where('active', true)->get();

        foreach ($products as $product) {
            $urls[] = [
                'loc' => route('product.show', $product),
                'lastmod' => $product->updated_at,
            ];
        }

        $xml = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $url) {
            $xml[] = '    <url>';
            $xml[] = '        <loc>'.htmlspecialchars($url['loc'], ENT_XML1, 'UTF-8').'</loc>';
            $lastModified = is_string($url['lastmod'])
                ? $url['lastmod']
                : $url['lastmod']->toDateString();
            $xml[] = '        <lastmod>'.$lastModified.'</lastmod>';
            $xml[] = '    </url>';
        }

        $xml[] = '</urlset>';

        File::put(public_path('sitemap.xml'), implode(PHP_EOL, $xml).PHP_EOL);

        $this->info('Sitemap gerado com sucesso!');
    }
}

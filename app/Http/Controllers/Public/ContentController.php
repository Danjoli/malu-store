<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\EditorialContent;

class ContentController extends Controller
{
    public function inspiration()
    {
        return view('public.content.inspiration', [
            'articles' => EditorialContent::all(),
        ]);
    }

    public function article(string $article)
    {
        $content = EditorialContent::find($article);

        abort_unless($content, 404);

        return view('public.content.article', [
            'article' => $content,
            'relatedArticles' => EditorialContent::all()
                ->where('slug', '!=', $article)
                ->take(3),
        ]);
    }
}

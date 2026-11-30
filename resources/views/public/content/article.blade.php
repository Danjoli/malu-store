@extends('layouts.public.app')

@section('title', $article['title'])
@section('meta_description', $article['excerpt'])

@push('head')
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $article['title'] }}">
    <meta property="og:description" content="{{ $article['excerpt'] }}">
    <meta property="og:url" content="{{ route('inspiration.show', $article['slug']) }}">
    <script type="application/ld+json" nonce="{{ Vite::cspNonce() }}">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article['title'],
        'description' => $article['excerpt'],
        'dateModified' => $article['updated_at'],
        'author' => ['@type' => 'Organization', 'name' => 'Malu Store'],
        'publisher' => ['@type' => 'Organization', 'name' => 'Malu Store', 'url' => route('home')],
        'mainEntityOfPage' => route('inspiration.show', $article['slug']),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
    <main class="store-container py-10 sm:py-16">
        <nav class="mb-8 text-xs text-stone-500" aria-label="Navegação estrutural">
            <a href="{{ route('home') }}" class="hover:text-[var(--store-accent-strong)]">Home</a>
            <span aria-hidden="true"> › </span>
            <a href="{{ route('inspiration.index') }}" class="hover:text-[var(--store-accent-strong)]">Malu Inspira</a>
        </nav>

        <article class="mx-auto max-w-3xl">
            <header class="border-b border-[var(--store-border)] pb-8">
                <p class="store-kicker">{{ $article['category'] }} · {{ $article['reading_time'] }}</p>
                <h1 class="store-title mt-3 text-4xl leading-tight sm:text-5xl">{{ $article['title'] }}</h1>
                <p class="store-muted mt-5 text-base leading-7">{{ $article['excerpt'] }}</p>
                <p class="mt-4 text-xs text-stone-400">Atualizado em {{ \Carbon\Carbon::parse($article['updated_at'])->format('d/m/Y') }} · Conteúdo editorial Malu Store</p>
            </header>

            <div class="space-y-10 py-10">
                @foreach ($article['sections'] as $section)
                    <section>
                        <h2 class="store-title text-2xl">{{ $section['title'] }}</h2>
                        <div class="mt-4 space-y-4 text-[15px] leading-8 text-stone-600">
                            @foreach ($section['paragraphs'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            <aside class="store-soft-panel rounded-xl p-6 text-sm leading-6 text-stone-600">
                <strong class="text-stone-900">Precisa de ajuda com uma peça?</strong>
                <p class="mt-2">Envie o nome do produto e suas dúvidas ao atendimento. Quando a composição ou medida não estiver publicada, solicite a conferência da etiqueta antes da compra.</p>
                <a href="{{ route('contact') }}" class="store-link mt-4 inline-flex font-bold">Falar com a Malu Store →</a>
            </aside>
        </article>

        <section class="mx-auto mt-16 max-w-5xl border-t border-[var(--store-border)] pt-10">
            <h2 class="store-title text-center text-3xl">Continue aprendendo</h2>
            <div class="mt-7 grid gap-5 md:grid-cols-3">
                @foreach ($relatedArticles as $related)
                    <a href="{{ route('inspiration.show', $related['slug']) }}" class="store-card p-5 transition hover:-translate-y-1">
                        <span class="store-kicker">{{ $related['category'] }}</span>
                        <strong class="mt-2 block text-base leading-6 text-stone-800">{{ $related['title'] }}</strong>
                    </a>
                @endforeach
            </div>
        </section>
    </main>
@endsection

@extends('layouts.public.app')

@section('title', 'Malu Inspira')
@section('meta_description', 'Guias originais da Malu Store sobre tamanhos, tecidos, caimento, conservação e combinações de moda feminina.')

@section('content')
    <header class="store-divider border-b bg-[var(--store-surface-soft)]">
        <div class="store-container py-14 text-center sm:py-20">
            <p class="store-kicker">Conteúdo para escolher melhor</p>
            <h1 class="store-title mt-3 text-4xl sm:text-5xl">Malu Inspira</h1>
            <p class="store-muted mx-auto mt-5 max-w-2xl text-sm leading-7 sm:text-base">
                Guias práticos para entender tecidos, comparar tamanhos, cuidar das peças e criar combinações que façam sentido para a sua rotina.
            </p>
        </div>
    </header>

    <main class="store-container py-12 sm:py-16">
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($articles as $article)
                <article class="store-card flex h-full flex-col p-6 transition hover:-translate-y-1 hover:shadow-lg">
                    <p class="store-kicker">{{ $article['category'] }} · {{ $article['reading_time'] }}</p>
                    <h2 class="store-title mt-3 text-2xl leading-tight">
                        <a href="{{ route('inspiration.show', $article['slug']) }}" class="hover:text-[var(--store-accent-strong)]">
                            {{ $article['title'] }}
                        </a>
                    </h2>
                    <p class="store-muted mt-4 flex-1 text-sm leading-6">{{ $article['excerpt'] }}</p>
                    <a href="{{ route('inspiration.show', $article['slug']) }}" class="store-link mt-6 text-xs font-bold">Ler guia completo →</a>
                </article>
            @endforeach
        </div>
    </main>
@endsection

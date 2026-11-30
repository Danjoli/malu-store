@extends('layouts.public.app')

@section('title', 'Guia de Tamanhos')
@section('meta_description', 'Aprenda a medir busto, cintura e quadril e a comparar suas medidas com as roupas da Malu Store.')

@section('content')
    <main class="store-container py-12 sm:py-20"><article class="mx-auto max-w-4xl"><p class="store-kicker">Escolha com confiança</p><h1 class="store-title mt-3 text-4xl sm:text-5xl">Guia de tamanhos e medidas</h1><p class="store-muted mt-5 text-base leading-8">As letras P, M, G e GG são referências, mas a modelagem muda entre peças. A melhor comparação usa medidas em centímetros e as características do tecido.</p>
        <div class="mt-10 grid gap-6 md:grid-cols-3"><section class="store-card p-6"><h2 class="store-title text-xl">Busto</h2><p class="mt-3 text-sm leading-7 text-stone-600">Passe a fita ao redor da parte mais larga do busto, mantendo-a paralela ao chão e sem comprimir.</p></section><section class="store-card p-6"><h2 class="store-title text-xl">Cintura</h2><p class="mt-3 text-sm leading-7 text-stone-600">Meça a região mais estreita do tronco. Respire normalmente e não puxe a fita.</p></section><section class="store-card p-6"><h2 class="store-title text-xl">Quadril</h2><p class="mt-3 text-sm leading-7 text-stone-600">Una os pés e contorne a parte mais larga do quadril e glúteos.</p></section></div>
        <section class="mt-10"><h2 class="store-title text-2xl">Como comparar</h2><ol class="mt-5 list-decimal space-y-3 pl-5 text-sm leading-7 text-stone-600"><li>Abra o guia disponível na página do produto.</li><li>Compare primeiro a maior medida necessária para aquela peça.</li><li>Considere se o tecido possui elasticidade e se a modelagem é ajustada ou ampla.</li><li>Quando estiver entre tamanhos, peça orientação ao atendimento antes de comprar.</li></ol></section>
        <aside class="store-soft-panel mt-10 rounded-xl p-6 text-sm leading-7 text-stone-600"><strong class="text-stone-900">Importante:</strong> não publicamos uma tabela universal porque ela poderia induzir a uma escolha incorreta. Cada página de produto deve apresentar o guia compatível com sua modelagem.</aside>
    </article></main>
@endsection

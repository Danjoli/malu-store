@extends('layouts.public.app')

@section('title', 'Guia de Tecidos e Cuidados')
@section('meta_description', 'Entenda composição, elasticidade, forro, transparência e os cuidados indicados na etiqueta das roupas.')

@section('content')
    <main class="store-container py-12 sm:py-20"><article class="mx-auto max-w-4xl"><p class="store-kicker">Conheça o que você veste</p><h1 class="store-title mt-3 text-4xl sm:text-5xl">Guia de tecidos e cuidados</h1><p class="store-muted mt-5 text-base leading-8">O nome comercial de um tecido não informa sozinho quais fibras formam a roupa. A etiqueta interna é a referência para composição e conservação.</p>
        <div class="mt-10 space-y-6"><section class="store-card p-7"><h2 class="store-title text-2xl">Composição</h2><p class="mt-3 text-sm leading-7 text-stone-600">Indica as fibras e seus percentuais. Misturas podem combinar características diferentes, por isso evite deduzir o comportamento apenas pela aparência.</p></section><section class="store-card p-7"><h2 class="store-title text-2xl">Elasticidade e estrutura</h2><p class="mt-3 text-sm leading-7 text-stone-600">Elastano pode acrescentar flexibilidade, mas o resultado depende do percentual e da construção. Forro, trama, espessura e modelagem também influenciam caimento e transparência.</p></section><section class="store-card p-7"><h2 class="store-title text-2xl">Lavagem e secagem</h2><p class="mt-3 text-sm leading-7 text-stone-600">Siga os símbolos da etiqueta. Separe cores, feche zíperes e evite calor ou produtos que não estejam autorizados. Em dúvida, procure limpeza profissional.</p></section></div>
        <div class="store-soft-panel mt-10 rounded-xl p-6 text-sm leading-7 text-stone-600"><strong class="text-stone-900">Informação ausente?</strong> Envie o nome do produto ao atendimento e solicite uma foto legível da etiqueta. Não substituímos a composição real por uma estimativa.</div>
    </article></main>
@endsection

@extends('layouts.public.app')

@section('title', 'Sobre a Malu Store')
@section('meta_description', 'Conheça a proposta, os compromissos de atendimento e a curadoria de moda feminina da Malu Store.')

@section('content')
    <main class="store-container py-12 sm:py-20">
        <article class="mx-auto max-w-4xl">
            <p class="store-kicker">Quem somos</p>
            <h1 class="store-title mt-3 text-4xl sm:text-5xl">Moda escolhida para a vida real</h1>
            <p class="store-muted mt-6 max-w-3xl text-base leading-8">A Malu Store é uma loja online de moda feminina com curadoria voltada a peças versáteis, combinações coordenadas e atendimento próximo antes e depois da compra.</p>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <section class="store-card p-6"><h2 class="store-title text-xl">Escolha consciente</h2><p class="mt-3 text-sm leading-7 text-stone-600">Apresentamos fotos, variações e informações de cada produto para ajudar na comparação. Quando algum dado ainda não estiver disponível, preferimos orientar a conferência da etiqueta a publicar uma informação incerta.</p></section>
                <section class="store-card p-6"><h2 class="store-title text-xl">Atendimento humano</h2><p class="mt-3 text-sm leading-7 text-stone-600">Dúvidas sobre tamanho, tecido, entrega ou troca podem ser encaminhadas pelos canais oficiais. Nosso objetivo é reduzir incertezas antes do pedido e acompanhar a solução depois dele.</p></section>
                <section class="store-card p-6"><h2 class="store-title text-xl">Transparência</h2><p class="mt-3 text-sm leading-7 text-stone-600">As avaliações públicas são reservadas a compras entregues. Políticas de privacidade, troca, devolução e uso permanecem acessíveis no rodapé da loja.</p></section>
            </div>

            <section class="store-soft-panel mt-10 rounded-xl p-7 sm:p-9">
                <h2 class="store-title text-2xl">Nosso compromisso</h2>
                <p class="mt-4 text-sm leading-7 text-stone-600">Manter o catálogo organizado, corrigir informações quando necessário e produzir guias que ajudem clientes a escolher, usar e conservar melhor suas roupas. A seção Malu Inspira reúne esse conteúdo e recebe atualizações editoriais.</p>
                <div class="mt-6 flex flex-wrap gap-3"><a href="{{ route('inspiration.index') }}" class="store-button store-button-primary">Conhecer os guias</a><a href="{{ route('contact') }}" class="store-button store-button-outline">Entrar em contato</a></div>
            </section>
        </article>
    </main>
@endsection

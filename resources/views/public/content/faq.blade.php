@extends('layouts.public.app')

@section('title', 'Perguntas Frequentes')
@section('meta_description', 'Respostas sobre tamanhos, composição, pagamento, entrega, troca e avaliações na Malu Store.')

@section('content')
    @php($questions = [
        ['Como escolher meu tamanho?', 'Compare busto, cintura e quadril com o guia de medidas. Como a modelagem varia entre produtos, não considere apenas a letra do tamanho. Se ficar entre duas medidas, envie seus números ao atendimento.'],
        ['Onde encontro a composição?', 'A composição cadastrada aparece na aba “Composição” do produto. Se ela ainda não estiver disponível, solicite ao atendimento uma conferência da etiqueta antes da compra.'],
        ['As cores são idênticas às fotos?', 'Buscamos representar as cores com fidelidade, mas telas e iluminação podem causar pequenas diferenças. Peça imagens adicionais se a tonalidade for decisiva para você.'],
        ['Como funciona o frete?', 'Informe seu CEP na página do produto ou no checkout para consultar modalidades, prazos e valores disponíveis para o endereço.'],
        ['Como acompanho o pedido?', 'Entre na sua conta para consultar o andamento. Quando houver rastreamento, as informações serão associadas ao pedido.'],
        ['Posso trocar ou devolver?', 'Consulte a Política de Troca e Devolução no rodapé. Prazos e condições dependem do estado da peça, etiquetas e data de recebimento.'],
        ['Quem pode avaliar um produto?', 'Somente clientes autenticados com uma compra entregue daquele produto. A loja não publica avaliações demonstrativas como se fossem opiniões reais.'],
        ['Quais formas de pagamento são aceitas?', 'As opções disponíveis são apresentadas no checkout. Nunca realize pagamento por um canal diferente daquele indicado durante a finalização do pedido.'],
    ])
    <main class="store-container py-12 sm:py-20">
        <div class="mx-auto max-w-4xl">
            <p class="store-kicker">Central de ajuda</p><h1 class="store-title mt-3 text-4xl sm:text-5xl">Perguntas frequentes</h1>
            <div class="mt-10 divide-y divide-[var(--store-border)] border-y border-[var(--store-border)]">
                @foreach ($questions as [$question, $answer])
                    <details class="group py-5"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-bold text-stone-800"><span>{{ $question }}</span><span class="text-xl text-[var(--store-accent)] transition group-open:rotate-45">+</span></summary><p class="mt-4 max-w-3xl text-sm leading-7 text-stone-600">{{ $answer }}</p></details>
                @endforeach
            </div>
            <p class="mt-8 text-sm text-stone-600">Não encontrou sua resposta? <a href="{{ route('contact') }}" class="store-link font-bold">Fale com o atendimento.</a></p>
        </div>
    </main>
@endsection

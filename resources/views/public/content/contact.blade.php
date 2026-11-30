@extends('layouts.public.app')

@section('title', 'Contato e Atendimento')
@section('meta_description', 'Canais oficiais de atendimento da Malu Store para dúvidas sobre produtos, pedidos, entrega e trocas.')

@section('content')
    @php($settings = \App\Models\StoreSetting::current())
    @php($whatsapp = preg_replace('/\D+/', '', $settings->whatsapp ?: '5511931494708'))
    <main class="store-container py-12 sm:py-20">
        <div class="mx-auto max-w-4xl">
            <p class="store-kicker">Fale com a gente</p>
            <h1 class="store-title mt-3 text-4xl sm:text-5xl">Contato e atendimento</h1>
            <p class="store-muted mt-5 max-w-2xl text-base leading-7">Antes de enviar sua mensagem, tenha em mãos o nome do produto ou o número do pedido. Isso ajuda o atendimento a localizar a informação com rapidez.</p>
            <div class="mt-10 grid gap-6 md:grid-cols-2">
                <section class="store-card p-7"><h2 class="store-title text-2xl">WhatsApp</h2><p class="mt-3 text-sm leading-7 text-stone-600">Para medidas, composição, disponibilidade, entrega e acompanhamento do pedido.</p><a href="https://wa.me/{{ $whatsapp }}?text=Olá,%20preciso%20de%20ajuda%20com%20a%20Malu%20Store" target="_blank" rel="noopener noreferrer" class="store-button store-button-primary mt-6">Iniciar conversa</a><p class="mt-4 text-xs text-stone-500">{{ $settings->whatsapp ?: '(11) 93149-4708' }}</p></section>
                <section class="store-card p-7"><h2 class="store-title text-2xl">E-mail</h2><p class="mt-3 text-sm leading-7 text-stone-600">Indicado para solicitações que precisam de documentos, fotos ou um histórico detalhado.</p><a href="mailto:{{ $settings->support_email ?: config('mail.from.address') }}" class="store-button store-button-outline mt-6">Enviar e-mail</a><p class="mt-4 break-all text-xs text-stone-500">{{ $settings->support_email ?: config('mail.from.address') }}</p></section>
            </div>
            <div class="store-soft-panel mt-8 rounded-xl p-6 text-sm leading-7 text-stone-600"><strong class="text-stone-900">Segurança:</strong> a Malu Store não solicita sua senha nem códigos de autenticação pelo atendimento. Pagamentos devem ser realizados somente pelos canais apresentados durante o checkout.</div>
        </div>
    </main>
@endsection

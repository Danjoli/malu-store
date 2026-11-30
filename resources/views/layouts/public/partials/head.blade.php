<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="theme-color" content="#9f4055">
    <meta name="description" content="@yield('meta_description', 'Moda feminina, guias de tamanho, tecidos e peças selecionadas pela Malu Store.')">
    @php
        $isFilteredCatalog = request()->routeIs('home', 'catalog.index') && request()->query() !== [];
        $isPrivateFlow = request()->routeIs('login', 'register', 'password.*', 'cart.*', 'checkout.*', 'favorites.*', 'profile.*', 'payment.*');
        $adsenseEligible = ! $isFilteredCatalog && request()->routeIs(
            'home',
            'catalog.index',
            'product.show',
            'about',
            'faq',
            'size-guide',
            'fabric-guide',
            'inspiration.*',
        );
    @endphp
    @if ($isPrivateFlow)
        <meta name="robots" content="noindex, nofollow">
    @elseif ($isFilteredCatalog)
        <meta name="robots" content="noindex, follow">
    @else
        <meta name="robots" content="index, follow, max-image-preview:large">
    @endif
    <link rel="canonical" href="{{ rtrim(config('app.url'), '/').request()->getPathInfo() }}">

    @include('layouts.partials.theme-init')

    <link
        rel="icon"
        type="image/svg+xml"
        href="{{ asset('favicon.svg') }}?v=2"
    >
    <link
        rel="alternate icon"
        type="image/x-icon"
        href="{{ asset('favicon.ico') }}?v=3"
    >

    <title>@yield('title') - Malu Store</title>

    @stack('head')

    @if ($adsenseEligible && app()->environment('production') && filled(config('services.adsense.client_id')))
        <script
            async
            nonce="{{ Vite::cspNonce() }}"
            src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ config('services.adsense.client_id') }}"
            crossorigin="anonymous"
        ></script>
    @endif

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
    ])

    <style nonce="{{ Vite::cspNonce() }}">
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

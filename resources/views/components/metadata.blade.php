@props(['title', 'description', 'landing'])
@php
    $brand = config('brand.name');
    $heading = $title ? __($title).' · '.$brand : $brand;
    $public = request()->routeIs('home', 'download.show', 'documents.*') && ! request()->has('auth');
@endphp
<title>{{ $heading }}</title>
@if($public)
    @php
        $base = $landing ? route('home').'/' : request()->url();
        $canonical = $base.'?lang='.app()->getLocale();
    @endphp
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    @foreach(['ru', 'en'] as $language)
        <link rel="alternate" hreflang="{{ $language }}" href="{{ $base }}?lang={{ $language }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $base }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brand }}">
    <meta property="og:locale" content="{{ app()->isLocale('ru') ? 'ru_RU' : 'en_US' }}">
    <meta property="og:title" content="{{ $heading }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ asset('aurora.webp') }}">
    <meta name="twitter:card" content="summary_large_image">
    @if($landing)
        <script type="application/ld+json">{!! Illuminate\Support\Js::encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $brand,
            'url' => route('home'),
            'inLanguage' => ['ru', 'en'],
        ]) !!}</script>
    @endif
@else
    <meta name="robots" content="noindex">
@endif

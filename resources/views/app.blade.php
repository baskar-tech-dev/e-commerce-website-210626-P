<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $seoTitle = $seo['title'] ?? config('seo.default_title', 'Maya Sree Fashion');
        $seoDescription = $seo['description'] ?? config('seo.default_description', '');
        $seoKeywords = $seo['keywords'] ?? '';
        $seoRobots = $seo['robots'] ?? 'index, follow';
        $seoCanonical = $seo['canonical'] ?? url()->current();
        $seoOgType = $seo['og_type'] ?? 'website';
        $seoOgImage = $seo['og_image'] ?? url('/asset/profile/logo.png');
        $seoJsonLd = $seo['json_ld'] ?? null;
    @endphp

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    @if(!empty($seoKeywords))
    <meta name="keywords" content="{{ $seoKeywords }}">
    @endif
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">

    <!-- Open Graph -->
    <meta property="og:site_name" content="{{ config('seo.site_name', 'Maya Sree Fashion') }}">
    <meta property="og:type" content="{{ $seoOgType }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoOgImage }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoOgImage }}">

    @if(!empty($seoJsonLd))
    <script type="application/ld+json" id="seo-json-ld">{!! json_encode($seoJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Tamil:wght@500;600;700&family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- <link rel="favicon" href="{{ asset('/profile/logo.png') }}"> -->
    <link rel="shortcut icon" href="/asset/profile/logo.png" type="image/x-icon">

    <!-- Preload Logo & Silk Backdrop for instant Splash Screen display -->
    <link rel="preload" href="/asset/profile/logo.png" as="image">
    <link rel="preload" href="/asset/profile/white_silk_bg.png" as="image">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div id="app"></div>
</body>

</html>
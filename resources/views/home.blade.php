@php
    $mapsUrl      = 'https://maps.app.goo.gl/hcf3Jm4YXNo8DzB5A';
    $instagramUrl = 'https://www.instagram.com/pdstefanus';
    $whatsappUrl  = 'https://api.whatsapp.com/send?phone=6287877828233&text=Hi%20Admin%20PD%20Stefanus!';
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>PD Stefanus Grogol · Ruang aman untuk bertumbuh</title>
    <meta name="description"
        content="Persekutuan Doa OMPKK St. Stefanus Grogol. Setiap Kamis pukul 19.15 di Aula St. Kristoforus Grogol. Terbuka untuk siapa saja, langsung datang tanpa perlu daftar." />
    <meta property="og:title" content="PD Stefanus Grogol" />
    <meta property="og:description" content="Ruang aman untuk bertumbuh bersama dalam Tuhan. Setiap Kamis, 19.15 di Aula St. Kristoforus Grogol." />
    <meta property="og:image" content="{{ asset('images/hero.jpg') }}" />
    <meta property="og:type" content="website" />
    <meta property="twitter:card" content="summary_large_image" />

    <link type="image/png" href="{{ asset('images/logo pd.png') }}" rel="icon" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500&family=Nunito+Sans:wght@400;600;700&display=swap"
        rel="stylesheet">
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">
</head>

<body class="lp">
    <a class="lp-skip" href="#main">Langsung ke konten</a>

    @include('home.header')

    @if (session('message'))
        <div class="lp-toast" role="status">{{ session('message') }}</div>
    @endif

    <main id="main">
        @include('home.hero')
        @include('home.jadwal')
        @include('home.nilai')
        @include('home.tema')
        @include('home.kegiatan')
        @include('home.pertama')
    </main>

    @include('home.footer')

    <a class="lp-wa" href="{{ $whatsappUrl }}" target="_blank" rel="noopener" aria-label="Chat admin lewat WhatsApp">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 20l1.3-3.9A8 8 0 1 1 8 19z"></path>
            <path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1-1.5-2-1-1 1a4 4 0 0 1-2-2l1-1-1-2z"></path>
        </svg>
    </a>
</body>

</html>

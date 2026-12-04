{{--
    partials/pwa-head.blade.php
    Sisipkan di dalam <head> semua halaman siswa:
        @include('partials.pwa-head')
--}}

{{-- Manifest & theme --}}
<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#5A7863">
<meta name="mobile-web-app-capable" content="yes">

{{-- iOS PWA support --}}
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="DISKA">
<link rel="apple-touch-icon" href="/icons/icon-192x192.png">
<link rel="apple-touch-icon" sizes="152x152" href="/icons/icon-152x152.png">
<link rel="apple-touch-icon" sizes="144x144" href="/icons/icon-144x144.png">

{{-- Windows/Edge tiles --}}
<meta name="msapplication-TileImage" content="/icons/icon-144x144.png">
<meta name="msapplication-TileColor" content="#5A7863">
<meta name="msapplication-config" content="none">

{{-- Favicon --}}
<link rel="icon" type="image/x-icon" href="{{ asset('logo.ico') }}">
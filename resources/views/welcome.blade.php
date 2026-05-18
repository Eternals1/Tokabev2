<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Tokabe.id - Advertising Agency Solutions in Medan, Sumatera') }}</title>

    <!-- Font dari Google Fonts (Opsional, sesuaikan dengan desain kamu) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Memanggil Tailwind CSS lewat Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-white antialiased text-gray-900">

    <!-- 1. Navbar Component -->
    <x-navbar />

    <!-- Data Dummy Sementara biar Component Services bisa render tanpa error database -->
    @php
        $dummyServices = [
            (object)[
                'id' => 1, 
                'judul' => 'Premium Strategic Location DOOH', 
                'title_id' => 'DOOH Lokasi Strategis Premium',
                'formattedService' => 'SUPER and ICONIC LOCATION Advertising LED video displays in MEDAN. Menjangkau audiens dengan visual yang tajam dan dinamis.', 
                'ikon' => 'fas fa-tv'
            ],
            (object)[
                'id' => 2, 
                'judul' => 'Videography & Photography', 
                'title_id' => 'Videografi & Fotografi',
                'formattedService' => 'Membuat video profile perusahaan, dokumentasi event, hingga promosi kreatif dengan tim profesional kami.', 
                'ikon' => 'fas fa-camera'
            ]
        ];
    @endphp

    <main>
        <!-- 2. Services Component -->
        <x-home.services :services="$dummyServices" />

        <!-- 3. Interactive Map Component -->
        <x-home.map />
    </main>

    <!-- Nanti Footer Component taruh di sini ya! -->

</body>
</html>
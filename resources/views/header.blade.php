@php
// Script deteksi halaman ala Laravel
$pageName = '';
if (Request::is('introduction')) {
    $pageName = 'INTRODUCTION';
} elseif (Request::is('skills')) {
    $pageName = 'SKILLS';
} elseif (Request::is('projects')) {
    $pageName = 'PROJECTS';
} elseif (Request::is('contact')) {
    $pageName = 'CONTACT';
}
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - DINA NABILA SARI</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Gunakan asset() untuk memanggil CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css?v=4') }}">
</head>
<body>

<header>
    <div class="container d-flex justify-content-between align-items-center relative">
        <div class="left-nav z-10">
            <a href="{{ url('/') }}" class="nav-item">Home</a>
        </div>
        
        <div class="logo text-center z-10" style="display: flex; flex-direction: column; align-items: center;">
            <img src="{{ asset('assets/img/logo_its.png') }}" alt="Logo ITS" class="logo-img">
            
            @if($pageName != '')
                <div class="header-page-title">
                    <span class="title-text">{{ $pageName }}</span>
                    <div class="title-line"></div>
                </div>
            @endif
        </div>

        <div class="right-nav z-10">
            <a href="{{ url('contact') }}" class="nav-item">Contact</a>
        </div>
    </div>
</header>
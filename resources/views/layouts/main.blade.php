<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>The Doctor | @yield('title')</title> 
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/latihan_4.css') }}"> 
</head>
<body class="d-flex flex-column min-vh-100">

<!-- ================= HEADER ================= -->
<header class="navbar navbar-expand-lg navbar-light fixed-top" style="background: #FFFF00;">
    <a class="navbar-brand" href="{{ url('/') }}">
        <div class="logo"><img src="{{ asset('assets/images/logo rossi.jpg') }}" alt="Logo Rossi"></div>
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <nav class="navbar-nav menu ml-auto">
            <!-- Link menu sekarang sudah diarahkan ke URL yang kita buat di web.php -->
            <a class="nav-link menu-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a> 
            <a class="nav-link menu-link {{ Request::is('history') ? 'active' : '' }}" href="{{ url('/history') }}">History</a>
            <a class="nav-link menu-link {{ Request::is('statistic') ? 'active' : '' }}" href="{{ url('/statistic') }}">Statistic</a>
            <a class="nav-link menu-link {{ Request::is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a>
        </nav>
    </div>
</header>

<!-- ================= AREA KONTEN DINAMIS ================= -->
<!-- Di sinilah isi halaman (Slider, Chart, Form) akan disisipkan -->
<main style="flex: 1;">
    @yield('content')
</main>

<!-- ================= FOOTER ================= -->
<footer class="footer mt-auto">
    <div class="footer-content-wrap text-center py-4">
        <p>© 2024 The Doctor Fanpage. All Rights Reserved. | Dibuat untuk menghormati Legenda MotoGP.</p>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ================= AREA SCRIPT DINAMIS ================= -->
@stack('scripts')

</body>
</html>
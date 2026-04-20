<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dieng Fun Holidays - Sewa Jeep & Wisata Dataran Tinggi Dieng. Bersama pemandu lokal berpengalaman.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dieng Fun Holidays - Wisata Seru Dataran Tinggi Dieng')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body>

<nav class="navbar" id="navbar">
    <div class="navbar-inner">
        <a href="{{ route('beranda') }}" class="navbar-brand">
            <div class="brand-icon">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
            </div>
            <div>
                <span class="brand-name">Dieng Fun Holidays</span>
                <span class="brand-tagline">Wisata Dataran Tinggi</span>
            </div>
        </a>

        <button class="hamburger" id="hamburger" aria-label="Buka menu">
            <span></span><span></span><span></span>
        </button>

       
        <div class="nav-overlay" id="navOverlay"></div>
      
        <ul class="nav-links" id="navLinks">
            <li>
                <a href="{{ route('beranda') }}"
                   class="{{ request()->routeIs('beranda') || request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('jeep') }}"
                   class="{{ request()->routeIs('jeep') ? 'active' : '' }}">
                    <i class="fas fa-truck-monster"></i> Jeep Dieng
                </a>
            </li>
            <li>
                <a href="{{ route('trip') }}"
                   class="{{ request()->routeIs('trip') ? 'active' : '' }}">
                    <i class="fas fa-star"></i> Paket Full Trip
                </a>
            </li>
            <li>
                <a href="{{ route('kontak') }}"
                   class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
                    <i class="fas fa-info-circle"></i> Tentang Kami
                </a>
            </li>
            <li>
                <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}" target="_blank" class="nav-cta">
                    <i class="fab fa-whatsapp"></i> Pesan Sekarang
                </a>
            </li>
        </ul>
    </div>
</nav>


<main>
    @yield('content')
</main>

<footer>
    <div class="footer-inner">
        <div>
            <a href="{{ route('beranda') }}" class="navbar-brand" style="text-decoration:none;">
                <div class="brand-icon" style="width:48px;height:48px;">
                     <img src="{{ asset('images/logo.png') }}" alt="Logo">
                </div>
                <div>
                    <span class="brand-name" style="font-size:22px">Dieng Fun Holidays</span>
                    <span class="brand-tagline">Wisata Dataran Tinggi</span>
                </div>
            </a>
            <p class="footer-desc">
                Mitra wisata terpercaya di Dataran Tinggi Dieng. Pengalaman petualangan yang tak terlupakan bersama driver lokal berpengalaman.
            </p>
            <div class="footer-socials">
                <a href="https://www.instagram.com/diengfunholidays" target="_blank" class="social-btn"><i class="fab fa-instagram"></i></a>
                <a href="https://www.tiktok.com/@diengfun" target="_blank" class="social-btn"><i class="fab fa-tiktok"></i></a>
                <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}" target="_blank" class="social-btn"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h4>Navigasi</h4>
            <ul>
                <li><a href="{{ route('beranda') }}">Beranda</a></li>
                <li><a href="{{ route('jeep') }}">Paket Jeep Dieng</a></li>
                <li><a href="{{ route('trip') }}">Paket Full Trip</a></li>
                <li><a href="{{ route('kontak') }}">Tentang Kami</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Kontak</h4>
            <div class="footer-contact-item">
                <i class="fab fa-whatsapp"></i>
                <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}">+62 851-5885-9102</a>
            </div>
            <div class="footer-contact-item">
                <i class="fas fa-phone"></i>
                <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}">+62 851-5885-9102</a>
            </div>
            <div class="footer-contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <a href="https://maps.google.com/?q=Jl.+Dieng,+Kec.+Kejajar,+Kabupaten+Wonosobo,+Jawa+Tengah,+Indonesia" target="_blank">
                    Jl. Dieng, Kec. Kejajar, Kabupaten Wonosobo <br>Jawa Tengah, Indonesia
                </a>
            </div>
            <div class="footer-contact-item">
                <i class="fas fa-clock"></i>
                <span>Buka 24 Jam (By Appointment)</span>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© {{ date('Y') }} Dieng Fun Holidays. All rights reserved.</p>
    </div>
</footer>

<a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}?text=Halo,%20saya%20ingin%20info%20paket%20wisata%20Fun%20Jeep%20Dieng"
   target="_blank" class="wa-float" title="Chat WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

@stack('scripts')
</body>
</html>
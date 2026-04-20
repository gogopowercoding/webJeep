@extends('layouts.app')

@section('title', 'Dieng Fun Holidays - Wisata Jeep Dataran Tinggi Dieng')

@push('styles')
    @vite('resources/css/home.css')
@endpush

@section('content')

<section class="hero">
    <div class="hero-bg-wrap">
        <div class="hero-bg-panel"
            style="background-image: url('{{ asset('images/home.webp') }}')">
        </div>
        <div class="hero-bg-panel"
            style="background-image: url('{{ asset('images/hometengaah.webp') }}')">
        </div>
        <div class="hero-bg-panel"
        style="background-image: url('{{ asset('images/hometengah.webp') }}')">
    </div>
    </div>
    <div class="hero-overlay"></div>

    <div class="hero-content">
        <h1>Jelajahi Keajaiban<br><em>Dataran Tinggi Dieng</em></h1>
        <p class="hero-desc">
            Sunrise memukau di Sikunir, Telaga Warna yang misterius, Candi Hindu tertua Jawa —
            semua dalam satu petualangan bersama Dieng Fun Holidays.
        </p>
        <div class="hero-actions">
            <a href="{{ route('jeep') }}" class="btn btn-gold">
                <i class="fas fa-map"></i> Lihat Paket Wisata
            </a>
            <a href="{{ route('kontak') }}" class="btn btn-outline">
                <i class="fab fa-whatsapp"></i> Tentang Kami
            </a>
        </div>
    </div>

    <div class="hero-stats-bar">
        <div class="hero-stat">
            <div class="hero-stat-number">5.000+</div>
            <div class="hero-stat-label">Wisatawan Puas</div>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-number">2+</div>
            <div class="hero-stat-label">Tahun Pengalaman</div>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-number">4.9 ⭐</div>
            <div class="hero-stat-label">Rating</div>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-number">12</div>
            <div class="hero-stat-label">Destinasi</div>
        </div>
    </div>
</section>

<section class="features">
    <div class="features-inner">
        <div class="features-header">
            <div class="section-label">Kenapa Kami</div>
            <h2 class="section-title">Mengapa Memilih<br>Dieng Fun Holidays?</h2>
        </div>
        <div class="features-grid">
            @foreach($features as $feature)
            <div class="feature-card">
                <div class="feature-icon"><i class="fas {{ $feature['icon'] }}"></i></div>
                <h3>{{ $feature['title'] }}</h3>
                <p>{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>



<section class="gallery-strip">
    <div class="gallery-strip-title">
        <div class="section-label">Galeri Foto</div>
        <h2 class="section-title">Trip Momen <br>Dieng Fun Holidays</h2>
    </div>

    @php
    $gallery = [
        ['img' => asset('images/galeri1.webp'), 'title' => 'Golden Sunrise Sikunir', 'sub' => 'Bukit Sikunir, Dieng'],
        ['img' => asset('images/galeri2.webp'), 'title' => 'Panorama Pegunungan',     'sub' => 'Dataran Tinggi Dieng'],
        ['img' => asset('images/galeri3.webp'), 'title' => 'Telaga Warna',            'sub' => 'Keajaiban Alam Dieng'],
        ['img' => asset('images/galeri4.webp'), 'title' => 'Perkebunan Dieng',        'sub' => 'Agrowisata Dataran Tinggi'],
        ['img' => asset('images/galeri5.webp'), 'title' => 'Lautan Awan',             'sub' => 'Di atas 2000 mdpl'],
        ['img' => asset('images/galeri6.webp'), 'title' => 'Kawah Aktif',             'sub' => 'Kawah Sikidang'],
        ['img' => asset('images/galeri7.webp'), 'title' => 'Bintang Malam Dieng',     'sub' => 'Milky Way dari Dieng'],
    ];
    @endphp

    <div class="gallery-scroll" id="galleryScroll">
        @foreach($gallery as $g)
        <div class="gallery-item">
            <img src="{{ $g['img'] }}" alt="{{ $g['title'] }}" loading="lazy">
            <div class="gallery-caption">
                <strong>{{ $g['title'] }}</strong>
                <span>{{ $g['sub'] }}</span>
            </div>
        </div>
        @endforeach
    </div>

    <div class="gallery-nav">
        <button id="galleryPrev" aria-label="Sebelumnya"><i class="fas fa-chevron-left"></i></button>
        <button id="galleryNext" aria-label="Selanjutnya"><i class="fas fa-chevron-right"></i></button>
    </div>
</section>


<section class="cta-section">
    <div class="cta-img-side">
        <img src="{{asset('images/bawah.webp')}}"
             alt="Wisata Dieng bersama Fun Jeep" loading="lazy">
    </div>
    <div class="cta-content-side">
        <div class="cta-inner">
            <div class="section-label">Mulai Petualangan</div>
            <h2>Siap Menjelajahi<br>Dataran Tinggi Dieng?</h2>
            <p>Hubungi kami sekarang untuk konsultasi gratis dan rencanakan wisata impian Anda di Dataran Tinggi Dieng.</p>
            <div class="cta-actions">
                <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}" target="_blank" class="btn btn-gold">
                    <i class="fab fa-whatsapp"></i> Chat via WhatsApp
                </a>
                <a href="{{ route('kontak') }}" class="btn btn-outline">
                    <i class="fas fa-paper-plane"></i> Kirim Pesan
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

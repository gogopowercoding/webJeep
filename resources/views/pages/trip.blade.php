@extends('layouts.app')

@section('title', 'Paket Full Trip Dieng - Dieng Fun Holidays')

@push('styles')
    @vite('resources/css/trip.css')
@endpush

@section('content')

<div class="page-hero">
    <div class="page-hero-bg" style="background-image: url('{{ asset('images/fulltrip.webp') }}');"></div>
    <div class="page-hero-content">
        <div class="section-label">Paket Privat Trip</div>
        <h1>Paket Lengkap<br><em>Dataran Tinggi Dieng</em></h1>
        <p>Nikmati pengalaman wisata Dieng yang menyeluruh — transportasi, penginapan, makan, dan pemandu sudah kami siapkan.</p>
    </div>
</div>

<section class="trip-section">
    <div class="trip-grid">
        @foreach($packages as $pkg)
        <div class="trip-card {{ $pkg['popular'] ? 'popular' : '' }}">

            @if($pkg['popular'])
                <div class="popular-ribbon">🔥 Paling Favorit</div>
            @endif

            <div class="trip-card-body">

                <div class="trip-card-name">{{ $pkg['name'] }}</div>

                <div class="trip-price-row">
                    <span class="trip-price">Rp {{ $pkg['price'] }}</span>
                    <span class="trip-price-sub">{{ $pkg['persons'] }}</span>
                </div>

                <div class="trip-meta-pills">
                    <span class="trip-pill">
                        <i class="fas fa-clock"></i> {{ $pkg['duration'] }}
                    </span>
                    <span class="trip-pill">
                        <i class="fas fa-users"></i> {{ $pkg['min_persons'] }}
                    </span>
                    <span class="trip-pill">
                        <i class="fas fa-sun"></i> Start: {{ $pkg['start_time'] }}
                    </span>
                </div>

                <div class="trip-dests-label">Destinasi Kunjungan</div>
                <div class="trip-dests">
                    @foreach($pkg['destinations'] as $dest)
                        <span class="trip-dest-chip">
                            <i class="fas fa-mountain"></i> {{ $dest }}
                        </span>
                    @endforeach
                </div>

                <div class="trip-includes-label">Sudah Termasuk</div>
                <div class="trip-includes">
                    @foreach($pkg['includes'] as $item)
                        <span class="trip-include-chip">
                            <i class="fas fa-check-circle"></i> {{ $item }}
                        </span>
                    @endforeach
                </div>

                <div class="trip-cta-row">
                    <a href="{{ route('trip.show', $pkg['slug']) }}" class="trip-cta-detail">
                        <i class="fas fa-eye"></i> Lihat Detail
                    </a>
                     <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}?text=Halo!%20Saya%20tertarik%20dengan%20{{ urlencode($pkg['name']) }}%20seharga%20Rp%20{{ $pkg['price'] }}."
                       target="_blank" class="trip-cta">
                        <i class="fab fa-whatsapp"></i> Pesan Paket Ini
                    </a>
                </div>

            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="info-section">
    <div class="info-inner">
        <div class="info-img-collage">
            <div class="info-img-main">
                <img src="{{ asset('images/galeri2.webp') }}" alt="Wisata Dieng">
            </div>
            <div class="info-img-secondary">
                <img src="{{ asset('images/kamar4.webp') }}" alt="Panorama Dieng">
            </div>
            <div class="info-img-badge">
                <strong>2+</strong>
                Tahun Melayani
            </div>
        </div>
        <div class="info-content">
            <div class="section-label">Mengapa Pilih Full Trip</div>
            <h2 class="section-title">Wisata Tanpa Ribet,<br>Semua Sudah Kami Urus</h2>
            <p>Cukup datang dan nikmati. Kami yang mengurus transportasi, penginapan, konsumsi, hingga tiket masuk ke setiap destinasi.</p>
            <ul class="info-checklist">
                <li><i class="fas fa-car"></i> Transportasi nyaman PP</li>
                <li><i class="fas fa-bed"></i> Penginapan terpilih di Dieng</li>
                <li><i class="fas fa-utensils"></i> Konsumsi lengkap selama trip</li>
                <li><i class="fas fa-map-marked-alt"></i> Pemandu wisata lokal berpengalaman</li>
                <li><i class="fas fa-ticket-alt"></i> Tiket masuk semua destinasi</li>
            </ul>
            <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}" target="_blank" class="btn btn-forest">
                <i class="fab fa-whatsapp"></i> Konsultasi Gratis
            </a>
        </div>
    </div>
</section>
@endsection
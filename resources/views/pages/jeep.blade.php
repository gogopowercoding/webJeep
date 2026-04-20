@extends('layouts.app')

@section('title', 'Paket Jeep Dieng - Dieng Fun Holidays')

@push('styles')
    @vite('resources/css/jeep.css')
@endpush

@section('content')

<div class="page-hero">
    <div class="page-hero-bg"
        style="background-image: url('{{ asset('images/buatjeepw.webp') }}');">
    </div>

    <div class="page-hero-content">
        <div class="section-label">Sewa Jeep Dieng</div>
        <h1>Paket Wisata Jeep<br><em>Dataran Tinggi Dieng</em></h1>
        <p>Jelajahi keindahan alam di Dataran Tinggi dengan armada jeep bersama driver lokal berpengalaman.</p>
    </div>
</div>

<section class="jeep-section">
    <div class="jeep-grid">
@foreach($packages as $i => $pkg)
<div class="jeep-card {{ $pkg['popular'] ? 'popular' : '' }}">

    @if($pkg['popular'])
        <div class="popular-ribbon">🔥 Paling Favorit</div>
    @endif

    <div class="jeep-card-body">

        <div class="jeep-card-name">{{ $pkg['name'] }}</div>

        <div class="jeep-price-row">
            <span class="jeep-price">Rp {{ $pkg['price'] }}</span>
            <span class="jeep-price-sub">/jeep · {{ $pkg['persons'] }}</span>
        </div>

        <div class="jeep-meta-pills">
            <span class="jeep-pill">
                <i class="fas fa-clock"></i> {{ $pkg['duration'] }}
            </span>

            <span class="jeep-pill">
                <i class="fas fa-map-marker-alt"></i> {{ $pkg['meeting_point'] }}
            </span>

            <span class="jeep-pill">
                <i class="fas fa-sun"></i> Start: {{ $pkg['start_time'] }}
            </span>
            @foreach($pkg['addons'] as $addon)
                <span class="jeep-pill jeep-pill-addon">
                    <i class="fas fa-plus-circle"></i> {{ $addon }}
                </span>
            @endforeach
        </div>

        <div class="jeep-dests-label">Destinasi Kunjungan</div>

        <div class="jeep-dests">
            @foreach($pkg['destinations'] as $dest)
                <span class="jeep-dest-chip">
                    <i class="fas fa-mountain"></i> {{ $dest }}
                </span>
            @endforeach
        </div>
        
        <div class = "jeep-cta-row">
           <a href="{{ route('jeep.show', $pkg['slug']) }}" class="jeep-cta-detail">
                <i class="fas fa-eye"></i> Lihat Detail
            </a>
            <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}?text=Halo!%20Saya%20tertarik%20dengan%20{{ urlencode($pkg['name']) }}%20seharga%20Rp%20{{ $pkg['price'] }}."
            target="_blank" class="jeep-cta">
                <i class="fab fa-whatsapp"></i> Pesan Paket Ini
            </a>
        </div>
    </div>
</div>
@endforeach
</div>
</section>
@endsection

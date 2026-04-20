<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $package['name'] }} — Dieng Fun Holidays</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;900&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite('resources/css/detailjeep.css')
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="detail-navbar">
        <a href="{{ route('trip') }}" class="detail-back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
        <span class="detail-navbar-title">{{ $package['name'] }}</span>
    </nav>

    {{-- HERO --}}
    <section class="detail-hero">
        @if($package['popular'])
            <div class="detail-hero-badge">
                <i class="fas fa-fire"></i> Paling Favorit
            </div>
        @endif
        <h1 class="detail-hero-title">{{ $package['name'] }}</h1>
        <div class="detail-hero-pills">
            <span class="detail-pill">
                <i class="fas fa-clock"></i> {{ $package['duration'] }}
            </span>
            <span class="detail-pill">
                <i class="fas fa-users"></i> {{ $package['min_persons'] }}
            </span>
            <span class="detail-pill">
                <i class="fas fa-sun"></i> Start {{ $package['start_time'] }}
            </span>
            <span class="detail-pill">
                <i class="fas fa-map-marker-alt"></i> {{ $package['meeting_point'] }}
            </span>
        </div>
    </section>

    {{-- MAIN --}}
    <main class="detail-main">

        {{-- PRICE CARD --}}
        <div class="detail-price-card {{ $package['popular'] ? 'popular' : '' }}">
            <div>
                <div class="detail-price-label">Harga Mulai Dari</div>
                <div class="detail-price-amount">Rp {{ $package['price'] }}</div>
            </div>
            <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}?text={{ urlencode('Halo! Saya tertarik dengan ' . $package['name'] . '. Boleh info lebih lanjut?') }}"
               target="_blank"
               class="detail-wa-btn">
                <i class="fab fa-whatsapp"></i> Pesan Sekarang
            </a>
        </div>

        {{-- HARGA PER JUMLAH PESERTA --}}
        @if(!empty($package['price_tiers']))
        <section class="detail-section">
            <div class="detail-section-label">Daftar Harga / Orang</div>
            <div class="detail-price-tiers">
                @foreach($package['price_tiers'] as $tier)
                <div class="detail-price-tier-item">
                    <span class="detail-tier-persons">
                        <i class="fas fa-user"></i> {{ $tier['persons'] }}
                    </span>
                    <span class="detail-tier-price">Rp {{ $tier['price'] }}/orang</span>
                </div>
                @endforeach
            </div>
        </section>
        <div class="detail-divider"></div>
        @endif

       

        {{-- INFO BLOCKS --}}
        <section class="detail-section">
            <div class="detail-section-label">Informasi Paket</div>
            <div class="detail-info-grid">
                <div class="detail-info-block">
                    <div class="detail-info-icon"><i class="fas fa-clock"></i></div>
                    <div class="detail-info-meta">Durasi</div>
                    <div class="detail-info-value">{{ $package['duration'] }}</div>
                </div>
                <div class="detail-info-block">
                    <div class="detail-info-icon"><i class="fas fa-users"></i></div>
                    <div class="detail-info-meta">Min. Peserta</div>
                    <div class="detail-info-value">{{ $package['min_persons'] }}</div>
                </div>
                <div class="detail-info-block">
                    <div class="detail-info-icon"><i class="fas fa-sun"></i></div>
                    <div class="detail-info-meta">Waktu Mulai</div>
                    <div class="detail-info-value">{{ $package['start_time'] }}</div>
                </div>
                <div class="detail-info-block">
                    <div class="detail-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="detail-info-meta">Meeting Point</div>
                    <div class="detail-info-value">{{ $package['meeting_point'] }}</div>
                </div>
            </div>
        </section>

        <div class="detail-divider"></div>

        {{-- INCLUDES & EXCLUDES --}}
        <section class="detail-section">
            <div class="detail-two-col">
                <div>
                    <div class="detail-section-label">Sudah Termasuk</div>
                    <div class="detail-chips-col">
                        @foreach($package['includes'] as $item)
                            <span class="detail-chip detail-chip--green">
                                <i class="fas fa-check-circle"></i> {{ $item }}
                            </span>
                        @endforeach
                    </div>
                </div>
                <div>
                    <div class="detail-section-label">Tidak Termasuk</div>
                    <div class="detail-chips-col">
                        @foreach($package['excludes'] as $item)
                            <span class="detail-chip detail-chip--red">
                                <i class="fas fa-times-circle"></i> {{ $item }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <div class="detail-divider"></div>

         {{-- GAMBAR PENGINAPAN / TRIP --}}
        @if(!empty($package['images']))
        <section class="detail-section">
            <div class="detail-section-label">Penginapan</div>
            <div class="detail-gallery">
                @foreach($package['images'] as $img)
                    <div class="detail-gallery-item">
                        <img src="{{ asset($img) }}" alt="Foto {{ $package['name'] }}" loading="lazy">
                    </div>
                @endforeach
            </div>
        </section>
        <div class="detail-divider"></div>
        @endif

        {{-- DESTINATIONS --}}
        <section class="detail-section">
            <div class="detail-section-label">Destinasi Kunjungan</div>
            <div class="detail-dests-grid">
                @foreach($package['destinations'] as $dest)
                    <div class="detail-dest-item">
                        <div class="detail-dest-icon"><i class="fas fa-mountain"></i></div>
                        {{ $dest }}
                    </div>
                @endforeach
            </div>
        </section>

        <div class="detail-divider"></div>

        {{-- ITINERARY --}}
        <section class="detail-section">
            <div class="detail-section-label">Jadwal Perjalanan</div>
            <div class="detail-timeline">
                @foreach($package['itinerary'] as $row)
                    @php
                        $isLast      = $loop->last;
                        $isOptional  = str_contains(strtolower($row['activity']), 'biaya pribadi');
                        $isDayHeader = str_contains($row['time'], 'HARI');
                    @endphp

                    @if($isDayHeader)
                        <div class="detail-tl-day-header">
                            <i class="fas fa-calendar-day"></i> {{ $row['time'] }}
                        </div>
                    @else
                        <div class="detail-tl-row {{ $isLast ? 'is-last' : '' }} {{ $isOptional ? 'is-optional' : '' }}">
                            <div class="detail-tl-aside">
                                <div class="detail-tl-dot"></div>
                                @if(!$loop->last && !str_contains($package['itinerary'][$loop->index + 1]['time'] ?? '', 'HARI'))
                                    <div class="detail-tl-line"></div>
                                @endif
                            </div>
                            <div class="detail-tl-content">
                                <span class="detail-tl-time">{{ $row['time'] }}</span>
                                <span class="detail-tl-activity">{{ $row['activity'] }}</span>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>

        {{-- CATATAN --}}
        @if(!empty($package['notes']))
        <div class="detail-divider"></div>
        <section class="detail-section">
            <div class="detail-section-label">Catatan</div>
            <div class="detail-notes">
                @foreach($package['notes'] as $note)
                    <div class="detail-note-item">
                        <i class="fas fa-info-circle"></i>
                        <span>{{ $note }}</span>
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        <div class="detail-divider"></div>

    </main>

    {{-- WA FLOAT --}}
    <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}?text={{ urlencode('Halo! Saya tertarik dengan ' . $package['name'] . '. Apakah masih tersedia?') }}"
       target="_blank"
       class="wa-float"
       title="Pesan via WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

</body>
</html>
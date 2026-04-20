@extends('layouts.app')
@section('title', 'Kontak & Pemesanan - Dieng Fun Holidays')

@push('styles')
    @vite('resources/css/kontak.css')
@endpush

@section('content')

<div class="page-hero">
    <div class="page-hero-bg"
        style="background-image: url('{{ asset('images/buat kontakw.webp') }}');"
    ></div>
    <div class="page-hero-content">
        <div class="section-label">Hubungi Kami</div>
        <h1>Kontak <em>& Pemesanan</em></h1>
        <p>Siap membantu perjalanan wisata Anda ke Dieng. Hubungi kami via WhatsApp atau isi formulir di bawah ini.</p>
    </div>
</div>

<section class="contact-section">
    <div class="contact-inner">

        <div class="contact-info">
            <h2>Informasi Kontak</h2>
            <p>Kami siap melayani setiap hari. Hubungi kami untuk konsultasi paket wisata, atau pertanyaan lainnya.</p>

         {{-- WhatsApp --}}
            <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}" 
            target="_blank" 
            class="contact-item contact-item--link">
                <div class="contact-icon"><i class="fab fa-whatsapp"></i></div>
                <div class="contact-item-text">
                    <h4>WhatsApp Utama</h4>
                    <span>+62 851-5885-9102</span>
                </div>
            </a>

            {{-- Lokasi --}}
            <a href="https://maps.google.com/?q=Jl.+Dieng,+Kec.+Kejajar,+Kabupaten+Wonosobo,+Jawa+Tengah,+Indonesia" 
            target="_blank" 
            class="contact-item contact-item--link">
                <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="contact-item-text">
                    <h4>Lokasi</h4>
                    <span>Jl. Dieng, Kec. Kejajar, Kabupaten Wonosobo <br>Jawa Tengah, Indonesia</span>
                </div>
            </a>
            <div class="contact-item">
                <div class="contact-icon"><i class="fas fa-clock"></i></div>
                <div class="contact-item-text">
                    <h4>Jam Operasional</h4>
                    <p>Senin – Minggu, 24 Jam<br><small>(Tur dimulai 03.00–05.00 WIB)</small></p>
                </div>
            </div>
        </div>

        <div class="contact-form">
            <h3>Formulir Pemesanan</h3>
            <p>Isi form di bawah, kami akan redirect Anda ke WhatsApp untuk konfirmasi pemesanan.</p>

            @if(session('success'))
                <div class="alert-success"> {{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert-error"> Mohon lengkapi semua field yang diperlukan.</div>
            @endif

            <form action="{{ route('kontak.send') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap *</label>
                        <input type="text" id="nama" name="nama"
                               value="{{ old('nama') }}"
                               placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="form-group">
                        <label for="telepon">Nomor Telepon *</label>
                        <input type="tel" id="telepon" name="telepon"
                               value="{{ old('telepon') }}"
                               placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="form-group">
                        <label for="paket">Pilih Paket *</label>
                        <select id="paket" name="paket" required>
                            <option value="">-- Pilih Paket --</option>
                            <option value="Zona Favorit - Rp 1.000.000" {{ old('paket') === 'Zona Favorit - Rp 1.000.000' ? 'selected' : '' }}>Zona Favorit – Rp 1.000.000</option>
                            <option value="Zona Favorit Sunrise  - Rp 1.200.000">Zona Favorit Sunrise – Rp 1.200.000</option>
                            <option value="Zona Fun 1 - Rp 550.000">Zona Fun 1 – Rp 550.000</option>
                            <option value="Zona Fun 1 Sunrise - Rp 750.000">Zona Fun 1 Sunrise – Rp 750.000</option>
                            <option value="Zona Fun 2 - Rp 850.000">Zona Fun 2 – Rp 850.000</option>
                            <option value="Zona Fun 2 Sunrise - Rp 1.000.000">Zona Fun 2 Sunrise – Rp 1.000.000</option>
                            <option value="Zona Fun 3 - Rp 700.000">Zona Fun 3 – Rp 700.000</option>
                            <option value="Zona Fun 3 Sunrise - Rp 900.000">Zona Fun 3 Sunrise – Rp 900.000</option>
                            <option value="Paket Full Trip 1 Hari- Rp550.000 ">Paket Full Trip – Rp 550.000</option>
                            <option value="Zona Fun 3 Sunrise - Rp 900.000">Zona Fun 3 Sunrise – Rp 900.000</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tanggal">Tanggal Kunjungan *</label>
                        <input type="date" id="tanggal" name="tanggal"
                               value="{{ old('tanggal') }}"
                               min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group full">
                        <label for="pesan">Pesan / Permintaan Khusus</label>
                        <textarea id="pesan" name="pesan"
                                  placeholder="Ceritakan kebutuhan wisata Anda...">{{ old('pesan') }}</textarea>
                    </div>
                </div>

                <button type="submit" class="form-submit">
                    <i class="fab fa-whatsapp"></i> Kirim via WhatsApp
                </button>
                <p class="form-note">
                    <i class="fas fa-lock"></i>
                    Form ini akan diteruskan ke WhatsApp kami secara otomatis
                </p>
            </form>
        </div>

    </div>
</section>

@endsection

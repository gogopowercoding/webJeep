<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TripController extends Controller
{
    public function index()
    {
        $packages = $this->getPackages();
        return view('pages.trip', compact('packages'));
    }

    public function show(string $slug)
    {
        $packages = $this->getPackages();
        $package  = collect($packages)->firstWhere('slug', $slug);
        if (!$package) abort(404);
        return view('pages.trip-detail', compact('package'));
    }

    private function getPackages(): array
    {
        return [

            /* ══════════════════════════════════════════
             *  PAKET 1 — FULL TRIP 1 HARI
             * ══════════════════════════════════════════ */
            [
                'slug'          => 'trip-1-hari',
                'name'          => 'PRIVAT TRIP DIENG 1 HARI',
                'price'         => '550.000',
                'duration'      => '1 Hari',
                'persons'       => 'Per orang',
                'min_persons'   => '1',
                'meeting_point' => 'Lokasi Penjemputan',
                'start_time'    => '07.00 WIB',
                'popular'       => true,

                /* Gambar — isi path asset sesuai lokasi file kamu */
                'images'        => [
                    'images/kamar.webp',
                    'images/kamar2.webp',
                    'images/kamar3.webp',
                    'images/kamar4.webp',
                ],

                /* Harga bertingkat berdasarkan jumlah peserta */
                'price_tiers'   => [
                    ['persons' => '1 Peserta', 'price' => '1.700.000'],
                    ['persons' => '2 Peserta', 'price' => '900.000'],
                    ['persons' => '3 Peserta', 'price' => '700.000'],
                    ['persons' => '4 Peserta', 'price' => '550.000'],
                    ['persons' => '5 Peserta', 'price' => '780.000'],
                    ['persons' => '6 Peserta', 'price' => '670.000'],
                    ['persons' => '7 Peserta', 'price' => '620.000'],
                    ['persons' => '8 Peserta', 'price' => '550.000'],
                ],

                'includes'      => [
                    'Unit Jeep 1 Hari',
                    'Driver Wisata',
                    'Penginapan 1 Malam',
                    'Tiket Wisata',
                    'BBM',
                    'Parkir',
                ],
                'excludes'      => [
                    'Makan (biaya pribadi)',
                    'Oleh-oleh',
                    'Pengeluaran Pribadi',
                ],
                'destinations'  => [
                    'Sunrise Point',
                    'Candi Arjuna',
                    'Batu Ratapan Angin',
                    'Air Terjun Sikarim',
                    'Swis Van Java',
                    'Telaga Menjer',
                    'Kebun Teh Panama',
                ],
                'notes'         => [
                    'Privat trip tidak digabung dengan group lain',
                    'Unip Jeep dan Penginapan disesuaikan dengan jumlah peserta',
                    'Minimal 1 peserta bisa jalan',
                    'Itinerary bersifat fleksibel dan bisa di ubah',
                    'Bisa request atau tambah destinasi',
                ],
                'itinerary'     => [
                    ['time' => 'HARI 1',         'activity' => ''],
                    ['time' => '14.00',          'activity' => 'Check In di Penginapan (Bisa Sesuai Kesepakatan)'],
                    ['time' => 'Waktu Setelahnya', 'activity' => 'Waktu Bebas (Trip dilaksanakan di hari kedua)'],
                    ['time' => 'HARI 2',         'activity' => ''],
                    ['time' => '03.00',          'activity' => 'Penjemputan di Terminal / Sesuai Kesepakatan'],
                    ['time' => '04.00 – 07.00', 'activity' => 'Sunrise Point Sesuai Keinginan'],
                    ['time' => '07.00 – 08.00', 'activity' => 'Sarapan (biaya pribadi)'],
                    ['time' => '08.00 – 09.00', 'activity' => 'Candi Arjuna'],
                    ['time' => '09.00 – 10.00', 'activity' => 'Batu Ratapan Angin'],
                    ['time' => '10.00 – 11.00', 'activity' => 'Kawah Sikidang'],
                    ['time' => '11.00 – 12.00', 'activity' => 'Makan Siang (biaya pribadi)'],
                    ['time' => '12.00 – 13.00', 'activity' => 'Air Terjun Sikarim'],
                    ['time' => '13.00 – 14.00', 'activity' => 'Swis Van Java'],
                    ['time' => '14.00 – 15.00', 'activity' => 'Telaga Menjer'],
                    ['time' => '15.00 – 16.00', 'activity' => 'Kebun Teh Panama'],
                    ['time' => '16.00',          'activity' => 'Trip Selesai dan Di Antar Sesuai Kesepakatan'],
                ],
            ],

            /* ══════════════════════════════════════════
             *  PAKET 2 — FULL TRIP 2 HARI 1 MALAM
             * ══════════════════════════════════════════ */
            [
                'slug'          => 'trip-2-hari-1-malam',
                'name'          => 'FULL TRIP 2 HARI 1 MALAM',
                'price'         => '655.000',
                'duration'      => '2 Hari 1 Malam',
                'persons'       => 'Per orang',
                'min_persons'   => 'Min. 4 orang',
                'meeting_point' => 'Meeting Point Wonosobo',
                'start_time'    => '07.00 WIB',
                'popular'       => false,

                /* Gambar — isi path asset sesuai lokasi file kamu */
                'images'        => [
                     'images/kamar.webp',
                     'images/kamar2.webp',
                     'images/kamar3.webp',
                     'images/kamar4.webp',
                ],

                /* Harga bertingkat */
                'price_tiers'   => [
                    ['persons' => '1 Peserta', 'price' => '1.980.000'],
                    ['persons' => '2 Peserta', 'price' => '1.055.000'],
                    ['persons' => '3 Peserta', 'price' => '830.000'],
                    ['persons' => '4 Peserta', 'price' => '655.000'],
                    ['persons' => '5 Peserta', 'price' => '920.000'],
                    ['persons' => '6 Peserta', 'price' => '790.000'],
                    ['persons' => '7 Peserta', 'price' => '730.000'],
                    ['persons' => '2 Peserta', 'price' => '655.000'],
                ],

                'includes'      => [
                    'Penginapan 1 Malam',
                    'Unit Jeep Wisata 2 Hari',
                    'Driver Wisata',
                    'Tiket Wisata',
                ],
                'excludes'      => [
                    'Makan (biaya pribadi)',
                    'Oleh-oleh',
                    'Pengeluaran Pribadi',
                ],
                'destinations'  => [
                    'Sunrise Sikunir',
                    'Taman Langit',
                    'Candi Arjuna',
                    'Batu Ratapan Angin',
                    'Kawah Sikidang',
                    'Bukit Scooter',
                    'Air Terjun Sikarim',
                    'Swis Van Java',
                    'Telaga Menjer',
                    'Kebun Teh Panama',
                ],
                'notes'         => [
                    'Privat trip tidak digabung dengan group lain',
                    'Unip Jeep dan Penginapan disesuaikan dengan jumlah peserta',
                    'Minimal 1 peserta bisa jalan',
                    'Itinerary bersifat fleksibel dan bisa di ubah',
                    'Bisa request atau tambah destinasi',
                ],
                'itinerary'     => [
                    ['time' => 'HARI 1',         'activity' => ''],
                    ['time' => '07.00',          'activity' => 'Penjemputan di Terminal / Sesuai Kesepakatan'],
                    ['time' => '08.00 – 09.00', 'activity' => 'Perjalanan Menuju Taman Langit'],
                    ['time' => '09.00 – 10.00', 'activity' => 'Taman Langit'],
                    ['time' => '10.00 – 11.00', 'activity' => 'Candi Arjuna'],
                    ['time' => '11.00 – 12.00', 'activity' => 'Batu Ratapan Angin'],
                    ['time' => '12.00 – 13.00', 'activity' => 'Makan Siang (biaya pribadi)'],
                    ['time' => '13.00 – 14.00', 'activity' => 'Kawah Sikidang'],
                    ['time' => '14.00',          'activity' => 'Cek In Penginapan dan Istirahat'],
                    ['time' => '16.30 – 18.00', 'activity' => 'Sunset Bukit Scooter'],
                    ['time' => '18.00 – 19.00', 'activity' => 'Makan Malam'],
                    ['time' => '19.00',          'activity' => 'Waktu Bebas'],
                    ['time' => 'HARI 2',         'activity' => ''],
                    ['time' => '03.00',          'activity' => 'Penjemputan dan Menuju Sunrise Point'],
                    ['time' => '04.00 – 07.00', 'activity' => 'Sunrise Sikunir dan Explore Telaga Cebong'],
                    ['time' => '07.00 – 08.00', 'activity' => 'Cek out Penginapan dan Sarapan (biaya pribadi)'],
                    ['time' => '08.00 – 09.00', 'activity' => 'Air Terjun Sikarim'],
                    ['time' => '09.00 – 10.00', 'activity' => 'Swis Van Java'],
                    ['time' => '10.00 – 11.00', 'activity' => 'Telaga Menjer'],
                    ['time' => '11.00 – 12.00', 'activity' => 'Kebun Teh Panama'],
                    ['time' => '12.00 – 13.00', 'activity' => 'Makan Siang (biaya pribadi)'],
                    ['time' => '13.00 – 14.00', 'activity' => 'Belanja di Pusat Oleh-oleh (biaya pribadi)'],
                    ['time' => '14.00',          'activity' => 'Trip Selesai dan Di Antar ke Terminal / Sesuai Kesepakatan'],
                ],
            ],
        ];
    }
}
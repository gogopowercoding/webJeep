<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $features = [
            [
                'icon' => 'fa-mountain',
                'title' => 'Pemandu Lokal Ahli',
                'desc' => 'Dipandu oleh driver lokal Dieng yang menguasai setiap medan dataran tinggi dengan pengetahuan budaya dan alam yang mendalam.'
            ],
            [
                'icon' => 'fa-car',
                'title' => 'Armada Jeep Terawat',
                'desc' => 'Armada Jeep yang terawat, nyaman, dan aman untuk medan terjal Dieng.'
            ],
            [
                'icon' => 'fa-calendar-check',
                'title' => 'Jadwal Fleksibel',
                'desc' => 'Tur bisa disesuaikan dengan kebutuhan Anda, tersedia paket sunrise, siang, hingga full day.'
            ],
            [
                'icon' => 'fa-star',
                'title' => 'Kepuasan Pelanggan',
                'desc' => 'Ribuan wisatawan telah mempercayakan petualangan Dieng mereka kepada kami dengan rating tertinggi.'
            ],
        ];


        return view('pages.home', compact('features'));
    }
}

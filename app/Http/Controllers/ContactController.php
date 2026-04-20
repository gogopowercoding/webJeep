<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.kontak');
    }

    public function send(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'paket' => 'required|string',
            'tanggal' => 'required|date',
            'pesan' => 'nullable|string|max:1000',
        ]);

        $message = "Halo, saya ingin memesan:\n";
        $message .= "Nama: " . $request->nama . "\n";
        $message .= "Telepon: " . $request->telepon . "\n";
        $message .= "Paket: " . $request->paket . "\n";
        $message .= "Tanggal: " . $request->tanggal . "\n";
        if ($request->pesan) {
            $message .= "Pesan: " . $request->pesan;
        }

        $waNumber = '6285158859102'; 
        $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode($message);

        return redirect($waUrl);
    }
}

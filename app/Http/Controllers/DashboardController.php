<?php

namespace App\Http\Controllers;

use App\Models\Arpel;
use App\Models\Contact;
use App\Models\DokumenDasarHukum;
use App\Models\KategoriDasarHukum;
use App\Models\Picture;
use App\Models\Pnbp;
use App\Models\Sop;
use App\Models\Sosmed;
use App\Models\Struktur;
use App\Models\Syarat;
use App\Models\TataCara;
use App\Models\Video;
use App\Models\VisiMisi;

class DashboardController extends Controller
{
    public function index()
    {
        // Kartu ringkasan utama
        $totalSop = Sop::count();
        $totalPnbp = Pnbp::count();
        $totalTataCara = TataCara::count();
        $totalSyarat = Syarat::count();

        // Kartu ringkasan tambahan
        $totalDokumenHukum = DokumenDasarHukum::count();
        $totalKategoriHukum = KategoriDasarHukum::count();
        $totalAreaPelayanan = Arpel::count();
        $totalGambar = Picture::count();

        // Data terbaru
        $sopTerbaru = Sop::latest()->take(5)->get();
        $dokumenTerbaru = DokumenDasarHukum::with('kategori')->latest()->take(5)->get();

        // Profil & kontak
        $contact = Contact::latest()->first();
        $visiMisi = VisiMisi::latest()->first();
        $misi = [];
        if ($visiMisi) {
            $misi = is_array($visiMisi->misi) ? $visiMisi->misi : (json_decode($visiMisi->misi, true) ?? []);
        }

        // Checklist kelengkapan konten website
        $kelengkapan = [
            ['label' => 'Visi & Misi',       'ok' => (bool) $visiMisi],
            ['label' => 'Kontak',            'ok' => (bool) $contact],
            ['label' => 'Struktur Organisasi', 'ok' => Struktur::exists()],
            ['label' => 'Video Profil',      'ok' => Video::exists()],
            ['label' => 'Area Pelayanan',    'ok' => $totalAreaPelayanan > 0],
            ['label' => 'Galeri / Gambar',   'ok' => $totalGambar > 0],
            ['label' => 'Sosial Media Aktif', 'ok' => Sosmed::where('is_active', 1)->exists()],
            ['label' => 'Data PNBP',         'ok' => $totalPnbp > 0],
            ['label' => 'Tata Cara',         'ok' => $totalTataCara > 0],
            ['label' => 'Syarat Layanan',    'ok' => $totalSyarat > 0],
        ];
        $terisi = collect($kelengkapan)->where('ok', true)->count();
        $persenKelengkapan = (int) round($terisi / count($kelengkapan) * 100);

        return view('dashboard.index', compact(
            'totalSop', 'totalPnbp', 'totalTataCara', 'totalSyarat',
            'totalDokumenHukum', 'totalKategoriHukum', 'totalAreaPelayanan', 'totalGambar',
            'sopTerbaru', 'dokumenTerbaru',
            'contact', 'visiMisi', 'misi',
            'kelengkapan', 'terisi', 'persenKelengkapan'
        ));
    }
}
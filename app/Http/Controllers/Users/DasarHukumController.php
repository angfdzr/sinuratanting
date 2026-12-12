<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\DokumenDasarHukum;
use App\Models\Picture;
use App\Models\Sosmed;
use Illuminate\Http\Request;

class DasarHukumController extends Controller
{
    public function index()
    {
        $dataContact = Contact::first();
        $dataSosmed = Sosmed::get();
        $dataLogo = Picture::where('is_header', true)->get();
        $dataFooterLogo = Picture::get();

        $perKategori = DokumenDasarHukum::orderBy('urutan')->orderBy('id')
            ->get()
            ->groupBy('kategori_id');

        $regulasi = $perKategori->get(1, collect());

        $standar = collect([
            3 => 'Manual',
            5 => 'Operator, Supervisor & Instructor Competency',
            6 => 'SOP',
            9 => 'Standard Maintenance',
        ])
            ->mapWithKeys(fn($nama, $id) => [$nama => $perKategori->get($id, collect())])
            ->filter(fn($daftar) => $daftar->isNotEmpty());

        return view('Users.dasar_hukum.index', compact(
            'dataContact',
            'dataSosmed',
            'dataLogo',
            'dataFooterLogo',
            'regulasi',
            'standar'
        ));
    }
}

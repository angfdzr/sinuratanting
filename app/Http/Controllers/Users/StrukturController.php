<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Picture;
use App\Models\Sosmed;
use App\Models\Struktur;
use Illuminate\Http\Request;

class StrukturController extends Controller
{
    public function index()
    {
        $dataContact = Contact::first();
        $dataSosmed = Sosmed::get();
        $dataLogo = Picture::where('is_header', true)->get();
        $dataFooterLogo = Picture::get();
        $dataStruktur = Struktur::first();
        return view('Users.struktur_organisasi.index', compact('dataContact', 'dataSosmed', 'dataLogo', 'dataFooterLogo', 'dataStruktur'));
    }
}

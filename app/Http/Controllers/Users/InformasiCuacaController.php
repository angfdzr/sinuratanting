<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Picture;
use App\Models\Sosmed;
use Illuminate\Http\Request;

class InformasiCuacaController extends Controller
{
    public function index()
    {
        $dataContact = Contact::first();
        $dataSosmed = Sosmed::get();
        $dataLogo = Picture::where('is_header', true)->get();
        $dataFooterLogo = Picture::get();
        return view('Users.informasi_cuaca.index', compact('dataContact', 'dataSosmed', 'dataLogo', 'dataFooterLogo'));
    }
}

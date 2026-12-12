<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Picture;
use App\Models\Sosmed;
use App\Models\Syarat;
use Illuminate\Http\Request;

class SyaratLayananController extends Controller
{
    public function index()
    {
        $dataContact = Contact::first();
        $dataSosmed = Sosmed::get();
        $dataLogo = Picture::where('is_header', true)->get();
        $dataFooterLogo = Picture::get();
        $dataSyaratLayanan = Syarat::get();
        return view('Users.syarat_layanan.index', compact('dataContact', 'dataSosmed', 'dataLogo', 'dataFooterLogo', 'dataSyaratLayanan'));
    }
}

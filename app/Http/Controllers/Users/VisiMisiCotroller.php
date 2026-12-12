<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Picture;
use App\Models\Sosmed;
use App\Models\VisiMisi;
use Illuminate\Http\Request;

class VisiMisiCotroller extends Controller
{
    public function index(){
        $dataVisiMisi = VisiMisi::first();
        $dataContact = Contact::first();
        $dataSosmed = Sosmed::get();
        $dataLogo = Picture::where('is_header', true)->get();
        $dataFooterLogo = Picture::get();
        return view('Users.visi_misi.index', compact('dataVisiMisi', 'dataContact', 'dataSosmed', 'dataLogo', 'dataFooterLogo'));
    }
}

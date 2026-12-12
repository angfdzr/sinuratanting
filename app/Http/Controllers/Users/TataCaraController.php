<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Picture;
use App\Models\Sosmed;
use App\Models\TataCara;
use Illuminate\Http\Request;

class TataCaraController extends Controller
{
    public function index()
    {
        $dataContact = Contact::first();
        $dataSosmed = Sosmed::get();
        $dataLogo = Picture::where('is_header', true)->get();
        $dataFooterLogo = Picture::get();
        $dataTataCara = TataCara::get();
        return view('Users.tata_cara.index', compact('dataContact', 'dataSosmed', 'dataLogo', 'dataFooterLogo', 'dataTataCara'));
    }
}

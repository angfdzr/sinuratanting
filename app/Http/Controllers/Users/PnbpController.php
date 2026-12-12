<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Picture;
use App\Models\Pnbp;
use App\Models\Sosmed;
use Illuminate\Http\Request;

class PnbpController extends Controller
{
    public function index()
    {
        $dataContact = Contact::first();
        $dataSosmed = Sosmed::get();
        $dataLogo = Picture::where('is_header', true)->get();
        $dataFooterLogo = Picture::get();
        $dataPnbp = Pnbp::get();
        return view('Users.pnbp.index', compact('dataContact', 'dataSosmed', 'dataLogo', 'dataFooterLogo', 'dataPnbp'));
    }
}

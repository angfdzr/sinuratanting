<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Picture;
use App\Models\Sop;
use App\Models\Sosmed;
use Illuminate\Http\Request;

class SopController extends Controller
{
    public function index()
    {
        $dataContact = Contact::first();
        $dataSosmed = Sosmed::get();
        $dataLogo = Picture::where('is_header', true)->get();
        $dataFooterLogo = Picture::get();
        $dataSop = Sop::get();
        return view('Users.sop.index', compact('dataContact', 'dataSosmed', 'dataLogo', 'dataFooterLogo', 'dataSop'));
    }
}

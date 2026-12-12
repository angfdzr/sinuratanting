<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Picture;
use App\Models\Sosmed;
use Illuminate\Http\Request;

class SejarahController extends Controller
{
    public function index()
    {
        $dataContact = Contact::first();
        $dataSosmed = Sosmed::get();
        $dataLogo = Picture::where('is_header', true)->get();
        $dataFooterLogo = Picture::get();
        return view('Users.sejarah.index', compact('dataContact', 'dataSosmed', 'dataLogo', 'dataFooterLogo'));
    }
}

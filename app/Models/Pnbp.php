<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pnbp extends Model
{
    protected $fillable = [
        'content',
        'image',
        'file',
        'file_name',
    ];
}

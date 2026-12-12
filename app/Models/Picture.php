<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Picture extends Model
{
    protected $fillable = [
        'file_name',
        'file',
        'is_header',
        'order',
    ];
}

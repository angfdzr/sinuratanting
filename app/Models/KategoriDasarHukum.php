<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriDasarHukum extends Model
{
    protected $fillable = [
        'parent_id',
        'nama_kategori'
    ];

    public function parent()
    {
        return $this->belongsTo(KategoriDasarHukum::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(KategoriDasarHukum::class, 'parent_id');
    }

    public function dokumen()
    {
        return $this->hasMany(DokumenDasarHukum::class, 'kategori_id');
    }
}

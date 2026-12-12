<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenDasarHukum extends Model
{
    protected $fillable = [
        'kategori_id',
        'judul',
        'nomor_dokumen',
        'tahun',
        'penerbit',
        'deskripsi',
        'file',
        'link_eksternal',
        'urutan'
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'urutan' => 'integer',
        ];
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriDasarHukum::class, 'kategori_id');
    }

    public function getUrlAttribute(): ?string
    {
        if ($this->link_eksternal) {
            return $this->link_eksternal;
        }

        if (! $this->file) {
            return null;
        }

        // File lama di public/doc, file upload baru di storage/app/public
        return str_starts_with($this->file, 'doc/')
            ? asset($this->file)
            : asset('storage/' . $this->file);
    }
}

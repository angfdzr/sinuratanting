<?php

namespace App\View\Components\KategoriDasarHukum;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormKategoriDasarHukum extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.kategori-dasar-hukum.form-kategori-dasar-hukum');
    }
}

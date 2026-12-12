<?php

namespace App\View\Components\DokumenDasarHukum;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormDokumenDasarHukum extends Component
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
        return view('components.dokumen-dasar-hukum.form-dokumen-dasar-hukum');
    }
}

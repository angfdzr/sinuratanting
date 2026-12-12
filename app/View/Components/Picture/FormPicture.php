<?php

namespace App\View\Components\Picture;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormPicture extends Component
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
        return view('components.picture.form-picture');
    }
}

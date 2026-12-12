<?php

namespace App\View\Components\TopBar;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TopBar extends Component
{
    public function __construct(
        public $dataContact,
        public $dataSosmed,
    ) {
        //
    }

    public function render(): View|Closure|string
    {
        return view('components.top-bar.top-bar');
    }
}
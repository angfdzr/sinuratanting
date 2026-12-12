<?php

namespace App\View\Components\Sosmed;

use App\Models\Sosmed;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormSosmed extends Component
{
    /**
     * Create a new component instance.
     */
    public $id, $name, $icon, $link, $is_active;
    public function __construct($id = null)
    {
        if ($id){
            $sosmed = Sosmed::find($id);
            $this->id = $sosmed->id;
            $this->name = $sosmed->name;
            $this->icon = $sosmed->icon;
            $this->link = $sosmed->link;
            $this->is_active = $sosmed->is_active;
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.sosmed.form-sosmed');
    }
}

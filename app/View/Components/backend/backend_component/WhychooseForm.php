<?php

namespace App\View\Components\backend\backend_component;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class WhychooseForm extends Component
{
    public $whychoose;

    public $isEdit;

    /**
     * Create a new component instance.
     */
    public function __construct($whychoose = null, $isEdit = false)
    {
        $this->whychoose = $whychoose;
        $this->isEdit = $isEdit;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.backend.backend_component.whychoose-form');
    }
}

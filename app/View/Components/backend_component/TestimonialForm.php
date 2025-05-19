<?php

namespace App\View\Components\backend\backend_component;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TestimonialForm extends Component
{
    public $testimonial;

    public $isEdit;

    /**
     * Create a new component instance.
     */
    public function __construct($testimonial = null, $isEdit = false)
    {
        $this->testimonial = $testimonial;
        $this->isEdit = $isEdit;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.backend.backend_component.testimonial-form');
    }
}

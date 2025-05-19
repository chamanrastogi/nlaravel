<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class JobPostitionForm extends Component
{
    public $jobPosition;

    public $isEdit;

    /**
     * Create a new component instance.
     */
    public function __construct($jobPosition = null, $isEdit = false)
    {
        $this->jobPosition = $jobPosition;
        $this->isEdit = $isEdit;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.backend.backend_component.job-postition-form');
    }
}

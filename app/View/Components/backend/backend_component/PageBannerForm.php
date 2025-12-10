<?php

namespace App\View\Components\backend\backend_component;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PageBannerForm extends Component
{
    public $pagebanner;

    public $menus;

    public $isEdit;

    /**
     * Create a new component instance.
     */
    public function __construct($pagebanner = null, $menus = null, $isEdit = false)
    {
        $this->pagebanner = $pagebanner;
        $this->menus = $menus;
        $this->isEdit = $isEdit;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.backend.backend_component.page-banner-form');
    }
}

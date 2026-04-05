<?php

namespace App\View\Components\backend\backend_component;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SideMenuItem extends Component
{
    public $routeId;

    public $icon;

    public $label;

    public $submenu;

    public $activeRoutes;

    public $expandedRoutes;

    public $permission;

    /**
     * Create a new component instance.
     */
    public function __construct($routeId, $icon, $label, $submenu = [], $activeRoutes = [], $expandedRoutes = [], $permission = null)
    {
        $this->routeId = $routeId;
        $this->icon = $icon;
        $this->label = $label;
        $this->submenu = $submenu;
        $this->activeRoutes = $activeRoutes;
        $this->expandedRoutes = $expandedRoutes;
        $this->permission = $permission;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.backend.backend_component.side-menu-item');
    }
}

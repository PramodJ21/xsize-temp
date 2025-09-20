<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MenuLink extends Component
{
    public string $permission;
    public string $route;
    public string $label;

    public function __construct(string $permission, string $route, string $label)
    {
        $this->permission = $permission;
        $this->route = $route;
        $this->label = $label;
    }

    public function render()
    {
        return view('components.menu-link');
    }
}

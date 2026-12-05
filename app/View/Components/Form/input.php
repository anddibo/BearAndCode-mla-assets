<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class input extends Component
{

    public string $icon;
    public string $iconPosition;
    public string $type;
    public string $name;
    public string $placeholder;
    public string $size;
    public string $label;

    /**
     * Create a new component instance.
     */
    public function __construct($type, $name, $placeholder, $size, $icon = "", $iconPosition = "", $label = "")
    {
        $this->icon = $icon;
        $this->iconPosition = $iconPosition;
        $this->type = $type;
        $this->name = $name;
        $this->placeholder = $placeholder;
        $this->size = $size;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.input');
    }
}

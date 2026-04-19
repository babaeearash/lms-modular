<?php

namespace Modules\Input\app\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class SimpleInput extends Component
{
    /**
     * Create a new component instance.
     */
    public ?string $label;
    public ?string $id;
    public string $type;

    public function __construct($label = null, $id = null, $type = 'text')
    {
        $this->label = $label;
        $this->id = $id;
        $this->type = $type;
    }

    /**
     * Get the view/contents that represent the component.
     */
    public function render(): View|string
    {
        return view('input::components.simple-input');
    }
}

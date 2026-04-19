<?php

namespace Modules\Input\app\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class TextAreaInput extends Component
{
    public ?string $label;
    public ?string $id;
    public string $rows;

    public function __construct($label = null, $id = null, $rows = 2)
    {
        $this->label = $label;
        $this->id = $id;
        $this->rows = $rows;
    }

    public function render(): View|string
    {
        return view('input::components.text-area-input');
    }
}

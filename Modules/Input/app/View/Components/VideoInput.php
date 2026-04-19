<?php

namespace Modules\Input\app\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class VideoInput extends Component
{
    public ?string $label;
    public ?string $id;
    public ?string $mode;

    public function __construct(
        string $label = null,
        string $id = null,
        string $mode = 'upload'
    ) {
        $this->label = $label;
        $this->id = $id;
        $this->mode = $mode;
    }
    /**
     * Get the view/contents that represent the component.
     */
    public function render(): View|string
    {
        return view('input::components.video-input');
    }
}

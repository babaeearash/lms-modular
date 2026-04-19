<?php

namespace Modules\Input\app\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class SwitchInput extends Component
{
    public ?string $label;
    public string $id;

    public function __construct(?string $label = null, ?string $id = null)
    {
        $this->label = $label;
        // اگر آیدی پاس داده نشد، یک آیدی تصادفی می‌سازیم تا لیبل‌ها تداخل نکنند
        $this->id = $id ?? 'switch-' . Str::random(6);
    }

    /**
     * Get the view/contents that represent the component.
     */
    public function render(): View|string
    {
        return view('input::components.switch-input');
    }
}

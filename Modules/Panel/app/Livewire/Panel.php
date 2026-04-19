<?php

namespace Modules\Panel\app\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

class Panel extends Component
{


    #[Layout('panel::layouts.master'),Title('داشبورد')]
    public function render()
    {
        return view('panel::livewire.panel');
    }
}

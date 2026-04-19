<?php

namespace Modules\Auth\app\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;


class ForegtPassword extends Component
{
    #[Layout('auth::layouts.master')]
    public function render()
    {
        return view('auth::livewire.foregt-password');
    }
}

<?php

namespace Modules\Auth\app\Livewire;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Login extends Component
{
    #[Validate('required|email')]
    public $email;
    #[Validate('required')]
    public $password;
    public $remember;

    public function loginUser()
    {
        $this->validate();
        if (auth()->attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $user = User::query()->where('email', $this->email)->first();
            auth()->login($user);
            return redirect()->intended(route('panel'));
        } else {
            session()->flash('error', 'اطلاعات وارد شده نادرست است.');
        }
    }

    #[Layout('auth::layouts.master')]
    public function render()
    {
        return view('auth::livewire.login');
    }
}

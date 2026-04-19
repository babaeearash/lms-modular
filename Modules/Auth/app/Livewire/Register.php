<?php

namespace Modules\Auth\app\Livewire;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Register extends Component
{
    #[Validate('required|max:32')]
    public $name;
    #[Validate('required|email|unique:users,email')]
    public $email;
    #[Validate('required|min:3|max:32|confirmed')]
    public $password;
    public $password_confirmation;
    public $remember;

    public function registerUser()
    {
        $this->validate();
        $user = User::query()->create([
            'name' => $this->name,
            'email' => $this->email,
            'password'=> Hash::make($this->password),
        ]);
        Auth::login($user);
        event(new Registered($user));
    }
    #[Layout('auth::layouts.master')]
    public function render()
    {
        return view('auth::livewire.register');
    }
}

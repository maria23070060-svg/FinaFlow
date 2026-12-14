<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LoginFinanFlow extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;
    public bool $showPassword = false;

    protected array $rules = [
        'email' => ['required', 'email'],
        'password' => ['required', 'min:6'],
    ];

    protected array $messages = [
        'email.required' => 'Por favor ingresa tu correo electrónico.',
        'email.email' => 'Ingresa una dirección de correo válida.',
        'password.required' => 'Por favor, ingresa tu contraseña.',
        'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
    ];

    public function toggleShowPassword(): void
    {
        $this->showPassword = !$this->showPassword;
    }

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        $this->addError('email', 'Las credenciales no coinciden con nuestros registros.');
    }

    public function render()
    {
        return view('livewire.auth.login-finan-flow');
    }
}

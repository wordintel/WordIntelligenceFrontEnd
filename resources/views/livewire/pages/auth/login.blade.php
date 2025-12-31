<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('blog.index', absolute: false), navigate: true);
    }
};
?>

<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-6 d-none d-md-flex flex-column align-items-center justify-content-center">
            <img src="{{ asset('images/Wi.png') }}" alt="Word Intelligence" class="img-fluid mb-4" style="max-height: 150px;">
            <h2 class="fw-bold">Word Intelligence</h2>
            <p class="text-muted">Illuminating the path through the Word.</p>
        </div>

        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0 p-4 p-md-5" style="background-color: #ffffff;">
                <h3 class="mb-2 fw-bold">Welcome Back</h3>
                <p class="text-muted mb-4 small">Enter your details to access your account</p>

                @if (session('status'))
                    <div class="alert alert-success mb-4" style="background-color: var(--brand-green); border: none; color: #155724;">
                        {{ session('status') }}
                    </div>
                @endif

                <form wire:submit="login">
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email Address</label>
                        <input wire:model="form.email" id="email" type="email" class="form-control @error('form.email') is-invalid @enderror" placeholder="name@example.com" required autofocus>
                        @error('form.email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Password</label>
                        <input wire:model="form.password" id="password" type="password" class="form-control @error('form.password') is-invalid @enderror" placeholder="••••••••" required>
                        @error('form.password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input wire:model="form.remember" id="remember" type="checkbox" class="form-check-input">
                            <label class="form-check-label small" for="remember">Remember me</label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-decoration-none small fw-bold" style="color: var(--brand-dark);" wire:navigate>Forgot password?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                        Log In
                    </button>
                </form>

                <p class="text-center mt-4 mb-0 small">
                    Don’t have an account?
                    <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: var(--brand-dark);" wire:navigate>Create one</a>
                </p>
            </div>
        </div>
    </div>
</div>

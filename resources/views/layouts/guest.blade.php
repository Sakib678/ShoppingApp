@php
    $heading = match (request()->route()?->getName()) {
        'login' => 'Log in',
        'register' => 'Create an account',
        'password.request' => 'Forgot your password?',
        'password.reset' => 'Reset your password',
        'password.confirm' => 'Confirm your password',
        'verification.notice' => 'Verify your email',
        default => 'Welcome to Replay',
    };
@endphp
<x-background-layout :title="$heading">
    <div class="auth-panel">
        <p class="eyebrow">YOUR REPLAY ACCOUNT</p>
        <h1>{{ $heading }}</h1>
        <div class="auth-inner">{{ $slot }}</div>
    </div>
</x-background-layout>

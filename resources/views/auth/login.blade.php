@vite(['resources/scss/pages/login.scss'])

@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">
                <svg class="auth-logo-icon" fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><path d="M6 6H42L36 24L42 42H6L12 24L6 6Z" fill="currentColor"></path></svg>
            </div>
            <h2 class="auth-title">Welcome to TaskMaster</h2>
            <p class="auth-subtitle">Sign in to continue to your dashboard</p>
        </div>
        <form method="POST" class="auth-form">
            @csrf
            <div class="auth-input-group">
                <div class="auth-input-wrapper">
                    <label for="email" class="sr-only">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required class="auth-input auth-input-top" placeholder="Email address">
                </div>
                <div class="auth-input-wrapper">
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="auth-input auth-input-bottom" placeholder="Password">
                </div>
            </div>
            <div class="auth-forgot-password">
                <a href="#" class="auth-link">Forgot your password?</a>
            </div>
            <div class="auth-button-group">
                <button type="submit" class="auth-button auth-button-primary">Login</button>
                <button type="button" class="auth-button auth-button-secondary">Register</button>
            </div>
        </form>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Login - PO Tracking System')

@section('content')
<style>
    :root {
        --primary-green: #2d7a4f;
        --secondary-green: #52b788;
        --light-green: #95d5b2;
        --very-light-green: #d8f3dc;
        --dark-green: #1b4332;
    }

    body {
        background: linear-gradient(135deg, #d8f3dc 0%, #95d5b2 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(29, 78, 50, 0.15);
        overflow: hidden;
        max-width: 950px;
        width: 100%;
        display: flex;
        flex-direction: row;
    }

    .login-left {
        flex: 1;
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
        padding: 60px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .login-left::before {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        top: -100px;
        right: -100px;
    }

    .login-left::after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        bottom: -50px;
        left: -50px;
    }

    .login-left-content {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .logo-container {
        background: white;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        padding: 20px;
    }

    .logo-container img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

.login-left h2 {
    font-size: 30px;
    font-weight: 800;
    margin-bottom: 15px;
    color: #e9f5ef; /* putih kehijauan, lebih kontras */
    text-shadow: 
        0 2px 6px rgba(0, 0, 0, 0.35),
        0 0 12px rgba(149, 213, 178, 0.4);
    letter-spacing: 0.5px;
}


    .login-left p {
        font-size: 16px;
        opacity: 0.95;
        line-height: 1.6;
    }

    .login-right {
        flex: 1;
        padding: 60px 50px;
    }

    .login-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .login-header h3 {
        color: var(--dark-green);
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .login-header p {
        color: #6c757d;
        font-size: 15px;
    }

    .form-label {
        color: var(--dark-green);
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .input-group-text {
        background: var(--very-light-green);
        border: 2px solid var(--light-green);
        border-right: none;
        color: var(--primary-green);
    }

    .form-control {
        border: 2px solid var(--light-green);
        border-left: none;
        padding: 12px 15px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--secondary-green);
        box-shadow: 0 0 0 0.2rem rgba(82, 183, 136, 0.15);
    }

    .input-group-text:has(+ .form-control:focus) {
        border-color: var(--secondary-green);
    }

    .form-control.is-invalid {
        border-color: #dc3545;
    }

    .form-check-input:checked {
        background-color: var(--primary-green);
        border-color: var(--primary-green);
    }

    .form-check-label {
        color: #6c757d;
        font-size: 14px;
    }

    .btn-login {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--secondary-green) 100%);
        border: none;
        color: white;
        padding: 14px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(45, 122, 79, 0.3);
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(45, 122, 79, 0.4);
        background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .alert {
        border-radius: 10px;
        border: none;
        padding: 15px 20px;
    }

    .alert-danger {
        background: #fee;
        color: #c33;
    }

    .divider {
        text-align: center;
        margin: 30px 0;
        position: relative;
    }

    .divider::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        width: 100%;
        height: 1px;
        background: #e0e0e0;
    }

    .divider span {
        background: white;
        padding: 0 15px;
        position: relative;
        color: #999;
        font-size: 13px;
    }

    .info-box {
        background: var(--very-light-green);
        border-left: 4px solid var(--primary-green);
        padding: 15px 20px;
        border-radius: 8px;
        margin-top: 20px;
    }

    .info-box small {
        color: var(--dark-green);
        font-size: 13px;
        display: block;
    }

    .info-box code {
        background: white;
        color: var(--primary-green);
        padding: 3px 8px;
        border-radius: 4px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .login-card {
            flex-direction: column;
        }

        .login-left {
            padding: 40px 30px;
        }

        .login-right {
            padding: 40px 30px;
        }

        .login-header h3 {
            font-size: 26px;
        }
    }
</style>

<div class="login-container">
    <div class="login-card">
        <!-- Left Side - Branding -->
        <div class="login-left">
            <div class="login-left-content">
                <div class="logo-container">
                    <img src="{{ asset('kmi-logo.png') }}" alt="Company Logo">
                </div>
                <h2>PO Tracking System</h2>
                <p>Manage and monitor your purchase orders efficiently with our comprehensive tracking solution</p>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="login-right">
            <div class="login-header">
                <h3>Welcome Back</h3>
                <p>Please login to access your account</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-person-fill"></i>
                        </span>
                        <input type="text" 
                               class="form-control @error('username') is-invalid @enderror" 
                               id="username" 
                               name="username" 
                               value="{{ old('username') }}" 
                               required 
                               autofocus 
                               placeholder="Enter your username">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock-fill"></i>
                        </span>
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password" 
                               required 
                               placeholder="Enter your password">
                    </div>
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">
                        Keep me logged in
                    </label>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login to Dashboard
                </button>
            </form>

            <div class="info-box">
                <small>
                    <i class="bi bi-info-circle me-1"></i>
                    <strong>Default Password:</strong> <code>buyer123</code>
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
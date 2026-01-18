@extends('layouts.app')

@section('content')
<style>
    .register-container {
        min-height: 100vh;
        display: flex;
        background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.5)), 
                    url('https://images.unsplash.com/photo-1582407947304-fd86f028f716?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        position: relative;
        overflow: hidden;
    }

    .register-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(102, 126, 234, 0.1);
    }

    @keyframes moveBackground {
        0% { transform: translate(0, 0); }
        100% { transform: translate(50px, 50px); }
    }

    .register-wrapper {
        display: flex;
        width: 100%;
        max-width: 1200px;
        margin: auto;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        position: relative;
        z-index: 1;
    }

    .register-left {
        flex: 1;
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)), 
                    url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
        background-size: cover;
        background-position: center;
        padding: 60px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        position: relative;
    }

    .register-left::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(102, 126, 234, 0.15);
    }

    .register-right {
        flex: 1;
        padding: 60px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        overflow-y: auto;
        max-height: 100vh;
    }

    .brand-logo {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
    }

    .brand-icon {
        font-size: 40px;
    }

    .brand-text h1 {
        font-size: 28px;
        font-weight: 800;
        margin: 0;
        color: #2d3748;
    }

    .brand-text p {
        font-size: 14px;
        color: #718096;
        margin: 0;
    }

    .register-title {
        font-size: 32px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 10px;
    }

    .register-subtitle {
        font-size: 16px;
        color: #718096;
        margin-bottom: 40px;
    }

    .form-group {
        margin-bottom: 20px;
        position: relative;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 8px;
    }

    .form-input {
        width: 100%;
        padding: 14px 20px;
        padding-left: 50px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #f7fafc;
    }

    .form-input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .input-icon {
        position: absolute;
        left: 18px;
        top: 43px;
        font-size: 20px;
        color: #a0aec0;
    }

    .btn-register {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        margin-top: 10px;
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    }

    .divider {
        display: flex;
        align-items: center;
        margin: 25px 0;
        color: #a0aec0;
        font-size: 14px;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e2e8f0;
    }

    .divider span {
        padding: 0 15px;
    }

    .social-login {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
    }

    .btn-social {
        flex: 1;
        padding: 12px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        background: white;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 14px;
        font-weight: 600;
        color: #2d3748;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-social:hover {
        border-color: #667eea;
        background: #f7fafc;
        transform: translateY(-2px);
    }

    .login-link {
        text-align: center;
        margin-top: 25px;
        color: #718096;
        font-size: 14px;
    }

    .login-link a {
        color: #667eea;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .login-link a:hover {
        color: #764ba2;
        text-decoration: underline;
    }

    .alert {
        padding: 16px;
        border-radius: 12px;
        margin-bottom: 25px;
        font-size: 14px;
        font-weight: 500;
    }

    .alert-error {
        background: #fee;
        color: #c53030;
        border: 1px solid #fc8181;
    }

    .alert-success {
        background: #f0fdf4;
        color: #166534;
        border: 1px solid #86efac;
    }

    .left-content {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .left-title {
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .left-text {
        font-size: 18px;
        opacity: 0.95;
        line-height: 1.6;
        margin-bottom: 30px;
    }

    .feature-list {
        text-align: left;
        margin-top: 40px;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        font-size: 16px;
    }

    .feature-icon {
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .password-strength {
        height: 4px;
        background: #e2e8f0;
        border-radius: 2px;
        margin-top: 8px;
        overflow: hidden;
    }

    .password-strength-bar {
        height: 100%;
        width: 0%;
        transition: all 0.3s ease;
        border-radius: 2px;
    }

    .terms-checkbox {
        display: flex;
        align-items: start;
        gap: 10px;
        margin: 20px 0;
        font-size: 14px;
        color: #4a5568;
    }

    .terms-checkbox input {
        margin-top: 3px;
        cursor: pointer;
    }

    .terms-checkbox a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
    }

    .terms-checkbox a:hover {
        text-decoration: underline;
    }

    @media (max-width: 968px) {
        .register-wrapper {
            flex-direction: column;
        }
        
        .register-left {
            order: -1;
            padding: 40px;
            min-height: 300px;
        }

        .register-right {
            padding: 40px;
            max-height: none;
        }

        .left-title {
            font-size: 28px;
        }

        .feature-list {
            display: none;
        }
    }

    /* Form row for two columns */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="register-container">
    <div class="container">
        <div class="register-wrapper">
            {{-- Left Side - Illustration --}}
            <div class="register-left">
                <div class="left-content">
                    <h3 class="left-title">Start Your Property Journey</h3>
                    <p class="left-text">
                        Create your free account and unlock access to thousands of verified properties
                    </p>

                    <div class="feature-list">
                        <div class="feature-item">
                            <div class="feature-icon">🏡</div>
                            <div>Browse Verified Properties</div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">💼</div>
                            <div>List Your Properties</div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">📅</div>
                            <div>Schedule Property Visits</div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">💬</div>
                            <div>Connect with Owners & Agents</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Side - Registration Form --}}
            <div class="register-right">
                <div class="brand-logo">
                    <div class="brand-icon">🏡</div>
                    <div class="brand-text">
                        <h1>Makazi</h1>
                        <p>Find Your Dream Home</p>
                    </div>
                </div>

                <h2 class="register-title">Create Account</h2>
                <p class="register-subtitle">Join us and start your property search today</p>

                {{-- ERROR MESSAGES --}}
                @if($errors->any())
                    <div class="alert alert-error">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- SUCCESS MESSAGE --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    {{-- NAME --}}
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <div style="position: relative;">
                            <span class="input-icon">👤</span>
                            <input 
                                type="text" 
                                name="name" 
                                id="name"
                                value="{{ old('name') }}"
                                placeholder="John Doe"
                                class="form-input" 
                                required>
                        </div>
                    </div>

                    {{-- EMAIL --}}
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <div style="position: relative;">
                            <span class="input-icon">📧</span>
                            <input 
                                type="email" 
                                name="email" 
                                id="email"
                                value="{{ old('email') }}"
                                placeholder="hello@example.com"
                                class="form-input" 
                                required>
                        </div>
                    </div>

                    {{-- PHONE NUMBER --}}
                    <div class="form-group">
                        <label for="phone_number" class="form-label">Phone Number</label>
                        <div style="position: relative;">
                            <span class="input-icon">📱</span>
                            <input 
                                type="text" 
                                name="phone_number" 
                                id="phone_number"
                                value="{{ old('phone_number') }}"
                                placeholder="+255 XXX XXX XXX"
                                class="form-input" 
                                required>
                        </div>
                    </div>

                    {{-- PASSWORD & CONFIRM PASSWORD (Two Columns) --}}
                    <div class="form-row">
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <div style="position: relative;">
                                <span class="input-icon">🔒</span>
                                <input 
                                    type="password" 
                                    name="password" 
                                    id="password"
                                    placeholder="Create password"
                                    class="form-input" 
                                    required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <div style="position: relative;">
                                <span class="input-icon">🔒</span>
                                <input 
                                    type="password" 
                                    name="password_confirmation" 
                                    id="password_confirmation"
                                    placeholder="Confirm password"
                                    class="form-input" 
                                    required>
                            </div>
                        </div>
                    </div>

                    {{-- TERMS & CONDITIONS --}}
                    <div class="terms-checkbox">
                        <input type="checkbox" id="terms" required>
                        <label for="terms">
                            I agree to the <a href="#" target="_blank">Terms of Service</a> and 
                            <a href="#" target="_blank">Privacy Policy</a>
                        </label>
                    </div>

                    {{-- REGISTER BUTTON --}}
                    <button type="submit" class="btn-register">
                        Create Account
                    </button>
                </form>

                {{-- DIVIDER --}}
                <div class="divider">
                    <span>or sign up with</span>
                </div>

                {{-- SOCIAL LOGIN --}}
                <div class="social-login">
                    <button class="btn-social">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        Google
                    </button>
                    <button class="btn-social">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#1877F2">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                        Facebook
                    </button>
                </div>

                {{-- LOGIN LINK --}}
                <div class="login-link">
                    Already have an account? <a href="{{ route('show.login') }}">Sign in</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@extends('layouts.app')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .register-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)), 
                    url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        padding: 20px;
    }

    .register-wrapper {
        display: flex;
        width: 100%;
        max-width: 1100px;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 30px 80px rgba(0,0,0,0.4);
    }

    .register-left {
        flex: 0 0 45%;
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), 
                    url('https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
        background-size: cover;
        background-position: center;
        padding: 60px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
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
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.3) 0%, rgba(14, 165, 233, 0.3) 100%);
    }

    .left-content {
        position: relative;
        z-index: 1;
    }

    .register-right {
        flex: 1;
        padding: 50px 40px;
        overflow-y: auto;
        max-height: 95vh;
    }

    .left-content h3 {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 20px;
        line-height: 1.3;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    .left-content p {
        font-size: 16px;
        opacity: 0.95;
        line-height: 1.6;
        margin-bottom: 40px;
        text-shadow: 0 1px 2px rgba(0,0,0,0.3);
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        font-size: 15px;
    }

    .feature-icon {
        width: 45px;
        height: 45px;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        border: 1px solid rgba(255,255,255,0.2);
    }

    .brand-section {
        text-align: center;
        margin-bottom: 40px;
    }

    .brand-section h1 {
        font-size: 28px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .brand-section p {
        font-size: 14px;
        color: #64748b;
    }

    .form-header {
        text-align: center;
        margin-bottom: 35px;
    }

    .form-header h2 {
        font-size: 26px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .form-header p {
        font-size: 15px;
        color: #64748b;
    }

    .alert {
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 25px;
        font-size: 14px;
    }

    .alert-error {
        background: #fee;
        color: #c53030;
        border-left: 4px solid #fc8181;
    }

    .alert-error ul {
        margin: 0;
        padding-left: 20px;
    }

    .alert-success {
        background: #f0fdf4;
        color: #166534;
        border-left: 4px solid #86efac;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .input-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 18px;
        color: #94a3b8;
    }

    .form-input {
        width: 100%;
        padding: 13px 16px 13px 48px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: #f8fafc;
    }

    .form-input:focus {
        outline: none;
        border-color: #2563eb;
        background: white;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .terms-checkbox {
        display: flex;
        align-items: start;
        gap: 10px;
        margin: 20px 0 25px;
        font-size: 13px;
        color: #475569;
    }

    .terms-checkbox input[type="checkbox"] {
        margin-top: 2px;
        width: 16px;
        height: 16px;
        cursor: pointer;
        flex-shrink: 0;
    }

    .terms-checkbox a {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
    }

    .terms-checkbox a:hover {
        text-decoration: underline;
    }

    .btn-register {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    }

    .divider {
        display: flex;
        align-items: center;
        margin: 30px 0 25px;
        color: #94a3b8;
        font-size: 13px;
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

    .btn-google {
        width: 100%;
        padding: 13px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        background: white;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-decoration: none;
    }

    .btn-google:hover {
        border-color: #2563eb;
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .login-link {
        text-align: center;
        margin-top: 25px;
        color: #64748b;
        font-size: 14px;
    }

    .login-link a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
    }

    .login-link a:hover {
        text-decoration: underline;
    }

    @media (max-width: 968px) {
        .register-wrapper {
            flex-direction: column;
        }
        
        .register-left {
            padding: 40px 30px;
        }

        .register-right {
            padding: 40px 30px;
        }

        .left-content h3 {
            font-size: 26px;
        }

        .feature-item {
            font-size: 14px;
        }
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .register-container {
            padding: 10px;
        }

        .register-left,
        .register-right {
            padding: 30px 25px;
        }
    }
</style>

<div class="register-container">
    <div class="register-wrapper">
        {{-- Left Side - Real Estate Image --}}
        <div class="register-left">
            <div class="left-content">
                <h3>Start Your Property Journey</h3>
                <p>Create your free account and unlock access to thousands of verified properties</p>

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

        {{-- Right Side - Form --}}
        <div class="register-right">
            <div class="brand-section">
                <h1>🏡 Makazi</h1>
                <p>Find Your Dream Home</p>
            </div>

            <div class="form-header">
                <h2>Create Account</h2>
                <p>Join us and start your property search today</p>
            </div>

            {{-- ERROR MESSAGES --}}
            @if($errors->any())
                <div class="alert alert-error">
                    <ul>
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

                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <div class="input-wrapper">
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

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-wrapper">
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

                <div class="form-group">
                    <label for="phone_number" class="form-label">Phone Number</label>
                    <div class="input-wrapper">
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

                <div class="form-row">
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-wrapper">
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
                        <div class="input-wrapper">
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

                <div class="terms-checkbox">
                    <input type="checkbox" id="terms" required>
                    <label for="terms">
                        I agree to the <a href="#" target="_blank">Terms of Service</a> and 
                        <a href="#" target="_blank">Privacy Policy</a>
                    </label>
                </div>

                <button type="submit" class="btn-register">
                    Create Account
                </button>
            </form>

            <div class="divider">
                <span>or sign up with</span>
            </div>

            <a href="{{ url('auth/google') }}" class="btn-google">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Continue with Google
            </a>

            <div class="login-link">
                Already have an account? <a href="{{ route('show.login') }}">Sign in</a>
            </div>
        </div>
    </div>
</div>

@endsection
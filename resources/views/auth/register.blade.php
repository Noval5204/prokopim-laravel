@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <style>
        /* PAGE */
        .auth-page {
            position: relative;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
        }

        /* BACKGROUND */
        .auth-bg {
            position: absolute;
            inset: 0;
            z-index: -2;
        }

        .auth-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* OVERLAY */
        .auth-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.25);
            /* lebih terang supaya background terlihat */
            z-index: -1;
        }

        /* CARD */
        .auth-card {
            width: 380px;
            padding: 35px 30px;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(15px);
            border-radius: 22px;
            box-shadow: 0 25px 45px rgba(0, 0, 0, .35);
            text-align: center;
            color: #fff;
            animation: fadeIn .6s ease-out;
            position: relative;
            z-index: 1;
        }

        .auth-logo img {
            width: 90px;
            margin-bottom: 12px;
        }

        .auth-card h2 {
            margin-bottom: 20px;
            font-weight: 600;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 13px 16px;
            margin-bottom: 15px;
            border-radius: 14px;
            border: none;
            outline: none;
        }

        .auth-card button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }

        .auth-link {
            margin-top: 18px;
            font-size: 14px;
        }

        .auth-link a {
            color: #00f2fe;
            text-decoration: none;
        }

        .auth-error {
            background: rgba(239, 68, 68, .25);
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="auth-page">
        {{-- BACKGROUND --}}
        <div class="auth-bg">
            <img src="{{ asset('bupati/kantor.jpg') }}" alt="Background Kantor">
        </div>

        {{-- OVERLAY --}}
        <div class="auth-overlay"></div>

        {{-- REGISTER CARD --}}
        <div class="auth-card">
            <div class="auth-logo">
                <img src="{{ asset('img/logo-prokopim.png') }}" alt="Logo Prokopim">
            </div>

            <h2>Register</h2>

            {{-- ERROR --}}
            @if(session('error'))
                <div class="auth-error">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="auth-error">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <div class="form-group">
                    <input type="text" name="name" placeholder="Nama Lengkap" required>
                </div>

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <select name="role" required>
                        <option value="">Pilih Role</option>
                        @if($adminCount < 1)
                            <option value="admin">Admin</option>
                        @endif
                        @if($operatorCount < 3)
                            <option value="operator">Operator</option>
                        @endif
                    </select>
                </div>

                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <div class="form-group">
                    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
                </div>

                <button type="submit">Register</button>
            </form>

            <p class="auth-link">
                Sudah punya akun? <a href="{{ route('login') }}">Login</a>
            </p>
        </div>
    </div>
@endsection
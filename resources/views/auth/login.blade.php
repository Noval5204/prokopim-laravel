@extends('layouts.app')

@section('title', 'Login')

@section('content')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* PAGE */
        .auth-page {
            position: relative;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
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
            background: rgba(0, 0, 0, .55);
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
        }

        /* LOGO */
        .auth-logo img {
            width: 90px;
            margin-bottom: 12px;
        }

        /* TITLE */
        .auth-card h2 {
            margin-bottom: 20px;
            font-weight: 600;
        }

        /* FORM */
        .form-group input {
            width: 100%;
            padding: 13px 16px;
            margin-bottom: 15px;
            border-radius: 14px;
            border: none;
            outline: none;
        }

        /* BUTTON */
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

        /* INFO */
        .auth-info {
            margin-top: 18px;
            font-size: 14px;
            opacity: .9;
        }

        /* ERROR */
        .auth-error {
            background: rgba(239, 68, 68, .25);
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        /* ANIM */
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
            <img src="{{ asset('bupati/istana.png') }}" alt="Background Kantor">
        </div>

        {{-- OVERLAY --}}
        <div class="auth-overlay"></div>

        {{-- LOGIN CARD --}}
        <div class="auth-card">

            {{-- LOGO --}}
            <div class="auth-logo">
                <img src="{{ asset('img/logo-prokopim.png') }}" alt="Logo Prokopim">
            </div>

            <h2>Login</h2>

            {{-- ERROR --}}
            @if (session('error'))
                <div class="auth-error">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required autofocus>
                </div>

                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <button type="submit">Login</button>
            </form>

            {{-- INFO --}}
            {{-- LINK REGISTER --}}
            <p class="auth-info">
                Belum punya akun?
                <a href="{{ route('register') }}" style="color:#00f2fe; text-decoration:underline;">Daftar di sini</a>
            </p>
        </div>
    </div>

@endsection
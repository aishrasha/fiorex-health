

@extends('layout.master')

@section('content')
    <style>
        body {
            background: #f2f2f2;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            text-align: center;
        }

        .logo-text {
            font-size: 32px;
            font-weight: 600;
            letter-spacing: 2px;
            color: #0aa3b8;
            margin-bottom: 25px;
        }

        .auth-box {
            width: 100%;
            max-width: 400px;
        }

        .auth-box h4 {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .auth-box p {
            font-size: 14px;
            color: #666;
            margin-bottom: 25px;
        }

        .form-control {
            height: 48px;
            border-radius: 8px;
            border: 1px solid #ddd;
            padding-left: 15px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #0aa3b8;
        }

        .btn-login {
            background: linear-gradient(to right, #08aaba, #0bd3e7);
            color: white;
            height: 48px;
            border-radius: 8px;
            border: none;
            width: 100%;
            font-weight: 500;
            margin-top: 15px;
            transition: 0.3s ease;
        }

        .btn-login:hover {
            background: #0893a5;
        }

        .help-text {
            margin-top: 20px;
            font-size: 14px;
        }

        .help-text a {
            color: #0aa3b8;
            text-decoration: none;
        }
    </style>

    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999">

        {{-- SUCCESS --}}
        @if (session('success'))
            <div class="toast align-items-center text-bg-success border-0 show">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
            </div>
        @endif

        {{-- ERROR --}}
        @if ($errors->any())
            <div class="toast align-items-center text-bg-danger border-0 show">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ $errors->first() }}
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
            </div>
        @endif

    </div>

    <div class="auth-wrapper">

        <!-- Logo -->
        <div class="logo-text">
            MediGO<span style="font-size:18px; vertical-align:super;">+</span>
        </div>

        <div class="auth-box">

            <!-- COMMON TITLE -->
            <h4 id="formTitle">Log in to your MediGO account</h4>
            <p id="formSubtitle">Welcome back!</p>

            <!-- LOGIN FORM -->
            <form id="loginForm" action="{{ route('login.submit') }}" method="POST">
                @csrf

                <div class="mb-3 text-start">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3 text-start">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn-login">Log in</button>
            </form>

            <!-- REGISTER FORM -->
            {{-- <form id="registerForm" action="{{ route('register.submit') }}" method="POST" style="display:none;">
                @csrf

                <div class="mb-3 text-start">
                    <label>first Name</label>
                    <input type="text" name="first_name" class="form-control" required>
                </div>
                <div class="mb-3 text-start">
                    <label>last Name</label>
                    <input type="text" name="last_name" class="form-control" required>
                </div>

                <div class="mb-3 text-start">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3 text-start">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3 text-start">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn-login">Register</button>
            </form> --}}

            <!-- TOGGLE BUTTON -->
            {{-- <div class="help-text mt-3">
                <span id="toggleText">
                    Don’t have an account?
                    <a href="javascript:void(0)" onclick="showRegister()">Register</a>
                </span>
            </div> --}}

        </div>

    </div>

    <script>
        function showRegister() {
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('registerForm').style.display = 'block';

            document.getElementById('formTitle').innerText = 'Create your MediGO account';
            document.getElementById('formSubtitle').innerText = 'Register below';

            document.getElementById('toggleText').innerHTML =
                'Already have an account? <a href="javascript:void(0)" onclick="showLogin()">Login</a>';
        }

        function showLogin() {
            document.getElementById('loginForm').style.display = 'block';
            document.getElementById('registerForm').style.display = 'none';

            document.getElementById('formTitle').innerText = 'Log in to your MediGO account';
            document.getElementById('formSubtitle').innerText = 'Welcome back!';

            document.getElementById('toggleText').innerHTML =
                'Don’t have an account? <a href="javascript:void(0)" onclick="showRegister()">Register</a>';
        }

        // Optional: auto open register with ?register
        if (window.location.search.includes('register')) {
            showRegister();
        }
    </script>


    </div>

@endsection

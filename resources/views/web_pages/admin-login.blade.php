<!DOCTYPE html>
<html>

<head>
    <title>Admin Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">



    <style>
        body {
            background: #f4f6f9;
            margin: 0;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
        }

        .left-panel {
            width: 50%;
            background: linear-gradient(135deg, #06a1af, #06b6d4);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
        }

        .left-panel h2 {
            font-weight: 700;
            font-size: 32px;
        }

        .right-panel {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 100%;
            max-width: 380px;
        }

        .form-control {
            height: 45px;
            border-radius: 10px;
        }

        .btn-login {
            background: #06a1af;
            color: white;
            border-radius: 10px;
            height: 45px;
            width: 100%;
        }
    </style>
</head>

<body>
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
    <div class="login-wrapper">

        <!-- LEFT -->
        <div class="left-panel">

            <div class="mb-4">
                <img src="{{ asset('web/assets/images/logo/medigo.png') }}" alt="Logo" class="img-fluid"
                    style="max-width: 180px;">
            </div>
            <h2>Admin Panel</h2>
            <p>Manage users, roles, billing and system operations securely.</p>
        </div>

        <!-- RIGHT -->
        <div class="right-panel">
            <div class="position-absolute top-0 end-0 p-3">
                <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left me-1"></i> Back to website
                </a>
            </div>

            <div class="login-box">



                <h4 class="mb-2">Admin Login</h4>
                <p class="text-muted mb-4">Enter your credentials</p>

                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control"placeholder="Enter Password" required>
                    </div>

                    <button class="btn btn-login">Login</button>

                </form>

            </div>

        </div>

    </div>

</body>

</html>

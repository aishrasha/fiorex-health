@extends('layout.app')

@section('content')
<div class="reset-box">
    <h3>Reset Password</h3>

    <form action="{{ route('password.update') }}" method="POST">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <input type="email" class="form-control" name="email" placeholder="Email" required>
        </div>

        <div class="mb-3">
            <input type="password" class="form-control" name="password" placeholder="New Password" required>
        </div>

        <div class="mb-3">
            <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password" required>
        </div>

        <button class="btn btn-primary">Reset Password</button>
    </form>
</div>
@endsection

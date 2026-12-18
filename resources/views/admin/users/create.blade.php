@extends('layout.dashboard_master')

@section('content')
    <style>
        .card-form {
            border-radius: 14px;
            border: 1px solid #e5e7eb;
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
            color: #374151;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 10px;
            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: none;
            border-color: #6366f1;
        }

        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #6b7280;
            margin-bottom: 10px;
        }

        .btn-save {
            border-radius: 10px;
            padding: 10px 20px;
        }
    </style>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            <i class="fa-solid fa-circle-exclamation me-1"></i>

            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert">
            </button>

        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-exclamation me-1"></i>
            <strong>{{ __('Please fix the following errors:') }}</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    <div class="sub-content px-3 py-4">

        <div class="card card-form p-4 shadow-sm">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-semibold mb-0">Create User</h5>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left me-1"></i> Back
                </a>
            </div>

            <form method="POST" action="{{ route('users.store') }}">
                @csrf

                <!-- BASIC INFO -->
                <div class="section-title">Basic Information</div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            First Name
                        </label>

                        <input type="text" name="first_name"
                            class="form-control @error('first_name') is-invalid @enderror" placeholder="Enter first name"
                            value="{{ old('first_name') }}">

                        @error('first_name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Last Name
                        </label>

                        <input type="text" name="last_name" class="form-control" placeholder="Enter last name"
                            value="{{ old('last_name') }}">

                    </div>


                    <div class="col-md-6 mb-3">
                        <label class="form-label  @error('email') is-invalid @enderror">Email Address</label>
                        <input name="email" class="form-control" placeholder="Enter email" value="{{ old('email') }}">

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label @error('password') is-invalid @enderror">Password</label>
                        <input name="password" type="password" class="form-control" placeholder="Enter password"
                            minlength="8" maxlength="15">

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- ROLE SECTION -->
                <div class="section-title mt-3">Role & Access</div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror">
                            @foreach ($roles as $role)
                                @if ($role->name != 'Admin')
                                    {{-- prevent admin creation --}}
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                @endif
                            @endforeach
                        </select>

                        @error('role')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- <div class="col-md-4 mb-3">
                        <label class="form-label">Facility Access</label>
                        <input name="facility" class="form-control" placeholder="Enter facility">
                    </div> --}}

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Facility Access</label>

                        <select name="facility_id" class="form-control select2">
                            <option value="">Select Facility</option>

                            @foreach ($facilities as $facility)
                                <option value="{{ $facility->id }}">
                                    {{ $facility->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="Active">Active</option>
                            <option value="Disabled">Disabled</option>
                        </select>

                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- ACTION -->
                <div class="mt-3 text-end">
                    <button class="btn btn-primary btn-save">
                        <i class="fa fa-save me-1"></i> Save User
                    </button>
                </div>

            </form>

        </div>

    </div>
@endsection

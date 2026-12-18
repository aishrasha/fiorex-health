@extends('layout.dashboard_master')
@section('page_title', __('Edit Role'))

@section('content')

   @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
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


    <div class="sub-content px-2 mt-4 py-4 px-md-4">
        <div class="container-fluid px-0">

            <div class="card p-4 shadow-sm">
                <h5 class="fw-semibold mb-3">   {{ __('Edit') }}: {{ $role->name }}</h5>

                <form action="{{ route('roles.update', $role->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">  {{ __('Role Name') }}:  *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <h6 class="mb-3">{{ __('Permissions') }}: </h6>

                        @php
                            $groupedPermissions = $permissions->groupBy('type');
                        @endphp

                        <div class="row">
                            @foreach ($groupedPermissions as $type => $perms)
                                <div class="col-md-4 col-lg-3 mb-4">
                                    <div class="p-3 h-100">
                                        <strong class="d-block mb-2 text-capitalize">
                                            {{ str_replace('-', ' ', $type) }}
                                        </strong>

                                        @foreach ($perms as $permission)
                                            <div class="form-check mb-1">
                                                <input class="form-check-input"
                                                    type="checkbox"
                                                    name="permissions[]"
                                                    value="{{ $permission->name }}"
                                                    id="perm_{{ $permission->id }}"
                                                    {{ $role->permissions->contains('id', $permission->id) ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="perm_{{ $permission->id }}">
                                                    {{ str_replace('-', ' ', $permission->name) }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>


                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i> {{ __('Update Role') }} 
                    </button>
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary ms-2">{{ __('Cancel') }}</a>
                </form>
            </div>

        </div>
    </div>

@endsection

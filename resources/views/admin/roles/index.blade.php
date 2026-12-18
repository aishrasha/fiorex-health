@extends('layout.dashboard_master')
@section('page_title', __('Roles'))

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

                <div class="d-flex justify-content-between mb-3">
                    <h5 class="fw-semibold">{{ __('Roles') }}</h5>
                    @can('add-roles')
                    <a href="{{ route('roles.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus me-1"></i> {{ __('Add Role') }}
                    </a>
                    @endcan
                </div>

                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('ID') }}</th>
                            <th>{{ __('Name') }}</th>
                            <th>{{ __('Permissions') }}</th>
                            @can('manage-role-actions')
                            <th class="text-center">{{ __('Action') }}</th>
                            @endcan
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($roles as $role)
                            <tr>
                                <td>{{ $role->id }}</td>
                                <td>{{ $role->name }}</td>
                                <td>{{ $role->permissions->pluck('name')->implode(', ') }}</td>
                                @can('manage-role-actions')
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">

                                        <!-- EDIT -->
                                        <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-sm btn-outline-warning">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <!-- DELETE -->
                                        <form method="POST" action="{{ route('roles.destroy', $role->id) }}" onsubmit="return confirm('Delete this role?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                                @endcan
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

@endsection

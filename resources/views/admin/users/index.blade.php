@extends('layout.dashboard_master')
@section('page_title', 'User List')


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
            <div class="card border-1 rounded-3 p-4 shadow-sm">

                <div class="d-flex justify-content-between mb-3">
                    <h5 class="mb-3 fw-semibold title">Users</h5>
                    @can('add-users')
                        <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="fa fa-plus me-1"></i>Add
                            User</a>
                    @endcan
                </div>

                <table id="userTable" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Email</th>
                            <th>Facility</th>
                            <th>Status</th>
                            @can('manage-user-actions')

                            <th>Action</th>
                            @endcan
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                            <tr>

                                <td>{{ $user->first_name }} {{ $user->last_name }}</td>

                                <!-- ✅ ROLE BADGE -->
                                <td>
                                    <span class="badge bg-primary">
                                        {{-- {{ $user->getRoleNames()->first() ?? 'N/A' }} --}}
                                        {{ $user->role ?? 'N/A' }}
                                    </span>
                                </td>

                                <td>{{ $user->email }}</td>

                                <td>{{ $user->facilityData->name ?? '-' }}</td>

                                <td>
                                    @if ($user->status == 'Active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Disabled</span>
                                    @endif
                                </td>
                                @can('manage-user-actions')

                                <td>
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                                @endcan

                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    {{-- <script>
     $(document).ready(function() {
            $('#userTable').DataTable({
                order: [], // 🔥 Important – disable default sorting
                lengthChange: false, // hide "Show entries"
                dom: '<"d-flex justify-content-start"f>rtip' // float search box to right


            });
        });
</script> --}}

    <script>
        $(document).ready(function() {

            $('#userTable').DataTable({

                order: [],

                responsive: true,

                autoWidth: false,

                pageLength: 10,

                language: {

                    search: "",

                    searchPlaceholder: "Search users...",

                    paginate: {
                        previous: "‹",
                        next: "›"
                    }
                },

                dom: '<"top d-flex justify-content-between align-items-center mb-3"lf>rt<"bottom d-flex justify-content-between align-items-center mt-3"ip><"clear">'
            });

        });
    </script>
@endsection

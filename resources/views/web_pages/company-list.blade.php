@extends('layout.dashboard_master')
@section('page_title', 'Companies')

@section('content')
    <style>
        .company-modal .modal-content {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(13, 110, 253, .15);
        }

        .company-modal .modal-header {
            background: linear-gradient(135deg, #0d6efd, #3d8bfd);
            border: none;
            padding: 18px 24px;
        }

        .company-modal .modal-title {
            color: #fff;
            font-size: 20px;
            font-weight: 700;
        }

        .company-modal .btn-close {
            filter: brightness(0) invert(1);
            opacity: 1;
        }

        .company-profile {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #eaf2ff;
            box-shadow: 0 6px 20px rgba(13, 110, 253, .15);
        }

        .detail-card {
            background: #fff;
            border: 1px solid #edf2ff;
            border-radius: 18px;
            padding: 16px;
            height: 100%;
            transition: .2s;
        }

        .detail-card:hover {
            transform: translateY(-2px);
            border-color: #0d6efd40;
            box-shadow: 0 4px 15px rgba(13, 110, 253, .08);
        }

        .detail-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #6c757d;
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: 15px;
            font-weight: 600;
            color: #111827;
            word-break: break-word;
        }

        .company-name {
            font-size: 26px;
            font-weight: 700;
            color: #0f172a;
        }
    </style>


    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-exclamation me-1"></i>
            <strong>Please fix the following errors:</strong>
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

            <div class="table_card p-4 rounded shadow-sm">

                <div class="d-flex justify-content-between mb-3">
                    <h5 class="mb-3 fw-semibold title">Companies</h5>
                    @can('create-company')
                        <a href="{{ route('company-create') }}" class="btn btn-primary">
                            <i class="fa fa-plus me-1"></i> Add Company
                        </a>
                    @endcan
                </div>

                <table id="companiesTable" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Logo</th>
                            <th>Company</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Tax ID</th>
                            @can('manage-company-actions')
                                <th class="text-center">Action</th>
                            @endcan
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($companies as $company)
                            <tr>
                                {{-- <td>
                                    <img src="{{ $company->photo ? asset('storage/' . $company->photo) : asset('web/default.jpg') }}"
                                        width="45" height="45" class="rounded">
                                </td> --}}
                                <td>
                                    <img src="{{ $company->photo ? asset('storage/' . $company->photo) : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png' }}"
                                        width="45" height="45" class="rounded"
                                        onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">
                                </td>

                                <td>{{ $company->first_name }} {{ $company->last_name }}</td>
                                <td>{{ $company->email }}</td>
                                {{-- <td>{{ $company->mobile_phone ?? 'N/A' }}</td> --}}
                                <td>
                                    {{ $company->country_code ?? '' }}
                                    {{ $company->mobile_phone ?? 'N/A' }}
                                </td>
                                <td>{{ $company->business_tax_id ?? 'N/A' }}</td>

                                @can('manage-company-actions')
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">

                                            <!-- VIEW -->
                                            <button class="btn btn-sm btn-outline-primary"
                                                onclick="viewCompany({{ $company->id }})">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>


                                            <!-- EDIT -->
                                            <a href="{{ route('companies.edit', $company->id) }}"
                                                class="btn btn-sm btn-outline-warning">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            <!-- DELETE -->
                                            <form method="POST" action="{{ route('companies.destroy', $company->id) }}"
                                                onsubmit="return confirm('Delete this company?')">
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


    {{-- <div class="modal fade" id="viewCompanyModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-semibold">
                        <i class="fa-solid fa-building me-2"></i> Company Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-12 text-center mb-3">
                            <img id="c_photo" src="" width="90" height="90"
                                class="rounded-circle border shadow-sm float-start" style="object-fit:cover;"
                                onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">
                        </div>

                        <div class="col-md-6">
                            <b>Company Name:</b>
                            <div id="c_name"></div>
                        </div>

                        <div class="col-md-6">
                            <b>Email:</b>
                            <div id="c_email"></div>
                        </div>

                        <div class="col-md-6">
                            <b>Mobile Phone:</b>
                            <div id="c_mobile_phone"></div>
                        </div>

                        <div class="col-md-6">
                            <b>Business Tax ID:</b>
                            <div id="c_tax_id"></div>
                        </div>

                        <div class="col-12">
                            <b>Business Address:</b>
                            <div id="c_address"></div>
                        </div>

                        <div class="col-12">
                            <b>Created At:</b>
                            <div id="c_created"></div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div> --}}

    <div class="modal fade company-modal" id="viewCompanyModal" tabindex="-1">

        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content">

                <!-- HEADER -->
                <div class="modal-header">

                    <h5 class="modal-title">
                        <i class="fa-solid fa-building me-2"></i>
                        Company Details
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <!-- BODY -->
                <div class="modal-body p-4">

                    <div class="row g-4">

                        <!-- LEFT -->
                        <div class="col-md-4 text-center">

                            <img id="c_photo" src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                class="company-profile"
                                onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'">

                            {{-- <h3 class="company-name mt-3 mb-1" id="c_name">
                            </h3> --}}

                        </div>

                        <!-- RIGHT -->
                        <div class="col-md-8">

                            <div class="row g-3">

                                <div class="col-md-6">

                                    <div class="detail-card">

                                        <div class="detail-label">
                                            Company Name
                                        </div>

                                        <div class="detail-value" id="c_name">
                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="detail-card">

                                        <div class="detail-label">
                                            Email Address
                                        </div>

                                        <div class="detail-value" id="c_email">
                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="detail-card">

                                        <div class="detail-label">
                                            Mobile Number
                                        </div>

                                        <div class="detail-value" id="c_mobile_phone">
                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="detail-card">

                                        <div class="detail-label">
                                            Business Tax ID
                                        </div>

                                        <div class="detail-value" id="c_tax_id">
                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="detail-card">

                                        <div class="detail-label">
                                            Created Date
                                        </div>

                                        <div class="detail-value" id="c_created">
                                        </div>

                                    </div>

                                </div>

                                <div class="col-12">

                                    <div class="detail-card">

                                        <div class="detail-label">
                                            Business Address
                                        </div>

                                        <div class="detail-value" id="c_address">
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <script>
        function viewCompany(companyId) {

            // fetch(`/companies/${companyId}`)
            fetch(`{{ url('/companies') }}/${companyId}`)

                .then(res => {
                    if (!res.ok) throw new Error('Failed to load');
                    return res.json();
                })
                .then(data => {
                    document.getElementById('c_photo').src = data.photo;

                    document.getElementById('c_name').innerText =
                        data.first_name + ' ' + (data.last_name ?? '');

                    document.getElementById('c_email').innerText = data.email;
                    // document.getElementById('c_office_phone').innerText = data.office_phone ?? 'N/A';
                    // document.getElementById('c_mobile_phone').innerText = data.mobile_phone ?? 'N/A';
                    document.getElementById('c_mobile_phone').innerText =
                        `${data.country_code ?? ''} ${data.mobile_phone ?? 'N/A'}`;
                    document.getElementById('c_tax_id').innerText = data.business_tax_id ?? 'N/A';
                    document.getElementById('c_address').innerText = data.business_address ?? 'N/A';
                    document.getElementById('c_created').innerText = data.created_at;

                    new bootstrap.Modal(
                        document.getElementById('viewCompanyModal')
                    ).show();
                })
                .catch(err => {
                    console.error(err);
                    alert('Unable to load company details');
                });
        }
    </script>



    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#companiesTable').DataTable({
                order: [], // 🔥 Important – disable default sorting
                lengthChange: false, // hide "Show entries"
                dom: '<"d-flex justify-content-start"f>rtip' // float search box to right


            });
        });
    </script>

@endsection

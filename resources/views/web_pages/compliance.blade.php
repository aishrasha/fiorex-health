@extends('layout.dashboard_master')
@section('page_title', 'Compliance & Documents')

@section('content')

<div class="container py-4">
    {{-- <h2 class="mb-4 fw-bold">Compliance & Documents</h2> --}}

    <div class="row">

        <!-- CARD -->
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-3 h-100">
                <h5>HIPAA Statement</h5>
                <p class="text-muted">We ensure full compliance with HIPAA regulations for secure handling of medical data.</p>
                
                <a href="{{ asset('pdf/HIPAA_Compliance.pdf') }}" class="btn btn-primary" download>
                    Download
                </a>
            </div>
        </div>

        <!-- CARD -->
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-3 h-100">
                <h5>Insurance Certificate</h5>
                <p class="text-muted">Our company is fully insured to ensure safe and reliable services.</p>
                
                <a href="{{ asset('pdf/Insurance_Certificate.pdf') }}" class="btn btn-primary" download>
                    Download
                </a>
            </div>
        </div>

        <!-- CARD -->
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-3 h-100">
                <h5>Chain of Custody Policy</h5>
                <p class="text-muted">Strict protocols are followed to maintain integrity during transport.</p>
                
                <a href="{{ asset('pdf/Chain_of_Custody.pdf') }}" class="btn btn-primary" download>
                    Download
                </a>
            </div>
        </div>

        <!-- CARD -->
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-3 h-100">
                <h5>Driver Background Policy</h5>
                <p class="text-muted">All drivers undergo background checks and training.</p>
                
                <a href="{{ asset('pdf/Driver_Background_Policy.pdf') }}" class="btn btn-primary" download>
                    Download
                </a>
            </div>
        </div>

    </div>
</div>

@endsection
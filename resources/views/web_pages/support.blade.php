@extends('layout.dashboard_master')
@section('page_title', 'Support')

@section('content')

    <div class="sub-content px-2 mt-4 py-4 px-md-4">
        <div class="container-fluid px-0">

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- HEADER --}}
            <div class="card shadow-sm rounded p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-semibold mb-1">Support</h5>
                        <p class="text-muted small mb-0">Raise and track your tickets</p>
                    </div>
                     
                    @can('raise-ticket')
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#raiseTicketModal">
                        + Raise Ticket
                    </button>
                    @endcan
                </div>
            </div>

            {{-- TABLE --}}
            <div class="card shadow-sm rounded p-4">
                <h6 class="fw-semibold mb-3">Past Tickets</h6>

                <table id="supportTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Subject</th>
                            <th>Type</th>
                            {{-- <th>Status</th> --}}
                            <th>Date</th>
                            @can('manage-support-actions')
                            <th>Actions</th>
                            @endcan
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr>
                                <td>#{{ $ticket->ticket_no }}</td>
                                <td>{{ $ticket->subject }}</td>
                                <td>{{ $ticket->type }}</td>
                                {{-- <td>
                                    <span
                                        class="badge 
                                    @if ($ticket->status == 'Pending') bg-warning
                                    @elseif($ticket->status == 'Open') bg-primary
                                    @elseif($ticket->status == 'Resolved') bg-success
                                    @else bg-secondary @endif
                                ">
                                        {{ $ticket->status }}
                                    </span>
                                </td> --}}
                                <td>{{ $ticket->created_at->format('d M Y') }}</td>
                                @can('manage-support-actions')
                                <td>
                                    <a href="{{ route('support.show', $ticket->id) }}" class="btn btn-sm btn-primary"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="View / Reply">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </td>
                                @endcan
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>


    {{-- ================= MODAL ================= --}}
    <div class="modal fade" id="raiseTicketModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Raise Ticket</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form method="POST" action="{{ route('support.store') }}">
                    @csrf

                    <div class="modal-body">

                        <div class="mb-3">
                            <label>Subject</label>
                            <input type="text" name="subject" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Issue Type</label>
                            <select name="type" class="form-select" required>
                                <option value="">Select</option>
                                <option value="Billing">Billing</option>
                                <option value="Technical">Technical</option>
                                <option value="General">General</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Message</label>
                            <textarea name="message" class="form-control" rows="4" required></textarea>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success">Submit Ticket</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

@endsection

@section('jscontent')
    <script>
        $(document).ready(function() {
            $('#supportTable').DataTable();
        });
    </script>
@endsection

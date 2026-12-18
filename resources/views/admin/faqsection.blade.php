@extends('layout.dashboard_master')
@section('page_title', 'FAQ Management')

@section('content')
<style>
    #faqTable thead th {
        background: #f0f3ff;
        font-size: 14px;
        font-weight: 600;
    }
</style>

<div class="sub-content px-2 mt-4 py-4 px-md-4">
    <div class="card p-4 shadow-sm">

        <div class="d-flex justify-content-between mb-3">
            <h5 class="fw-semibold">FAQ List</h5>

            <!-- ADD BUTTON -->
            <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addFaqModal">
                <i class="fa-solid fa-plus me-1"></i> Add FAQ
            </button>
        </div>

        <div class="table-responsive">
            <table id="faqTable" class="table card_table align-middle table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Question</th>
                        <th>Status</th>
                        <th>Updated On</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($faqs as $index => $faq)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>{{ Str::limit($faq->question, 60) }}</td>

                        <td>
                            <span class="badge {{ $faq->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($faq->status) }}
                            </span>
                        </td>

                        <td>{{ $faq->updated_at->format('d M, Y h:i A') }}</td>

                        <td class="text-center">
                            <div class="d-flex gap-2 justify-content-center">

                                <!-- EDIT BUTTON -->
                                <button 
                                    class="btn btn-sm btn-primary editFaqBtn"
                                    data-id="{{ $faq->id }}"
                                    data-question="{{ $faq->question }}"
                                    data-answer="{{ $faq->answer }}"
                                    data-status="{{ $faq->status }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editFaqModal">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>

                                <!-- DELETE BUTTON -->
                                <form action="{{ route('admin.delete', $faq->id) }}" method="POST"
                                    onsubmit="return confirm('Delete this FAQ?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>

<!-- ADD FAQ MODAL -->
<div class="modal fade" id="addFaqModal">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('admin.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label>Question</label>
                    <input type="text" name="question" class="form-control mb-3" required>

                    <label>Answer</label>
                    <textarea id="addAnswer" name="answer" class="form-control mb-3" rows="4" required></textarea>

                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-dark" type="submit">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- EDIT FAQ MODAL -->
<div class="modal fade" id="editFaqModal">
    <div class="modal-dialog modal-lg">
        <form id="editFaqForm" method="POST">
            @csrf 
            @method('PUT')

            <div class="modal-content">
                <div class="modal-header">
                    <h5>Edit FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <label>Question</label>
                    <input type="text" id="editQuestion" name="question" class="form-control mb-3" required>

                    <label>Answer</label>
                    <textarea id="editAnswer" name="answer" class="form-control mb-3" rows="4" required></textarea>

                    <label>Status</label>
                    <select id="editStatus" name="status" class="form-control mb-2">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-dark" type="submit">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

{{-- <script>
document.addEventListener("click", function (event) {
    const btn = event.target.closest(".editFaqBtn");
    if (!btn) return;

    document.getElementById("editQuestion").value = btn.dataset.question;
    document.getElementById("editAnswer").value = btn.dataset.answer;
    document.getElementById("editStatus").value = btn.dataset.status;

    document.getElementById("editFaqForm").action = "/faqsection/" + btn.dataset.id;
}); --}}
<script>
document.addEventListener("click", function (event) {
    const btn = event.target.closest(".editFaqBtn");
    if (!btn) return;

    document.getElementById("editQuestion").value = btn.dataset.question;
    document.getElementById("editStatus").value = btn.dataset.status;

    // Set CKEditor content
    if (CKEDITOR.instances.editAnswer) {
        CKEDITOR.instances.editAnswer.setData(btn.dataset.answer);
    }

    document.getElementById("editFaqForm").action = "/faqsection/" + btn.dataset.id;
});
</script>

</script>

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {

        // Add Modal Editor
        CKEDITOR.replace('addAnswer');

        // Edit Modal Editor
        CKEDITOR.replace('editAnswer');

    });
</script>

@endsection

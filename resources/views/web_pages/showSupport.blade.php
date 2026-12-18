@extends('layout.dashboard_master')
@section('page_title', 'Support Query Reply')

@section('content')

<style>
    .chat-wrapper {
        width: 100%;
        background: linear-gradient(135deg, #e7d8ff, #d4e1ff);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 20px;
        height: 85vh;
        display: flex;
        flex-direction: column;
    }

    .chat-header {
        font-size: 18px;
        font-weight: 600;
        padding-bottom: 10px;
        border-bottom: 1px solid #e5e5e5;
        margin-bottom: 15px;
    }

    .chat-box {
        flex: 1;
        overflow-y: auto;
        padding-right: 5px;
        -webkit-overflow-scrolling: touch;
        position: relative;
    }

    .chat-message {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
        max-width: 90%;
    }

    .chat-left {
        flex-direction: row;
        align-self: flex-start;
    }

    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }

    .chat-body {
        width: 100%;
    }

    .chat-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 5px;
    }

    .chat-username {
        font-size: 13px;
        font-weight: 600;
    }

    .chat-timestamp {
        font-size: 12px;
        opacity: 0.6;
    }

    .chat-content {
        background: #f3f3f3;
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 14px;
        word-break: break-word;
    }

    .chat-text {
        margin-bottom: 6px;
    }

    .chat-file img,
    .chat-file embed {
        max-width: 250px;
        border-radius: 8px;
        display: block;
        cursor: pointer;
    }

    .chat-file a {
        display: inline-block;
        margin-top: 6px;
    }

    .chat-input-area {
        display: flex;
        gap: 10px;
        align-items: center;
        border-top: 1px solid #eee;
        padding-top: 12px;
    }

    .chat-input {
        flex: 1;
        border-radius: 8px;
        padding: 10px;
        border: 1px solid #ccc;
    }

    .file-input {
        display: none;
    }

    .attach-btn {
        background: #6c757d;
        color: white;
        padding: 10px 14px;
        border-radius: 8px;
        cursor: pointer;
    }

    .send-btn {
        background-color: var(--brand-dark);
        border-color: var(--brand-dark);
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
    }

    .file-tag {
        background: #e8f0fe;
        border: 1px solid #b6c8ff;
        padding: 5px 10px;
        border-radius: 8px;
        display: none;
        align-items: center;
        gap: 6px;
        font-size: 13px;
    }

    .remove-file {
        cursor: pointer;
        color: red;
        font-weight: bold;
    }

    .pdf-file-link {
        font-size: 14px;
        background: #fff;
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid #ddd;
        display: inline-block;
    }

</style>

<div class="sub-content">
    <div class="container-fluid px-0">

        <div class="chat-wrapper">

            <!-- ========== DYNAMIC HEADER ========== -->
            <div class="chat-header d-flex justify-content-between">
                <div>
                    Support Ticket: <strong>#{{ $ticket->ticket_no }}</strong>
                    <div class="text-muted small">{{ $ticket->subject }}</div>
                </div>
                <a href="{{ route('support') }}" class="btn btn-secondary btn-sm mb-3">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            </div>

            <!-- ========== CHAT MESSAGES (DYNAMIC) ========== -->
            <div class="chat-box" id="chatBox">

                @foreach($ticket->messages as $msg)
                <div class="chat-message chat-left">

                    <img src="https://ui-avatars.com/api/?name={{ $msg->user->name }}" class="avatar">

                    <div class="chat-body">
                        <div class="chat-header-row">
                            <span class="chat-username">{{ $msg->is_admin ? 'Admin' : $msg->user->first_name }}</span>
                            <span class="chat-timestamp">{{ $msg->created_at->format('d M Y, h:i A') }}</span>
                        </div>

                        <div class="chat-content">
                            <div class="chat-text">{{ $msg->message }}</div>

                            <!-- FILE PREVIEW -->
                          @if($msg->file)
                                @php $ext = strtolower(pathinfo($msg->file, PATHINFO_EXTENSION)); @endphp

                                @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                                    <img src="{{ asset('storage/'.$msg->file) }}" class="chat-preview-img" style="max-width:200px; border-radius:8px; margin-top:8px;">
                                
                                @elseif($ext === 'pdf')
                                    <a href="{{ asset('storage/'.$msg->file) }}" target="_blank" class="pdf-file-link">📄 View PDF</a>

                                @else
                                    <a href="{{ asset('storage/'.$msg->file) }}" download class="btn btn-sm btn-primary mt-2">Download</a>
                                @endif
                            @endif

                        </div>
                    </div>
                </div>
                @endforeach

            </div>

            <!-- ========== MESSAGE INPUT FORM (UNCHANGED) ========== -->
            <form action="{{ route('support.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data" class="chat-input-area">
                @csrf
                <label for="fileInput" class="attach-btn"><i class="fa fa-paperclip"></i></label>
                <input type="file" id="fileInput" name="file" class="file-input" accept="image/*,.pdf,.doc,.docx">

                <span id="selectedFileName" style="font-size:13px; padding:5px; display:none; background:#e8f0ff; border-radius:5px;">
                </span>
                <input type="text" name="message" class="chat-input" placeholder="Type your message...">

                <button type="submit" class="send-btn">Send</button>
            </form>

        </div>
    </div>
</div>


<script>
document.getElementById('fileInput').addEventListener('change', function(){
    let fileNameBox = document.getElementById('selectedFileName');

    if(this.files.length > 0){
        fileNameBox.innerText = "📎 " + this.files[0].name;
        fileNameBox.style.display = "inline-block";
    } else {
        fileNameBox.style.display = "none";
    }
});
</script>
@endsection

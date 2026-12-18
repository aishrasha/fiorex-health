@extends('layout.dashboard_master')
@section('page_title', 'Invite')

@section('content')

 <style>
        #invoiceTable thead th {
            background: #f0f3ff;
            color: #333;
            font-size: 14px;
            font-weight: 600;
            padding: 14px;
            border-bottom: 2px solid #e4e4e4;
            white-space: nowrap;
        }

        #invoiceTable tbody td {
            font-size: 14px;
            color: #444;
            padding: 12px 10px;
        }

        .download-btn {
            background: #0d6efd;
            color: #fff;
        }

        .view-btn {
            background: #6f42c1;
            color: #fff;
        }

        .download-btn:hover,
        .view-btn:hover {
            opacity: 0.8;
        }


        /* Datatable Fixes */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 15px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            padding: 6px 10px;
            border: 1px solid #ddd;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 6px !important;
            padding: 3px 10px !important;
            border: none !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--brand-dark) !important;
            color: white !important;
            border-radius: 6px !important;
        }

        .active>.page-link,
        .page-link.active {
            background: var(--brand-dark) !important;
            border: var(--brand-dark);
        }
    </style>

        <!-- Main Content -->
  
        <div class="sub-content px-2 mt-4 py-4 px-md-4">

            <!-- Invite Section -->
            <div class="card shadow-sm rounded p-4">
                <h5 class="fw-semibold mb-3">Invite</h5>
                <p class="text-muted mb-4">
                    Share your referral link and invite to join. You can copy the link or share it via your
                    preferred app.
                </p>

                <!-- Referral Link Box -->
                <div class="input-group mb-3">
                    <input type="text" class="form-control" id="referralLink"
                        value="https://example.com/referral/ABC123" readonly>
                    <button class="btn btn-primary" type="button" onclick="copyReferralLink()">
                        Copy Link
                    </button>
                    <button class="btn btn-success" type="button" onclick="shareReferralLink()">
                        Share Link
                    </button>
                </div>

                <!-- Optional: Social Share Buttons -->
                <div class="d-flex gap-2 mt-2">
                    <button class="btn btn-outline-success btn-sm" onclick="shareWhatsApp()">
                        <i class="fa-brands fa-whatsapp"></i> WhatsApp
                    </button>
                    <button class="btn btn-outline-primary btn-sm" onclick="shareTelegram()">
                        <i class="fa fa-paper-plane"></i> Telegram
                    </button>
                    <button class="btn btn-outline-info btn-sm" onclick="shareEmail()">
                        <i class="fa fa-envelope"></i> Email
                    </button>
                </div>
            </div>

        </div>


    
  <script>
        // Copy referral link to clipboard
        function copyReferralLink() {
            const copyText = document.getElementById("referralLink");
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(copyText.value).then(() => {
                alert("Referral link copied to clipboard!");
            });
        }

        // Generic share function using Web Share API (mobile-friendly)
        function shareReferralLink() {
            const link = document.getElementById("referralLink").value;
            if (navigator.share) {
                navigator.share({
                    title: "Join with my referral link",
                    text: "Use my referral link to join:",
                    url: link
                }).catch((error) => console.log("Error sharing:", error));
            } else {
                alert("Sharing not supported. Please copy the link manually.");
            }
        }

        // Social share examples
        function shareWhatsApp() {
            const link = encodeURIComponent(document.getElementById("referralLink").value);
            window.open(`https://wa.me/?text=Join using my referral link: ${link}`, "_blank");
        }

        function shareTelegram() {
            const link = encodeURIComponent(document.getElementById("referralLink").value);
            window.open(`https://t.me/share/url?url=${link}&text=Join using my referral link`, "_blank");
        }

        function shareEmail() {
            const link = document.getElementById("referralLink").value;
            window.open(`mailto:?subject=Join using my referral link&body=Use this link to join: ${link}`);
        }
    </script>
    <!-- tooltip -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });

    </script>


@endsection

@section('jscontent')

@endsection
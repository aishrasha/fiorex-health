@extends('layout.master')
@section('content')
    <style>
        .profile-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            padding: 40px 30px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }

        .profile-card h3 {
            color: var(--brand-primary);
            font-weight: 600;
            margin-bottom: 20px;
        }

        .form-control {
            border: none;
            border-bottom: 2px solid #ccc;
            border-radius: 0;
            font-size: 15px;
            padding-left: 35px !important;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--brand-accent);
            box-shadow: none;
        }

        .input-group-text {
            border: none;
            background: transparent;
            color: var(--brand-accent);
            position: absolute;
            left: 0;
            top: 8px;
            z-index: 2;
            padding: 0 !important;
        }

        .btn-gradient {
            background: var(--brand-dark);
            color: #fff;
            font-weight: 500;
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            transform: scale(1.03);
            opacity: 0.9;
        }

        .note {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }

        #profilePreview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            display: flex;
        }
    </style>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const lazyImgs = document.querySelectorAll('[data-lazy-src]');
        lazyImgs.forEach(img => {
            const src = img.dataset.lazySrc;
            const srcset = img.dataset.lazySrcset;
            if (src) img.src = src;
            if (srcset) img.srcset = srcset;
        });
    });
</script>


    <section class="section justify-content-center d-flex container">
        <div class="profile-card  sr" data-duration="1200" data-delay="1000" data-opacity="0">
            <h3><i class="fa-solid fa-user-pen"></i> Complete Your Profile</h3>
            <p class="note">Please provide your basic details to complete registration.</p>
            <!-- Profile Image Upload -->
            <div class="mb-4">
                <div class="position-relative d-inline-block">
                    <img id="profilePreview"
                        src="data:image/jpeg;base64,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"
                        alt="Profile Preview" class="rounded-circle border border-3 border-light shadow-sm" width="100"
                        height="100">
                    <label for="profileImage"
                        class="position-absolute bottom-0 end-0 bg_primary_light text-white rounded-circle d-flex justify-content-center align-items-center p-1"
                        style="cursor:pointer; font-size: 12px; height: 24px; width: 24px;">
                        <i class="fa-solid fa-camera text-white"></i>
                    </label>
                </div>
                <input type="file" id="profileImage" accept="image/*" class="d-none" onchange="previewImage(event)">
            </div>
            <form id="profileForm">
                <div class="mb-3 position-relative">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" class="form-control ps-4" placeholder="First Name" required>
                </div>

                <div class="mb-3 position-relative">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" class="form-control ps-4" placeholder="Last Name" required>
                </div>

                <div class="mb-3 position-relative">
                    <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                    <input type="tel" class="form-control ps-4" placeholder="Mobile Number" required>
                </div>

                <div class="mb-3 position-relative">
                    <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
                    <textarea class="form-control ps-4" rows="2" placeholder="Address" required></textarea>
                </div>

                <div class="mb-3 position-relative">
                    <span class="input-group-text"><i class="fa-solid fa-map-pin"></i></span>
                    <input type="text" class="form-control ps-4" placeholder="Pincode" maxlength="6" required>
                </div>

                <!-- <button type="submit" class="btn-gradient mt-3">
                    <i class="fa-solid fa-circle-check"></i> Save Profile
                </button> -->
                <a href="{{route('dashboard')}}" type="submit" class="btn-gradient mt-3">
                    <i class="fa-solid fa-circle-check"></i> Save Profile
                </a>
            </form>
        </div>


    </section>





<script>
    // Image preview logic
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function () {
            const output = document.getElementById('profilePreview');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Initialize ScrollReveal
        const sr = ScrollReveal();

        // Select all elements with .sr class
        document.querySelectorAll('.sr').forEach(el => {
            sr.reveal(el, {
                origin: el.dataset.origin || 'bottom',        // default origin
                distance: el.dataset.distance || '60px',      // default distance
                duration: el.dataset.duration ? parseInt(el.dataset.duration) : 1000,
                delay: el.dataset.delay ? parseInt(el.dataset.delay) : 0,
                opacity: el.dataset.opacity ? parseFloat(el.dataset.opacity) : 0,
                reset: false                                   // animate only once
            });
        });
    });

    $(document).ready(function () {
        $("#hide-show-menu").on("click", function () {
            $("body").toggleClass("mobile-menu-active");
        });
    });

</script>

<script>
    $(document).ready(function () {
        $('#profileForm').on('submit', function (e) {
            e.preventDefault(); // stop normal form submit
alert('klk')
            // Optional: simple validation check
            if (this.checkValidity() === false) {
                this.reportValidity();
                return;
            }

            // ✅ Redirect to another page
           window.location.href = "{{ route('dashboard') }}";
// change to your desired page
        });
    });
</script>


@endsection




@section('jscontent')
<!-- custom js -->
@endsection

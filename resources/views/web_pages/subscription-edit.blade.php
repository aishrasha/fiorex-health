@extends('layout.dashboard_master')
@section('page_title', 'Edit Subscription Plans')
@section('content')

<div class="sub-content px-2 mt-4 py-4 px-md-4">

    <div class="container-fluid px-0">

        <div class="card shadow-sm p-4">

            <h4 class="fw-semibold mb-3">Manage Subscription Plans</h4>

            <!-- Select Plan -->
            <div class="mb-3 col-md-4">
                <label class="form-label">Select Plan</label>
                <select id="planSelector" class="form-select">
                    <option value="">Choose a plan</option>
                    <option value="small">Small Plan</option>
                    <option value="medium">Medium Plan</option>
                    <option value="large">Large Plan</option>
                    <option value="new">➕ Add New Plan</option>
                </select>
            </div>

            <hr>

            <!-- Edit / Add Form -->
            <div id="planEditor" class="d-none">

                <h5 id="editorTitle">Edit Plan</h5>

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="form-label">Plan Name *</label>
                        <input type="text" id="planName" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Monthly Price ($) *</label>
                        <input type="number" id="planPrice" class="form-control" min="1">
                    </div>
                </div>

                <!-- Features -->
                <div class="mt-4">
                    <label class="form-label">Plan Features *</label>

                    <div id="featuresContainer"></div>

                    <button type="button" onclick="addFeatureField()" class="btn btn-sm btn-outline-primary mt-2">
                        <i class="fa fa-plus me-1"></i> Add Feature
                    </button>
                </div>

                <div class="mt-4 text-end">
                    <button id="saveBtn" class="btn btn-primary px-4">
                        <i class="fa fa-save me-1"></i> Save Plan
                    </button>
                </div>

            </div>

        </div>

    </div>

</div>


<script>
    // Dummy plan data
    const planData = {
        small: {
            name: "Small Plan",
            price: 39,
            features: [
                "Up to 50 shipments/month",
                "Standard delivery priority",
                "Email support",
                "Track shipments in real-time"
            ]
        },
        medium: {
            name: "Medium Plan",
            price: 69,
            features: [
                "Up to 150 shipments/month",
                "Priority delivery",
                "SMS + Email support",
                "Real-time shipment tracking",
                "Insurance coverage up to $5,000 per shipment"
            ]
        },
        large: {
            name: "Large Plan",
            price: 99,
            features: [
                "Unlimited shipments",
                "Express delivery priority",
                "24/7 Dedicated support",
                "Real-time tracking with alerts",
                "Insurance up to $20,000",
                "Advanced analytics & reporting"
            ]
        }
    };

    // Handle plan selection
    document.getElementById("planSelector").addEventListener("change", function () {
        const key = this.value;

        const editor = document.getElementById("planEditor");
        const container = document.getElementById("featuresContainer");

        if (!key) {
            editor.classList.add("d-none");
            return;
        }

        editor.classList.remove("d-none");

        //-- ADD NEW PLAN MODE -------------------------------
        if (key === "new") {
            document.getElementById("editorTitle").innerText = "Add New Plan";
            document.getElementById("planName").value = "";
            document.getElementById("planPrice").value = "";

            container.innerHTML = "";
            addFeatureField(); // start with one empty feature

            return;
        }

        //-- EDIT EXISTING PLAN -------------------------------
        document.getElementById("editorTitle").innerText = "Edit Plan";

        const plan = planData[key];

        document.getElementById("planName").value = plan.name;
        document.getElementById("planPrice").value = plan.price;

        container.innerHTML = "";
        plan.features.forEach(feature => addFeatureField(feature));
    });

    // Add dynamic feature field
    function addFeatureField(text = "") {
        const container = document.getElementById("featuresContainer");

        const field = document.createElement("div");
        field.classList.add("input-group", "mb-2");

        field.innerHTML = `
            <input type="text" class="form-control feature-input" value="${text}">
            <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove()">
                <i class="fa fa-trash"></i>
            </button>
        `;

        container.appendChild(field);
    }

</script>

@endsection

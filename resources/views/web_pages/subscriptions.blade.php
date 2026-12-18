@extends('layout.dashboard_master')
@section('page_title', 'Subscriptions')

@section('content')
<style>
    /* .section-title {
            color: #fff;
            font-weight: 600;
            font-size: 30px;
            text-align: center;
            margin-bottom: 40px;
        } */

    /* Pricing Card */
    .price-card {
        border-radius: 22px;
        padding: 35px 30px;
        color: #fff;
        min-height: 500px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: 0.3s ease;
    }

    .price-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
    }

    .plan-name {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .plan-price {
        font-size: 45px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .price-card ul li {
        margin-bottom: 8px;
        font-size: 15px;
    }

    .btn-subscribe {
        width: 100%;
        background: #fff;
        color: #000;
        font-weight: 600;
        padding: 12px;
        border-radius: 50px;
        border: none;
        transition: 0.2s ease;
    }

    .btn-subscribe:hover {
        opacity: 0.85;
    }

    /* Gradient Backgrounds */
    .gradient-blue {
        background: linear-gradient(145deg, #2dd4ff, #0068ff);
    }

    .gradient-voilet {

        /* background: linear-gradient(145deg, #ff9f50, #ff5a3d); */
        background: linear-gradient(145deg, #3c39bf, #7b49bb);
    }

    .gradient-green {
        background: linear-gradient(145deg, #51ffb1, #08c37a);
    }
</style>



<div class="sub-content px-2 mt-4 py-4 px-md-4">

    <div class="container-fluid px-0">

        <div class="mb-4 card p-3">
            <div class="d-flex gap-2 align-items-center justify-content-between mb-3 flex-wrap ">
                <h5 class="fw-semibold ">Subscription Plans</h5>

                
            <a href="{{route('subscription-edit')}}" class="btn btn-primary text-uppercase text-nowrap">Edit Subscription </a>
            </div>
            <p class="text-muted small">Choose a plan that suits your medical transport needs. Upgrade or
                downgrade anytime.</p>
        </div>

        <!-- <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card shadow-sm rounded-3 h-100">
                            <div class="card-body text-center">
                                <h6 class="fw-bold mb-2">Basic Plan</h6>
                                <h3 class="fw-bold mb-3">$49 <small class="text-muted fs-6">/ month</small></h3>
                                <ul class="list-unstyled text-start mb-0">
                                    <li>✅ Up to 50 shipments/month</li>
                                    <li>✅ Standard delivery priority</li>
                                    <li>✅ Email support</li>
                                    <li>✅ Track shipments in real-time</li>
                                </ul>
                            </div>
                            <div class="card-footer bg-white text-center border-top-0">
                                <button class="btn btn-primary w-100">Subscribe</button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow-sm rounded-3 h-100  border-2">
                            <div class="card-body text-center">
                                <h6 class="fw-bold mb-2">Standard Plan</h6>
                                <h3 class="fw-bold mb-3">$99 <small class="text-muted fs-6">/ month</small></h3>
                                <ul class="list-unstyled text-start mb-0">
                                    <li>✅ Up to 150 shipments/month</li>
                                    <li>✅ Priority delivery</li>
                                    <li>✅ SMS & Email support</li>
                                    <li>✅ Real-time shipment tracking</li>
                                    <li>✅ Insurance coverage up to $5,000 per shipment</li>
                                </ul>
                            </div>
                            <div class="card-footer bg-white text-center border-top-0">
                                <button class="btn btn-primary w-100">Subscribe</button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow-sm rounded-3 h-100 border-2">
                            <div class="card-body text-center">
                                <h6 class="fw-bold mb-2">Premium Plan</h6>
                                <h3 class="fw-bold mb-3">$199 <small class="text-muted fs-6">/ month</small></h3>
                                <ul class="list-unstyled text-start mb-0">
                                    <li>✅ Unlimited shipments</li>
                                    <li>✅ Express delivery priority</li>
                                    <li>✅ 24/7 Dedicated support</li>
                                    <li>✅ Real-time shipment tracking with alerts</li>
                                    <li>✅ Insurance coverage up to $20,000 per shipment</li>
                                    <li>✅ Advanced reporting & analytics</li>
                                </ul>
                            </div>
                            <div class="card-footer bg-white text-center border-top-0">
                                <button class="btn btn-warning w-100 text-white">Subscribe</button>
                            </div>
                        </div>
                    </div>
                </div> -->

        <div class="row g-4 justify-content-center">

            <!-- Small Plan -->
            <div class="col-md-4">
                <div class="price-card gradient-blue">
                    <div>
                        <div class="plan-name">Small Plan</div>
                        <div class="plan-price">$39<span style="font-size:16px;">/month</span></div>

                        <ul class="list-unstyled">
                            <li><i class="fa fa-check me-2"></i>Up to 50 shipments/month</li>
                            <li><i class="fa fa-check me-2"></i>Standard delivery priority</li>
                            <li><i class="fa fa-check me-2"></i>Email support</li>
                            <li><i class="fa fa-check me-2"></i>Track shipments in real-time</li>
                        </ul>
                    </div>

                    <button class="btn-subscribe mt-3">Subscribe</button>
                </div>
            </div>

            <!-- Medium Plan -->
            <div class="col-md-4">
                <div class="price-card gradient-voilet">
                    <div>
                        <div class="plan-name">Medium Plan</div>
                        <div class="plan-price">$69<span style="font-size:16px;">/month</span></div>

                        <ul class="list-unstyled">
                            <li><i class="fa fa-check me-2"></i>Up to 150 shipments/month</li>
                            <li><i class="fa fa-check me-2"></i>Priority delivery</li>
                            <li><i class="fa fa-check me-2"></i>SMS Email support</li>
                            <li><i class="fa fa-check me-2"></i>Real-time shipment tracking</li>
                            <li><i class="fa fa-check me-2"></i>Insurance coverage up to $5,000 per shipment
                            </li>
                        </ul>
                    </div>

                    <button class="btn-subscribe mt-3">Subscribe</button>
                </div>
            </div>

            <!-- Large Plan -->
            <div class="col-md-4">
                <div class="price-card gradient-green">
                    <div>
                        <div class="plan-name">Large Plan</div>
                        <div class="plan-price">$99<span style="font-size:16px;">/month</span></div>

                        <ul class="list-unstyled">
                            <li><i class="fa fa-check me-2"></i>Unlimited shipments</li>
                            <li><i class="fa fa-check me-2"></i>Express delivery priority</li>
                            <li><i class="fa fa-check me-2"></i>24/7 Dedicated support</li>
                            <li><i class="fa fa-check me-2"></i>Real-time shipment tracking with alerts</li>
                            <li><i class="fa fa-check me-2"></i>Insurance coverage up to $20,000 per shipment
                            </li>
                            <li><i class="fa fa-check me-2"></i>Advanced reporting & analytics</li>
                        </ul>
                    </div>

                    <button class="btn-subscribe mt-3">Subscribe</button>
                </div>
            </div>

        </div>
    </div>


</div>



<script>
    $(document).ready(function() {

        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>


@endsection

@section('jscontent')

@endsection
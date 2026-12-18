@extends('layout.dashboard_master')

@section('content')

@php

    $user = auth()->user();

    // ONLY these users should see customer dashboard
    $isCustomerDashboard =
        $user->role == 'customer'
        || (
            $user->role != 'admin'
            && $user->can('view-dashboard')
        );

    // readonly ONLY for custom roles with view-dashboard
    $isReadonly =
        $user->role != 'customer'
        && $user->role != 'admin'
        && $user->can('view-dashboard');

@endphp
    @auth
        {{-- @if (auth()->user()->role == 'customer') --}}
        @if ($isCustomerDashboard)
            <style>
                body {
                    background: linear-gradient(180deg, #dbe4f0, #cfd9df);
                    font-family: 'Segoe UI', sans-serif;
                }

                /* TITLE */
                .title {
                    color: #2c3e50;
                    font-weight: 600;
                    margin: 15px 5px;
                }

                /* CARDS */
                .card-ui {
                    background: #fff;
                    border-radius: 12px;
                    padding: 14px;
                    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
                }

                /* QUICK */
                .quick-card {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    border-radius: 12px;
                    padding: 12px 15px;
                    background: #fff;
                    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
                    font-size: 14px;
                }

                .quick-card:hover {
                    transform: translateY(-2px);
                }

                .icon-box {
                    width: 34px;
                    height: 34px;
                    border-radius: 10px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 14px;
                }

                /* COLORS */
                .bg-blue {
                    background: #e3f2fd;
                    color: #2196f3;
                }

                .bg-purple {
                    background: #ede7f6;
                    color: #673ab7;
                }

                .bg-green {
                    background: #e8f5e9;
                    color: #2ecc71;
                }

                .bg-orange {
                    background: #fff3e0;
                    color: #ff9800;
                }

                /* STATS */
                .stat-title {
                    font-size: 13px;
                    color: #7f8c8d;
                }

                .stat-value {
                    font-size: 22px;
                    font-weight: 600;
                    color: #2c3e50;
                }

                /* ALERT */
                .alert-item {
                    display: flex;
                    justify-content: space-between;
                    padding: 10px 0;
                    border-bottom: 1px solid #eee;
                    font-size: 14px;
                }

                /* TABLE */
                .table th {
                    font-size: 13px;
                    color: #95a5a6;
                }

                .table td {
                    vertical-align: middle;
                }

                /* BADGES */
                .badge-status {
                    padding: 5px 10px;
                    border-radius: 6px;
                    font-size: 12px;
                    font-weight: 500;
                    display: inline-block;
                }

                .badge-status.pending {
                    background: #fff3cd;
                    color: #f39c12;
                }

                .badge-status.picked {
                    background: #e6f0ff;
                    color: #007bff;
                }

                .badge-status.transit {
                    background: #1abc9c;
                    color: #fff;
                }

                /* 🌿 Completed - Leaf Green */
                .badge-status.completed {
                    background: #e9f7ef;
                    color: #2e7d32;
                    /* leaf green */
                }

                /* Default fallback */
                .badge-status.default {
                    background: #f1f1f1;
                    color: #555;
                }

                .badge-status.ontransit {
                    background: #dfe6e9;
                }

                /* BUTTON */
                .track-btn {
                    background: #04669f;
                    color: #fff;
                    border: none;
                    padding: 6px 15px;
                    border-radius: 20px;
                }

                /* BILL */
                .invoice {
                    background: #0dcaf0;
                    color: #fff;
                    padding: 3px 10px;
                    border-radius: 10px;
                    font-size: 12px;
                }

                .invoice-btn {
                    width: 100%;
                    padding: 10px;
                    border: none;
                    border-radius: 8px;
                    background: linear-gradient(90deg, #0dcaf0, #0dcaf0);
                    color: #fff;
                    font-weight: 500;
                    cursor: pointer;
                    transition: 0.3s;
                }

                .invoice-btn:hover {
                    opacity: 0.9;
                }

                /* CARD */
                .stat-card {
                    background: #fff;
                    border-radius: 12px;
                    padding: 12px;
                    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
                }

                /* TEXT */
                .stat-title {
                    font-size: 13px;
                    color: #7f8c8d;
                }

                .stat-value {
                    font-size: 22px;
                    font-weight: 600;
                    color: #2c3e50;
                }

                /* ICON */
                .icon-sm {
                    width: 34px;
                    height: 34px;
                    border-radius: 10px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 14px;
                }

                /* COLORS (MATCH IMAGE STYLE) */
                .bg-blue {
                    background: #e3f2fd;
                    color: #2196f3;
                }

                .bg-yellow {
                    background: #fff8e1;
                    color: #fbc02d;
                }

                .bg-cyan {
                    background: #e0f7fa;
                    color: #00acc1;
                }

                .bg-green {
                    background: #e8f5e9;
                    color: #2ecc71;
                }

                .bg-blue-light {
                    background: #e3f2fd;
                    color: #42a5f5;
                }

                .list-item {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 10px 0;
                    border-bottom: 1px solid #eee;
                }

                .list-item:last-child {
                    border-bottom: none;
                }

                .list-item i {
                    font-size: 14px;
                }

                .col-20 {
                    width: 20%;
                }

                @media (max-width: 768px) {
                    .col-20 {
                        width: 50%;
                        /* mobile */
                    }
                }

                @media (max-width: 576px) {
                    .col-20 {
                        width: 100%;
                        /* small mobile */
                    }
                }

                .custom-card {
                    background: #fff;
                    border-radius: 12px;
                    padding: 16px;
                    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
                }

                .card-title {
                    font-weight: 600;
                    margin-bottom: 12px;
                }

                .delivery-row {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 10px 0;
                }

                .left {
                    display: flex;
                    align-items: center;
                    gap: 10px;
                }

                /* ALERT ROW */
                .alert-row {
                    display: flex;
                    align-items: center;
                    padding: 10px;
                    border-radius: 10px;
                    margin-bottom: 8px;
                    transition: 0.3s;
                }

                .alert-row:hover {
                    background: #f7f7f7;
                }

                .alert-text {
                    flex: 1;
                    margin-left: 10px;
                }

                .alert-text p {
                    margin: 0;
                    font-size: 12px;
                    color: #777;
                }

                .arrow {
                    font-size: 18px;
                    color: #999;
                }

                /* ICONS */
                .icon {
                    width: 28px;
                    height: 28px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 14px;
                    font-weight: bold;
                }

                .warning {
                    background: #fff3cd;
                    color: #f39c12;
                }

                .danger {
                    background: #fdecea;
                    color: #e74c3c;
                }

                .temp {
                    background: #fdecea;
                    color: #e74c3c;
                }

                /* VIEW LINK */
                .view-link {
                    font-size: 13px;
                    color: #007bff;
                    text-decoration: none;
                }

                .invoice-badge {
                    background: #e74c3c;
                    color: #fff;
                    font-size: 12px;
                    padding: 4px 10px;
                    border-radius: 6px;
                }

                .label {
                    font-size: 13px;
                    color: #777;
                    margin-bottom: 5px;
                }

                .amount {
                    font-weight: bold;
                    margin-bottom: 12px;
                }

                .custom-row {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 10px;
                    border-radius: 10px;
                    margin-bottom: 8px;
                }

                .custom-row:hover {
                    background: #f5f7fa;
                }

                .icon-box {
                    width: 34px;
                    height: 34px;
                    border-radius: 8px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                .icon-box.blue {
                    background: #e6f4ff;
                    color: #1890ff;
                }

                .icon-box.yellow {
                    background: #fff7e6;
                    color: #faad14;
                }

                .item-text {
                    font-size: 14px;
                    font-weight: 500;
                }

                .track-btn {
                    background: #04669f;
                    color: #fff;
                    border: none;
                    padding: 6px 14px;
                    border-radius: 8px;
                    font-size: 13px;
                }

                .track-btn i {
                    font-size: 11px;
                }

                /* CARD */
                .billing-card {
                    background: #fff;
                    border-radius: 14px;
                    padding: 16px;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
                }

                /* HEADER */
                .billing-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }

                .billing-header h6 {
                    font-weight: 600;
                    margin: 0;
                }

                /* INVOICE BADGE */
                .invoice-due {
                    display: flex;
                    align-items: center;
                    gap: 6px;
                }

                .invoice-due span {
                    background: #e74c3c;
                    color: #fff;
                    font-size: 12px;
                    padding: 4px 10px;
                    border-radius: 6px;
                }

                .invoice-due i {
                    font-size: 12px;
                    color: #999;
                }

                /* DIVIDER */
                .billing-card hr {
                    margin: 10px 0;
                    border-top: 1px solid #eee;
                }

                /* TEXT */
                .balance-label {
                    font-size: 13px;
                    color: #777;
                    margin-bottom: 4px;
                }

                .balance-amount {
                    font-weight: 700;
                    margin-bottom: 12px;
                }

                /* BUTTON */
                .invoice-btn {
                    width: 100%;
                    padding: 10px;
                    border: none;
                    border-radius: 8px;
                    background: linear-gradient(90deg, #2bb3b1, #1f9e9c);
                    color: #fff;
                    font-weight: 500;
                    transition: 0.3s;
                }

                .invoice-btn:hover {
                    opacity: 0.9;
                }
            </style>
        @endif
    @endauth

    @auth
        {{-- @if (auth()->user()->role == 'admin') --}}
        @if (!$isCustomerDashboard)
            <style>
                body {
                    background: #f4f8fd;
                    font-family: 'Segoe UI', sans-serif;
                }

                .title {
                    color: #2c3e50;
                    font-weight: 600;
                    margin: 15px 5px;
                }

                /* CARD */
                .card-ui {
                    background: #fff;
                    border-radius: 12px;
                    padding: 14px;
                    box-shadow: 0 2px 8px rgba(66, 165, 245, 0.15);
                }

                /* TOP STATS */
                /* GRID FIX (5 cards in one row) */
                .stat-row .col {
                    flex: 1;
                    min-width: 0;
                }

                /* CARD */
                .stat-card {
                    background: #f8f9fb;
                    border-radius: 12px;
                    padding: 14px;
                    border: 1px solid #eaeaea;
                    transition: 0.3s;
                }

                .stat-card:hover {
                    background: #fff;
                    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
                }

                /* HEADER */
                .stat-header {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                }

                /* ICON */
                .stat-icon {
                    width: 28px;
                    height: 28px;
                    border-radius: 6px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 13px;
                }

                /* ICON COLORS */
                .stat-icon.blue {
                    background: #e6f0ff;
                    color:  #04669f;
                }

                .stat-icon.red {
                    background: #fdecea;
                    color: #e74c3c;
                }

                .stat-icon.orange {
                    background: #fff4e5;
                    color: #f39c12;
                }

                .stat-icon.green {
                    background: #e9f7ef;
                    color: #28a745;
                }

                .stat-icon.dark {
                    background: #eef1f5;
                    color: #333;
                }

                /* TITLE */
                .stat-title {
                    font-size: 13px;
                    color: #666;
                    flex: 1;
                }

                /* VALUE */
                .stat-value {
                    font-weight: 700;
                    font-size: 18px;
                }

                /* CHANGE TEXT */
                .stat-change {
                    font-size: 12px;
                    margin-top: 6px;
                    display: flex;
                    align-items: center;
                    gap: 4px;
                }

                /* COLORS */
                .stat-change.positive {
                    color: #28a745;
                }

                .stat-change.negative {
                    color: #e74c3c;
                }

                .stat-title {
                    font-size: 13px;
                    color: #7f8c8d;
                }

                .stat-value {
                    font-size: 20px;
                    font-weight: 600;
                    color: #2c3e50;
                }

                .stat-change {
                    font-size: 12px;
                    color: #0dcaf0;
                }

                /* ALERT */
                .alert-item {
                    display: flex;
                    justify-content: space-between;
                    padding: 10px 0;
                    border-bottom: 1px solid #eee;
                    font-size: 14px;
                }

                /* TABLE */
                .table th {
                    font-size: 13px;
                    color: #95a5a6;
                }

                .table td {
                    vertical-align: middle;
                    font-size: 14px;
                }

                /* BADGES */
                .badge-status {
                    padding: 5px 10px;
                    border-radius: 20px;
                    font-size: 12px;
                }

                .pending {
                    background: #e3f2fd;
                    color: #0dcaf0;
                }

                .delayed {
                    background: #ffe5e5;
                    color: #e74c3c;
                }

                .transit {
                    background: #e1f5fe;
                    color: #0dcaf0;
                }

                .risk {
                    background: #fff3cd;
                    color: #f39c12;
                }

                /* BUTTON */
                .track-btn {
                    background: #04669f;
                    color: #fff;
                    border: none;
                    padding: 5px 12px;
                    border-radius: 20px;
                }

                /* SIDE CARD */
                .side-title {
                    font-size: 14px;
                    font-weight: 600;
                    margin-bottom: 10px;
                }

                .side-value {
                    font-size: 18px;
                    font-weight: 600;
                    color: #2c3e50;
                }

                .blue-text {
                    color: #04669f;
                }

                .col-20 {
                    width: 20%;
                }

                @media (max-width: 768px) {
                    .col-20 {
                        width: 50%;
                        /* mobile */
                    }
                }

                @media (max-width: 576px) {
                    .col-20 {
                        width: 100%;
                        /* small mobile */
                    }
                }

                /* CARD IMPROVE */
                .alert-card {
                    background: #fff;
                    border-radius: 12px;
                    padding: 14px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
                }

                .alert-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 10px;
                }

                .alert-header h6 {
                    margin: 0;
                    font-weight: 600;
                }

                /* LINK */
                .view-link {
                    font-size: 13px;
                    color: #007bff;
                    text-decoration: none;
                }

                /* ROW */
                .alert-row {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    padding: 10px 0;
                    border-top: 1px solid #f1f1f1;
                }

                .alert-row:first-of-type {
                    border-top: none;
                }

                /* LEFT */
                .left {
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    width: 45%;
                }

                /* MIDDLE */
                .middle {
                    width: 38%;
                    font-weight: 500;
                    color: #444;
                }

                /* RIGHT */
                .right {
                    width: 25%;
                    display: flex;
                    justify-content: flex-end;
                    align-items: center;
                    gap: 8px;
                    font-size: 12px;
                    color: #999;
                }

                /* ICON */
                .icon {
                    width: 32px;
                    height: 32px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 13px;
                }

                /* COLORS */
                .icon.red {
                    background: #fdecea;
                    color: #e74c3c;
                }

                .icon.yellow {
                    background: #fff8e1;
                    color: #f39c12;
                }

                .icon.orange {
                    background: #fff3e0;
                    color: #ff9800;
                }

                .icon.danger {
                    background: #fdecea;
                    color: #e74c3c;
                }

                .icon.gray {
                    background: #f1f1f1;
                    color: #777;
                }

                small {
                    font-size: 12px;
                    color: #777;
                }

                /* FOOTER */
                .alert-footer {
                    border-top: 1px solid #f1f1f1;
                    margin-top: 8px;
                    padding-top: 8px;
                    text-align: right;
                }

                .alert-footer a {
                    font-size: 13px;
                    color: #007bff;
                    text-decoration: none;
                }

                /* ROW */
                .custom-alert {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 10px 0;
                    border-top: 1px solid #f1f1f1;
                }

                .custom-alert:first-of-type {
                    border-top: none;
                }

                /* LEFT SIDE */
                .left {
                    display: flex;
                    align-items: center;
                    gap: 10px;
                }

                /* ICON */
                .icon {
                    width: 32px;
                    height: 32px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 13px;
                }

                .icon.red {
                    background: #fdecea;
                    color: #e74c3c;
                }

                .icon.yellow {
                    background: #fff8e1;
                    color: #f39c12;
                }

                .icon.orange {
                    background: #fff3e0;
                    color: #ff9800;
                }

                .icon.danger {
                    background: #fdecea;
                    color: #e74c3c;
                }


                small {
                    font-size: 12px;
                    color: #777;
                }

                /* RIGHT */
                .right {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    font-size: 12px;
                    color: #999;
                }

                /* CARD */
                .driver-card {
                    background: #fff;
                    border-radius: 14px;
                    padding: 14px;
                    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
                }

                /* HEADER */
                .driver-header {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    font-weight: 600;
                    margin-bottom: 12px;
                }

                .driver-header i {
                    color: #04669f;
                }

                /* STATS */
                .driver-stats {
                    display: flex;
                    justify-content: space-between;
                    text-align: center;
                    margin-bottom: 12px;
                }

                .stat-box {
                    flex: 1;
                }

                /* VALUE */
                .value {
                    font-size: 20px;
                    font-weight: 600;
                }

                /* LABEL */
                .stat-box small {
                    display: block;
                    font-size: 11px;
                    color: #777;
                    line-height: 1.1;

                    /* Force 2-line wrap neatly */
                    max-width: 70px;
                    word-break: break-word;
                }

                /* BUTTON */
                .manage-btn {
                    background: #04669f;
                    padding: 10px;
                    border-radius: 8px;
                    text-align: center;
                    font-size: 14px;
                    color: #fff;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    gap: 6px;
                    transition: 0.3s;
                }

                .manage-btn:hover {
                    background: #16445f;
                }

                /* CARD */
                .custom-card {
                    background: #fff;
                    border-radius: 14px;
                    padding: 14px;
                    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
                }

                /* HEADER */
                .card-header {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    font-weight: 600;
                    margin-bottom: 10px;
                }

                .card-header i {
                    color: #04669f;
                }

                /* ROW ITEMS */
                .row-item {
                    display: flex;
                    justify-content: space-between;
                    padding: 8px 0;
                    border-bottom: 1px solid #f1f1f1;
                    font-size: 14px;
                }

                .row-item:last-of-type {
                    border-bottom: none;
                }

                /* BUTTON */
                .soft-btn {
                    margin-top: 12px;
                    background: #04669f;
                    text-align: center;
                    padding: 10px;
                    border-radius: 8px;
                    font-size: 14px;
                    color: #fff;
                    transition: 0.3s;
                }

                .soft-btn:hover {
                    background: #134f72;
                }

                /* ORDER TYPE */
                .order-type {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }

                /* LEFT LIST */
                .order-list p {
                    margin: 6px 0;
                    font-size: 14px;
                    display: flex;
                    justify-content: space-between;
                    gap: 10px;
                }

                /* DOTS */
                .dot {
                    width: 8px;
                    height: 8px;
                    border-radius: 50%;
                    display: inline-block;
                    margin-right: 6px;
                }

                /* COLORS (Your theme #0dcaf0) */
                .dot.stat {
                    background: #04669f;
                }

                .dot.scheduled {
                    background: #077fc5;
                }

                .dot.routed {
                    background: #1093df;
                }

                /* REPORT LINK */
                .report-link {
                    font-size: 13px;
                    color: #04669f;
                    text-decoration: none;
                }

                /* DONUT CHART (PURE CSS) */
                .donut {
                    width: 90px;
                    height: 90px;
                    border-radius: 50%;
                    background: conic-gradient(#04669f 0% 25%,
                            #1192dd 25% 80%,
                            #60bbf0 80% 100%);
                    position: relative;
                }

                .donut::after {
                    content: '';
                    width: 55px;
                    height: 55px;
                    background: #fff;
                    border-radius: 50%;
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                }

                /* HEADER FIX */
                .stat-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                }

                /* TREND ICON */
                .trend-icon {
                    color: #28a745;
                    font-size: 16px;
                }

                /* VALUE */
                .stat-value {
                    font-size: 20px;
                    font-weight: 600;
                    margin: 6px 0;
                }

                /* CHANGE */
                .stat-change {
                    font-size: 13px;
                    color: #28a745;
                }
            </style>
        @endif
    @endauth

    <style>

    /* readonly dashboard */
    .readonly-mode button,
    .readonly-mode input,
    .readonly-mode select,
    .readonly-mode textarea,
    .readonly-mode .btn {
        pointer-events: none !important;
        opacity: .7;
        cursor: not-allowed !important;
    }

    /* disable links */
    .readonly-mode a {
        pointer-events: none !important;
        cursor: not-allowed !important;
    }

    /* allow page scroll */
    .readonly-mode {
        user-select: none;
    }

</style>

@if($isReadonly)

    <div class="alert alert-warning border-0 shadow-sm mb-3 d-flex align-items-center"
        style="border-left: 5px solid #ff9800 !important; border-radius:10px;">

        <i class="fa fa-eye me-2 fs-5"></i>

        <div>
            <strong>Readonly Access:</strong>
            You have view-only permission for this dashboard.
        </div>

    </div>

@endif

    {{-- <div class="container-fluid"> --}}
        <div class="container-fluid {{ $isReadonly ? 'readonly-mode' : '' }}">


        @auth
            {{-- @if (auth()->user()->role == 'customer') --}}
            @if ($isCustomerDashboard)
                <h6 class="title">Overview of Your Deliveries</h6>
                <!-- QUICK ACTION -->
                <div class="row g-3 mb-3">

                    <div class="col-md-3">
                        <a href="{{ route('create-order') }}" class="text-decoration-none">
                            <div class="quick-card d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="icon-box bg-blue">
                                        <i class="fa-solid fa-box"></i>
                                    </div>
                                    <span class="text-dark">Create New Order</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-3">
                        <a href="{{ route('active-order') }}" class="text-decoration-none">
                            <div class="quick-card d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="icon-box bg-purple">
                                        <i class="fa-solid fa-map-location-dot"></i>
                                    </div>
                                    <span class="text-dark">Track Active Orders</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-3">
                        <a href="{{ route('order-history') }}" class="text-decoration-none">
                            <div class="quick-card d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="icon-box bg-green">
                                        <i class="fa-solid fa-cloud-arrow-down"></i>
                                    </div>
                                    <span class="text-dark">Download POD Documents</span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-3">
                        <a href="{{ route('support') }}" class="text-decoration-none">
                            <div class="quick-card d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="icon-box bg-orange">
                                        <i class="fa-solid fa-headset"></i>
                                    </div>
                                    <span class="text-dark">Contact Support</span>
                                </div>

                                {{-- <i class="fa-solid fa-chevron-right text-muted"></i> --}}
                            </div>
                        </a>
                    </div>

                </div>

                <!-- STATS -->
                <div class="row g-3 mb-3">

                    <!-- Active Deliveries -->
                    <div class="col-20">
                        <div class="stat-card d-flex justify-content-between align-items-start">
                            <div>
                                <a href="{{ route('orders') }}" class="text-decoration-none">
                                    <div class="stat-title">Active Deliveries</div>

                                    <div class="stat-value">{{ $activeDeliveries }}</div>
                                </a>
                                <small class="{{ $activeChange >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $activeChange >= 0 ? '+' : '' }}{{ $activeChange }} now
                                </small>
                            </div>
                            <div class="icon-sm bg-blue">
                                <i class="fa-solid fa-truck"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Requested -->
                    <div class="col-20">
                        <div class="stat-card d-flex justify-content-between align-items-start">
                            <div>
                                <a href="{{ route('orders') }}" class="text-decoration-none">
                                    <div class="stat-title">Request & Pending</div>

                                    <div class="stat-value">{{ $pending }}</div>
                                </a>
                                <small class="{{ $pendingChange >= 0 ? 'text-danger' : 'text-success' }}">
                                    {{ $pendingChange >= 0 ? '+' : '' }}{{ $pendingChange }} now
                                </small>
                            </div>
                            <div class="icon-sm bg-yellow">
                                <i class="fa-solid fa-hourglass-half"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Transit -->
                    <div class="col-20">
                        <div class="stat-card d-flex justify-content-between align-items-start">
                            <div>
                                <a href="{{ route('orders') }}" class="text-decoration-none">
                                    <div class="stat-title">In Transit</div>

                                    <div class="stat-value">{{ $inTransit }}</div>
                                </a>
                                <small class="{{ $transitChange >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $transitChange >= 0 ? '+' : '' }}{{ $transitChange }} now
                                </small>
                            </div>
                            <div class="icon-sm bg-cyan">
                                <i class="fa-solid fa-truck-moving"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Delivered -->
                    <div class="col-20">
                        <div class="stat-card d-flex justify-content-between align-items-start">
                            <div>
                                <a href="{{ route('orders') }}" class="text-decoration-none">
                                    <div class="stat-title">Delivered Today</div>

                                    <div class="stat-value">{{ $deliveredToday }}</div>
                                </a>
                                <small class="{{ $deliveredChange >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $deliveredChange >= 0 ? '+' : '' }}{{ $deliveredChange }} now
                                </small>
                            </div>
                            <div class="icon-sm bg-green">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                        </div>
                    </div>

                    <!-- On Time -->
                    <div class="col-20">
                        <div class="stat-card d-flex justify-content-between align-items-start">
                            <div>
                                <a href="{{ route('orders') }}" class="text-decoration-none">
                                    <div class="stat-title">On-Time Delivery</div>

                                    <div class="stat-value">{{ $onTimePercent }}%</div>
                                </a>
                                <small class="text-success">+42 min</small>
                            </div>
                            <div class="icon-sm bg-blue-light">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row g-3">

                    <!-- LEFT -->
                    <div class="col-md-4">

                        <div class="custom-card mb-3">
                            <h6 class="card-title">Alerts</h6>

                            @forelse($alerts as $alert)
                                <div class="alert-row">

                                    <div class="icon {{ $alert->type }}">
                                        @if ($alert->type == 'temp')
                                            🌡
                                        @else
                                            !
                                        @endif
                                    </div>

                                    <div class="alert-text">
                                        <strong>{{ $alert->title }}</strong>
                                        <p>{{ $alert->message }}</p>
                                    </div>

                                    <span class="arrow">›</span>
                                </div>
                            @empty
                                <p class="text-muted">No alerts available</p>
                            @endforelse

                            {{-- <a href="#" class="view-link text-dark">View All Alerts ›</a> --}}
                        </div>


                        <!-- BILLING CARD -->
                        <div class="billing-card">

                            <!-- HEADER -->
                            <div class="billing-header">
                                <h6>Billing Summary</h6>

                                <div class="invoice-due">
                                    <span>{{ $invoiceCount }} Invoices</span>
                                    <i class="fa fa-chevron-right"></i>
                                </div>
                            </div>

                            <!-- DIVIDER -->
                            <hr>

                            <!-- BALANCE -->
                            <p class="balance-label">Current Balance:</p>
                            <h4 class="balance-amount">
                                ${{ number_format($currentBalance, 2) }}
                            </h4>

                            <!-- BUTTON -->
                            <a href="{{ url('/new-invoice') }}">
                                <button class="invoice-btn">View Invoices</button>
                            </a>

                        </div>

                    </div>

                    <!-- RIGHT -->
                    <div class="col-md-8">

                        <div class="card-ui mb-3">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('orders') }}" class="text-decoration-none text-dark">
                                    <h6>Active Orders</h6>
                                </a>
                                <small>
                                    <a href="{{ route('orders') }}" class="text-decoration-none text-dark">
                                        View All Orders
                                    </a>
                                </small>
                            </div>

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Pickup → Drop-Off</th>
                                        <th>Status</th>
                                        <th>ETA</th>
                                        <th>Priority</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr>
                                            <td>#{{ $order->id }}</td>
                                            <td>{{ $order->pickupFacility->name ?? 'N/A' }} →
                                                {{ $order->dropoffFacility->name ?? 'N/A' }}</td>

                                            {{-- <td>

                                                @php
                                                    $status = (int) $order->status;
                                                @endphp

                                                <span
                                                    class="badge-status

                                                        @if ($status == 0) pending

                                                        @elseif(in_array($status, [1, 2, 3]))
                                                            picked

                                                        @elseif(in_array($status, [4, 5, 8, 9]))
                                                            transit

                                                        @elseif(in_array($status, [6, 7]))
                                                            completed

                                                        @else
                                                            default @endif
                                                    ">

                                                    @if ($status == 0)
                                                        Pending
                                                    @elseif($status == 1)
                                                        Assigned
                                                    @elseif($status == 2)
                                                        Arrived Pickup
                                                    @elseif($status == 3)
                                                        Picked Up
                                                    @elseif($status == 4)
                                                        In Transit
                                                    @elseif($status == 5)
                                                        Arrived Drop
                                                    @elseif($status == 6)
                                                        Delivered
                                                    @elseif($status == 7)
                                                        Completed
                                                    @elseif($status == 8)
                                                        Temperature Log
                                                    @elseif($status == 9)
                                                        Scheduled
                                                    @else
                                                        Unknown
                                                    @endif

                                                </span>

                                            </td> --}}

                                            <td>

                                                @php
                                                    $status = (int) $order->status;
                                                @endphp

                                                <span
                                                    class="badge-status

            @if ($status == 0) pending

            @elseif(in_array($status, [2, 11, 4]))
                picked

            @elseif(in_array($status, [5, 12]))
                transit

            @elseif(in_array($status, [6, 8]))
                completed

            @elseif($status == 7)
                cancelled

            @elseif($status == 9)
                scheduled

            @else
                default @endif
        ">

                                                    @if ($status == 0)
                                                        Pending
                                                    @elseif($status == 2)
                                                        Assigned
                                                    @elseif($status == 11)
                                                        Arrived Pickup
                                                    @elseif($status == 4)
                                                        Picked Up
                                                    @elseif($status == 5)
                                                        In Transit
                                                    @elseif($status == 12)
                                                        Arrived Drop
                                                    @elseif($status == 6)
                                                        Delivered
                                                    @elseif($status == 7)
                                                        Cancelled
                                                    @elseif($status == 8)
                                                        Completed
                                                    @elseif($status == 9)
                                                        Scheduled
                                                    @else
                                                        Unknown
                                                    @endif

                                                </span>

                                            </td>

                                            <td>{{ \Carbon\Carbon::parse($order->eta)->format('H:i') }}</td>
                                            <td>{{ $order->priority ?? 'STAT' }}</td>

                                            <td>
                                                <a href="{{ route('order-detail', $order->id) }}?tab=track-log"
                                                    class="text-decoration-none">
                                                    <button class="track-btn">Track</button>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- BOTTOM -->
                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="custom-card">

                                    <!-- HEADER -->
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="card-title">Recent Deliveries</h6>


                                    </div>

                                    <!-- LIST -->
                                    @forelse($recentDeliveries as $delivery)
                                        <div class="delivery-row">
                                            <div class="left">
                                                <div class="icon-box blue">
                                                    <i class="fa fa-hospital"></i>
                                                </div>

                                                <span class="text">
                                                    {{ $delivery->contact_name ?? 'N/A' }}
                                                    - {{ $delivery->pickup_department ?? '' }}
                                                </span>
                                            </div>

                                            <a href="{{ url('/order-detail/' . $delivery->id) }}?tab=track-log">
                                                <button class="track-btn">
                                                    Track
                                                </button>
                                            </a>
                                        </div>

                                    @empty
                                        <p class="text-muted">No recent deliveries found</p>
                                    @endforelse

                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="card-ui">

                                    <div class="d-flex justify-content-between align-items-center mb-2">

                                        <h6 class="mb-0">
                                            <a href="{{ route('facilities-list') }}" class="text-decoration-none text-dark">
                                                Quick Links: <span class="text-muted">Saved Facilities</span>
                                            </a>
                                        </h6>

                                        <a href="{{ route('facilities-list') }}">
                                            <i class="fa fa-chevron-right text-muted"></i>
                                        </a>
                                    </div>

                                    @forelse($facilities as $facility)
                                        <div class="list-item custom-row">

                                            <div class="d-flex align-items-center gap-2">

                                                <div class="icon-box {{ $facility->type == 'pickup' ? 'blue' : 'yellow' }}">
                                                    @if ($facility->type == 'pickup')
                                                        <i class="fa fa-hospital"></i>
                                                    @else
                                                        <i class="fa fa-box"></i>
                                                    @endif
                                                </div>

                                                <span class="item-text">{{ $facility->name }}</span>
                                            </div>

                                            {{-- <i class="fa fa-chevron-right text-muted"></i> --}}

                                        </div>
                                    @empty
                                        <p class="text-muted">No facilities found</p>
                                    @endforelse

                                </div>
                            </div>

                        </div>

                    </div>

                </div>
            @endif
        @endauth

        @auth
            {{-- @if (auth()->user()->role == 'admin') --}}
            @if (!$isCustomerDashboard)
                <h5 class="title">Live Operations</h5>

                <!-- TOP STATS -->
                {{-- <div class="row g-3 mb-3">

                    <div class="col-20">
                        <a href="{{ route('orders') }}" class="text-decoration-none">
                            <div class="stat-card">
                                <div class="stat-title">Active Orders</div>
                                <div class="stat-value">{{ $activeOrders ?? 24 }}</div>
                                <div class="stat-change">+2 this hour</div>
                            </div>
                        </a>
                    </div>

                    <div class="col-20">
                        <a href="{{ route('orders') }}" class="text-decoration-none">
                            <div class="stat-card">
                                <div class="stat-title">STAT Orders</div>
                                <div class="stat-value">{{ $statOrders ?? 5 }}</div>
                                <div class="stat-change">-1 this hour</div>
                            </div>
                        </a>
                    </div>

                    <div class="col-20">
                        <a href="{{ route('orders') }}" class="text-decoration-none">
                            <div class="stat-card">
                                <div class="stat-title">Delayed Orders</div>
                                <div class="stat-value">{{ $delayedOrders ?? 3 }}</div>
                                <div class="stat-change">+11 this hour</div>
                            </div>
                        </a>
                    </div>

                    <div class="col-20">
                        <a href="{{ route('orders') }}" class="text-decoration-none">
                            <div class="stat-card">
                                <div class="stat-title">Drivers On Road</div>
                                <div class="stat-value">{{ $activeDrivers ?? 18 }}</div>
                                <div class="stat-change">+3 this hour</div>
                            </div>
                        </a>
                    </div>

                    <div class="col-20">
                        <div class="stat-card">
                            <div class="stat-title">SLA % Today</div>
                            <div class="stat-value">{{ $sla }}</div>
                            <div class="stat-change">+1.9%</div>
                        </div>
                    </div>

                </div> --}}

                <div class="row g-3 mb-3 stat-row">

                    <!-- Active Orders -->
                    <div class="col">
                        <a href="{{ route('orders') }}" class="text-decoration-none">
                            <div class="stat-card">
                                <div class="stat-header">
                                    <div class="stat-icon blue"><i class="fa fa-box"></i></div>
                                    <div class="stat-title">Active Orders</div>
                                    <div class="stat-value">
                                        {{-- {{ $activeOrders ?? 24 }} --}}
                                        {{ \App\Models\Order::whereIn('status', [0, 1, 2, 3, 4, 5, 6])->count() }}
                                    </div>
                                </div>
                                <hr>
                                <div class="stat-change positive">
                                    <i class="fa fa-clock"></i>
                                    +{{ \App\Models\Order::whereIn('status', [0, 1, 2, 3, 4, 5, 6])->where('created_at', '>=', now()->subHour())->count() }}
                                    this hour
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- STAT Orders -->
                    <div class="col">
                        <a href="{{ route('orders') }}" class="text-decoration-none">
                            <div class="stat-card">
                                <div class="stat-header">
                                    <div class="stat-icon red"><i class="fa fa-bolt"></i></div>
                                    <div class="stat-title">STAT Orders</div>
                                    <div class="stat-value text-danger">
                                        {{-- {{ $statOrders ?? 5 }} --}}
                                        {{ \App\Models\Order::where('delivery_option_id', 1)->count() }}
                                    </div>
                                </div>
                                <hr>
                                <div class="stat-change negative">
                                    <i class="fa fa-arrow-down"></i>
                                    {{ \App\Models\Order::where('delivery_option_id', 1)->where('created_at', '>=', now()->subHour())->count() }}
                                    this hour
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Delayed Orders -->
                    <div class="col">
                        <a href="{{ route('orders') }}" class="text-decoration-none">
                            <div class="stat-card">
                                <div class="stat-header">
                                    <div class="stat-icon orange"><i class="fa fa-clock"></i></div>
                                    <div class="stat-title">Delayed Orders</div>
                                    <div class="stat-value text-warning">
                                        {{-- {{ $delayedOrders ?? 3 }} --}}
                                        {{ \App\Models\Order::whereIn('status', [4, 5])->count() }}
                                    </div>
                                </div>
                                <hr>
                                <div class="stat-change positive">
                                    <i class="fa fa-arrow-up"></i>
                                    {{-- +11 this hour --}}
                                    +{{ \App\Models\Order::whereIn('status', [4, 5])->where('updated_at', '>=', now()->subHour())->count() }}
                                    this hour
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Drivers -->
                    <div class="col">
                        <a href="{{ route('orders') }}" class="text-decoration-none">
                            <div class="stat-card">
                                <div class="stat-header">
                                    <div class="stat-icon green"><i class="fa fa-truck"></i></div>
                                    <div class="stat-title">Drivers On Road</div>
                                    <div class="stat-value text-success">
                                        {{-- {{ $activeDrivers ?? 18 }} --}}
                                        {{ \App\Models\Driver::where('available_status', 1)->count() }}
                                    </div>
                                </div>
                                <hr>
                                <div class="stat-change positive">
                                    <i class="fa fa-arrow-up"></i>
                                    +{{ \App\Models\Driver::where('available_status', 1)->where('updated_at', '>=', now()->subHour())->count() }}
                                    this hour
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- SLA -->
                    <div class="col">
                        <div class="stat-card">
                            <div class="stat-header">
                                <div class="stat-icon dark"><i class="fa fa-chart-line"></i></div>
                                <div class="stat-title">SLA % Today</div>
                                <div class="trend-icon">
                                    <i class="fa fa-arrow-trend-up"></i>
                                </div>
                                <div class="stat-value text-success">{{ $sla }}</div>
                            </div>
                            <hr>
                            <div class="stat-change positive">
                                <i class="fa fa-arrow-up"></i> {{ $sla }}
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row g-3">

                    <!-- LEFT SIDE -->
                    <div class="col-md-8">

                        <!-- ALERTS -->

                        {{-- <div class="alert-card mb-3">

                            <!-- HEADER -->
                            <div class="alert-header">
                                <h6>Critical Alerts</h6>
                            </div>

                            <!-- ITEM 1 -->
                            <div class="alert-row">
                                <div class="left">
                                    <div class="icon red"><i class="fa fa-exclamation"></i></div>
                                    <div>
                                        <div class="title">Delayed Pickup</div>
                                    </div>
                                </div>

                                <div class="middle ">#ORD-20260217-0001</div>

                                <div class="right">
                                    <span>1 min ago</span>
                                    <i class="fa fa-chevron-right"></i>
                                </div>
                            </div>

                            <!-- ITEM 2 -->
                            <div class="alert-row">
                                <div class="left">
                                    <div class="icon yellow"><i class="fa fa-exclamation"></i></div>
                                    <div>
                                        <div class="title">Driver Not Moving</div>
                                    </div>
                                </div>

                                <div class="middle ">#ORD-20260217-0002 inactive 28 mins.</div>

                                <div class="right">
                                    <span>1 hour ago</span>
                                    <i class="fa fa-chevron-right"></i>
                                </div>
                            </div>

                            <!-- ITEM 3 -->
                            <div class="alert-row">
                                <div class="left">
                                    <div class="icon orange"><i class="fa fa-thermometer-half"></i></div>
                                    <div>
                                        <div class="title">Temperature Alert</div>
                                    </div>
                                </div>

                                <div class="middle ">#ORD-20260217-0003 rising temp in cooler</div>

                                <div class="right">
                                    <span>3 hour ago</span>
                                    <i class="fa fa-chevron-right"></i>
                                </div>
                            </div>

                            <!-- ITEM 4 -->
                            <div class="alert-row">
                                <div class="left">
                                    <div class="icon danger"><i class="fa fa-times"></i></div>
                                    <div>
                                        <div class="title">Failed Delivery</div>
                                    </div>
                                </div>

                                <div class="middle ">#ORD-20260217-0004 Attempt failed</div>

                                <div class="right">
                                    <span>22 mins ago</span>
                                    <i class="fa fa-chevron-right"></i>
                                </div>
                            </div>

                            <!-- ITEM 5 -->
                            <div class="alert-row">
                                <div class="left">
                                    <div class="icon gray"><i class="fa fa-user"></i></div>
                                    <div>
                                        <div class="title">Unassigned Orders</div>
                                    </div>
                                </div>

                                <div class="middle ">#ORD-20260217-0005 assigned 20 minutes ago</div>

                                <div class="right">
                                    <span>20 mins ago</span>
                                    <i class="fa fa-chevron-right"></i>
                                </div>
                            </div>

                            <!-- FOOTER -->
                            <div class="alert-footer">
                                <a href="#">View All Orders ›</a>
                            </div>

                        </div> --}}

                        <div class="alert-card mb-3">

                            <!-- HEADER -->
                            <div class="alert-header">
                                <h6>Critical Alerts</h6>
                            </div>

                            @forelse($alerts as $alert)
                                <div class="alert-row">

                                    <!-- LEFT -->
                                    <div class="left">
                                        <div
                                            class="icon 
                                                @if ($alert->type == 'temp') orange
                                                @elseif($alert->type == 'warning') yellow
                                                @elseif($alert->type == 'danger') red
                                                @else gray @endif
                                            ">
                                            @if ($alert->type == 'temp')
                                                <i class="fa fa-thermometer-half"></i>
                                            @elseif($alert->type == 'warning')
                                                <i class="fa fa-exclamation"></i>
                                            @elseif($alert->type == 'danger')
                                                <i class="fa fa-times"></i>
                                            @else
                                                <i class="fa fa-bell"></i>
                                            @endif
                                        </div>

                                        <div>
                                            <div class="title">{{ $alert->title }}</div>
                                        </div>
                                    </div>

                                    <!-- MIDDLE -->
                                    <div class="middle">
                                        #{{ $alert->order->order_number ?? 'N/A' }}
                                        {{ $alert->message }}
                                    </div>

                                    <!-- RIGHT -->
                                    <div class="right">
                                        <span>{{ $alert->created_at->diffForHumans() }}</span>
                                        <a href="{{ url('orders/' . $alert->order_id) }}">
                                            <i class="fa fa-chevron-right"></i>
                                        </a>
                                    </div>

                                </div>
                            @empty
                                <p class="text-muted p-3">No critical alerts</p>
                            @endforelse

                            <!-- FOOTER -->
                            {{-- <div class="alert-footer">
                                <a href="#">View All Alerts ›</a>
                            </div> --}}

                        </div>

                        <!-- LIVE ORDERS -->
                        <div class="card-ui">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('orders') }}" class="blue-text text-decoration-none">
                                    <h6>Live Orders</h6>
                                </a>

                            </div>

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Client</th>
                                        <th>Pickup → Drop</th>
                                        <th>Driver</th>
                                        <th>Status</th>
                                        <th>ETA</th>
                                        <th>SLA Risk</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr>
                                            <td>#{{ $order->id }}</td>
                                            <td>{{ optional($order->user)->first_name ?? 'N/A' }}</td>
                                            <td>{{ $order->pickupFacility->name ?? 'N/A' }} →
                                                {{ $order->dropoffFacility->name ?? 'N/A' }}</td>
                                            <td>{{ optional($order->driver)->first_name ?? 'N/A' }}</td>

                                            {{-- <td>
                                                @php
                                                    $statusClass = match ($order->status) {
                                                        0 => 'pending', // Pending
                                                        1 => 'transit', // Driver Assigned
                                                        2 => 'transit', // Arrived Pickup
                                                        3 => 'transit', // Picked Up
                                                        4 => 'transit', // In Transit
                                                        5 => 'transit', // Arrived Drop
                                                        6 => 'success', // Delivered
                                                        7 => 'success', // Completed
                                                        8 => 'warning', // Temperature Log
                                                        9 => 'pending', // Scheduled
                                                        10 => 'delayed', // Cancelled
                                                        default => 'transit',
                                                    };

                                                    $statusText = match ($order->status) {
                                                        0 => 'Pending',
                                                        1 => 'Driver Assigned',
                                                        2 => 'Arrived Pickup',
                                                        3 => 'Picked Up',
                                                        4 => 'In Transit',
                                                        5 => 'Arrived Drop',
                                                        6 => 'Delivered',
                                                        7 => 'Completed',
                                                        8 => 'Temperature Log',
                                                        9 => 'Scheduled',
                                                        10 => 'Cancelled',
                                                        default => 'Unknown',
                                                    };
                                                @endphp

                                                <span class="badge-status {{ $statusClass }}">
                                                    {{ $statusText }}
                                                </span>
                                            </td> --}}

                                            <td>

                                                @php

                                                    $statusClass = match ($order->status) {
                                                        0 => 'pending', // Pending

                                                        2 => 'picked', // Assigned

                                                        11 => 'picked', // Arrived Pickup

                                                        4 => 'picked', // Picked Up

                                                        5 => 'transit', // In Transit

                                                        12 => 'transit', // Arrived Drop

                                                        6 => 'success', // Delivered

                                                        8 => 'success', // Completed

                                                        7 => 'delayed', // Cancelled

                                                        9 => 'scheduled', // Scheduled

                                                        default => 'default',
                                                    };

                                                    $statusText = match ($order->status) {
                                                        0 => 'Pending',

                                                        2 => 'Assigned',

                                                        11 => 'Arrived Pickup',

                                                        4 => 'Picked Up',

                                                        5 => 'In Transit',

                                                        12 => 'Arrived Drop',

                                                        6 => 'Delivered',

                                                        8 => 'Completed',

                                                        7 => 'Cancelled',

                                                        9 => 'Scheduled',

                                                        default => 'Unknown',
                                                    };

                                                @endphp

                                                <span class="badge-status {{ $statusClass }}">

                                                    {{ $statusText }}

                                                </span>

                                            </td>

                                            <td>{{ \Carbon\Carbon::parse($order->delivery_datetime)->format('H:i') }}</td>

                                            <td>
                                                <span class="badge-status risk">Risk</span>
                                            </td>

                                            <td>
                                                <a href="{{ route('order-detail', $order->id) }}?tab=track-log"
                                                    class="text-decoration-none">
                                                    <button class="track-btn">Track</button>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>

                            <a href="{{ route('orders') }}" class="blue-text text-decoration-none">
                                View All Orders
                            </a>

                        </div>

                    </div>

                    <!-- RIGHT SIDE -->
                    <div class="col-md-4">

                        <!-- DRIVER OVERVIEW -->
                        <div class="driver-card mb-3">

                            <!-- HEADER -->
                            <a href="{{ route('drivers') }}" class="text-decoration-none text-dark">
                                <div class="driver-header">
                                    <i class="fa fa-users"></i>
                                    <span>Drivers Overview</span>
                                </div>
                            </a>

                            <!-- STATS -->
                            <div class="driver-stats">
                                <div class="stat-box">
                                    <div class="value">{{ $totalDrivers ?? 24 }}</div>
                                    <small>Total Drivers</small>
                                </div>

                                <div class="stat-box">
                                    <div class="value">{{ $activeDrivers ?? 18 }}</div>
                                    <small>Active Drivers</small>
                                </div>

                                <div class="stat-box">
                                    <div class="value">{{ $offlineDrivers ?? 6 }}</div>
                                    <small>Offline Drivers</small>
                                </div>

                                <div class="stat-box">
                                    <div class="value">{{ $driverIssues ?? 4 }}</div>
                                    <small>Drivers Issues</small>
                                </div>
                            </div>
                            <hr>

                            <!-- BUTTON -->
                            <a href="{{ route('drivers') }}" class="text-decoration-none">
                                <div class="manage-btn">
                                    Manage Drivers <i class="fa fa-chevron-right"></i>
                                </div>
                            </a>

                        </div>

                        <!-- REVENUE SUMMARY -->
                        <div class="custom-card mb-3">

                            <div class="card-header">
                                <i class="fa fa-wallet"></i>
                                <span>Revenue Summary</span>
                            </div>

                            <div class="row-item">
                                <span>Today Revenue</span>
                                <b>{{ config('currency.symbol') }}{{ $todayRevenue ?? 1420 }}</b>
                            </div>

                            <div class="row-item">
                                <span>This Week Revenue</span>
                                <b>{{ config('currency.symbol') }}{{ $weekRevenue ?? 7580 }}</b>
                            </div>

                            <div class="row-item">
                                <span>Pending Payout</span>
                                <b>{{ config('currency.symbol') }}{{ $pendingPayout ?? 1940 }}</b>
                            </div>

                            <a href="{{ route('admin-earning') }}" style="text-decoration: none !important;">
                                <div class="soft-btn text-decoration-none">View Earnings ›</div>
                            </a>

                        </div>


                        <!-- ORDER TYPE BREAKDOWN -->
                        <div class="custom-card">

                            <div class="card-header">
                                <i class="fa fa-chart-pie"></i>
                                <span>Order Type Breakdown</span>
                            </div>

                            <div class="order-type">

                                <!-- LEFT TEXT -->
                                <div class="order-list">
                                    <p><span class="dot stat"></span> STAT <b>25%</b></p>
                                    <p><span class="dot scheduled"></span> Scheduled <b>55%</b></p>
                                    <p><span class="dot routed"></span> Routed <b>20%</b></p>

                                    <a href="{{ route('reports') }}" class="report-link">
                                        <i class="fa fa-chart-bar"></i> View Reports ›
                                    </a>
                                </div>

                                <!-- RIGHT DONUT -->
                                <div class="donut"></div>

                            </div>

                        </div>

                    </div>
            @endif
        @endauth

    </div>
@endsection

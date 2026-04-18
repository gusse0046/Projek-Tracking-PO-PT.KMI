@extends('layouts.app')

@section('title', 'Admin Dashboard - PO Tracking System')

@section('content')
<div class="container-fluid dashboard-container">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h2 class="dashboard-title">
                <i class="bi bi-shield-check"></i> Admin Dashboard
            </h2>
            <p class="text-muted mb-0">Overview of all purchase orders across buyers</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card stat-card-total">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-clipboard-data"></i>
                    </div>
                    <div class="stat-content">
                        <h6 class="stat-label">Total POs</h6>
                        <h3 class="stat-value">{{ $stats['total'] }}</h3>
                        <small class="stat-sub">All buyers</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card stat-card-production">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-gear-fill"></i>
                    </div>
                    <div class="stat-content">
                        <h6 class="stat-label">In Production</h6>
                        <h3 class="stat-value">{{ $stats['in_production'] }}</h3>
                        <small class="stat-sub">{{ $stats['total'] > 0 ? round(($stats['in_production'] / $stats['total']) * 100, 1) : 0 }}%</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card stat-card-warehouse">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="stat-content">
                        <h6 class="stat-label">In Warehouse</h6>
                        <h3 class="stat-value">{{ $stats['in_warehouse'] }}</h3>
                        <small class="stat-sub">{{ $stats['total'] > 0 ? round(($stats['in_warehouse'] / $stats['total']) * 100, 1) : 0 }}%</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card stat-card stat-card-shipped">
                <div class="card-body">
                    <div class="stat-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <div class="stat-content">
                        <h6 class="stat-label">Shipped</h6>
                        <h3 class="stat-value">{{ $stats['shipped'] }}</h3>
                        <small class="stat-sub">{{ $stats['total'] > 0 ? round(($stats['shipped'] / $stats['total']) * 100, 1) : 0 }}%</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="search" class="form-label fw-semibold">
                        <i class="bi bi-search"></i> Search PO Number
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" 
                               class="form-control" 
                               id="search" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Enter PO number...">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="buyer_code" class="form-label fw-semibold">
                        <i class="bi bi-person"></i> Select Buyer
                    </label>
                    <select class="form-select" id="buyer_code" name="buyer_code">
                        <option value="">All Buyers</option>
                        @foreach($buyers as $b)
                            <option value="{{ $b->buyer_code }}" {{ request('buyer_code') == $b->buyer_code ? 'selected' : '' }}>
                                {{ $b->buyer_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label fw-semibold">
                        <i class="bi bi-funnel"></i> Filter Status
                    </label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Status</option>
                        <option value="IN_PRODUCTION" {{ request('status') == 'IN_PRODUCTION' ? 'selected' : '' }}>In Production</option>
                        <option value="IN_WAREHOUSE" {{ request('status') == 'IN_WAREHOUSE' ? 'selected' : '' }}>In Warehouse</option>
                        <option value="SHIPPED" {{ request('status') == 'SHIPPED' ? 'selected' : '' }}>Shipped</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-filter-apply w-100">
                        <i class="bi bi-funnel-fill"></i> Apply Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('dashboard') }}" class="btn btn-filter-clear w-100">
                        <i class="bi bi-x-circle"></i> Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Buyers Accordion -->
    <div class="card table-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-people"></i> Purchase Orders by Buyer
                </h5>
                <span class="buyer-count-badge">
                    {{ $purchaseOrders->count() }} {{ $purchaseOrders->count() == 1 ? 'buyer' : 'buyers' }}
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            @if($purchaseOrders->count() > 0)
                <div class="accordion accordion-flush" id="buyersAccordion">
                    @foreach($purchaseOrders as $buyerCode => $data)
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed buyer-accordion-btn" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#collapse-{{ $buyerCode }}">
                                <div class="d-flex justify-content-between align-items-center w-100 pe-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="buyer-avatar">
                                            <i class="bi bi-person-circle"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 buyer-name">{{ $data['buyer']->buyer_name }}</h6>
                                            <small class="text-muted">{{ $buyerCode }}</small>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center buyer-stats gap-3">
                                        <div class="stat-item-mini">
                                            <small>Total POs</small>
                                            <div class="stat-total fw-bold">{{ $data['total_pos'] }}</div>
                                        </div>
                                        <div class="status-mini d-flex gap-1">
                                            @if($data['in_production'] > 0)
                                                <span class="mini-badge production" title="In Production">
                                                    <i class="bi bi-gear-fill"></i> {{ $data['in_production'] }}
                                                </span>
                                            @endif
                                            @if($data['in_warehouse'] > 0)
                                                <span class="mini-badge warehouse" title="In Warehouse">
                                                    <i class="bi bi-box-seam"></i> {{ $data['in_warehouse'] }}
                                                </span>
                                            @endif
                                            @if($data['shipped'] > 0)
                                                <span class="mini-badge shipped" title="Shipped">
                                                    <i class="bi bi-truck"></i> {{ $data['shipped'] }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </button>
                        </h2>
                        <div id="collapse-{{ $buyerCode }}" 
                             class="accordion-collapse collapse" 
                             data-bs-parent="#buyersAccordion">
                            <div class="accordion-body p-0">
                                <div class="po-list-container">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;"></th>
                                                <th class="px-3">PO Number</th>
                                                <th class="text-center">Total Items</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-end">Net Value</th>
                                                <th class="text-center" style="width: 200px;">Progress</th>
                                                <th class="text-center" style="width: 160px;">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($data['pos'] as $po)
                                            <!-- Main PO Row -->
                                            <tr class="po-main-row" 
                                                data-bs-toggle="collapse" 
                                                data-bs-target="#items-{{ $po->id }}" 
                                                aria-expanded="false">
                                                <td class="text-center">
                                                    <button class="btn btn-expand" type="button">
                                                        <i class="bi bi-chevron-down"></i>
                                                    </button>
                                                </td>
                                                <td class="px-3">
                                                    <span class="po-number">{{ $po->po_number }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info">{{ $po->itemDetails->count() }} items</span>
                                                </td>
                                                <td class="text-center">
                                                    <strong>{{ number_format($po->total_item_details_qty) }}</strong>
                                                </td>
                                                <td class="text-end">
                                                    <strong class="net-value">${{ number_format($po->total_value, 2) }}</strong>
                                                </td>
                                                <td class="text-center">
                                                    <div class="progress-column">
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar bg-success" 
                                                                 role="progressbar" 
                                                                 style="width: {{ $po->overall_completion_percentage }}%"
                                                                 aria-valuenow="{{ $po->overall_completion_percentage }}" 
                                                                 aria-valuemin="0" 
                                                                 aria-valuemax="100">
                                                                <strong>{{ $po->overall_completion_percentage }}%</strong>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" 
                                                            class="btn-status btn-status-{{ strtolower(str_replace('_', '-', $po->status)) }}"
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#trackingModal"
                                                            data-po-number="{{ $po->po_number }}"
                                                            data-po-id="{{ $po->id }}"
                                                            data-buyer="{{ $data['buyer']->buyer_name }}"
                                                            data-status="{{ $po->status }}"
                                                            data-created="{{ $po->created_at->format('d M Y, H:i') }}"
                                                            onclick="event.stopPropagation();">
                                                        {{ $po->status_name }}
                                                    </button>
                                                </td>
                                            </tr>
                                            <!-- Expandable Items Row -->
                                            <tr class="items-row">
                                                <td colspan="7" class="p-0">
                                                    <div class="collapse" id="items-{{ $po->id }}">
                                                        <div class="items-container">
                                                            <div class="items-header">
                                                                <i class="bi bi-box-seam"></i> Item Details ({{ $po->po_number }})
                                                                <span class="items-completion-badge ms-2">
                                                                    <i class="bi bi-check-circle"></i> Completed: {{ $po->total_item_details_shipped }} / {{ $po->total_item_details_qty }}
                                                                </span>
                                                            </div>
                                                            <div class="items-content">
                                                                <table class="table table-sm items-table mb-0">
                                                                    <thead>
                                                                        <tr>
                                                                            <th style="width: 50px;"></th>
                                                                            <th style="width: 200px;">Item Code</th>
                                                                            <th>Description</th>
                                                                            <th class="text-center" style="width: 120px;">Total Qty</th>
                                                                            <th class="text-center" style="width: 120px;">In Production</th>
                                                                            <th class="text-center" style="width: 120px;">In Warehouse</th>
                                                                            <th class="text-center" style="width: 120px;">Shipped</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @forelse($po->itemDetails as $index => $item)
                                                                        <tr>
                                                                            <td class="text-center">
                                                                                <i class="bi bi-box"></i>
                                                                            </td>
                                                                            <td>
                                                                                <code class="item-code">{{ $item->item_code }}</code>
                                                                            </td>
                                                                            <td>{{ $item->description }}</td>
                                                                            <td class="text-center">
                                                                                <div class="qty-badge qty-badge-total">
                                                                                    <i class="bi bi-clipboard-data"></i>
                                                                                    <strong>{{ number_format($item->qty) }}</strong>
                                                                                </div>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <div class="qty-badge qty-badge-production">
                                                                                    <i class="bi bi-gear-fill"></i>
                                                                                    <strong>{{ number_format($item->qty_in_production) }}</strong>
                                                                                </div>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <div class="qty-badge qty-badge-warehouse">
                                                                                    <i class="bi bi-box-seam"></i>
                                                                                    <strong>{{ number_format($item->qty_in_warehouse) }}</strong>
                                                                                </div>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <div class="qty-badge qty-badge-shipped">
                                                                                    <i class="bi bi-truck"></i>
                                                                                    <strong>{{ number_format($item->qty_shipped) }}</strong>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                        @empty
                                                                        <tr>
                                                                            <td colspan="7" class="text-center py-4 text-muted">
                                                                                <i class="bi bi-inbox"></i> No item details available
                                                                            </td>
                                                                        </tr>
                                                                        @endforelse
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5 empty-state">
                    <i class="bi bi-inbox"></i>
                    <p class="text-muted mt-3 mb-0">No purchase orders found</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Tracking Modal -->
<div class="modal fade" id="trackingModal" tabindex="-1" aria-labelledby="trackingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content tracking-modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="trackingModalLabel">
                        <i class="bi bi-geo-alt-fill"></i> Order Tracking
                    </h5>
                    <p class="modal-subtitle mb-0">
                        PO: <strong id="modalPoNumber"></strong> | <span id="modalBuyer"></span>
                    </p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Order Placed -->
                <div class="tracking-step completed" id="step-order">
                    <div class="step-icon">
                        <i class="bi bi-cart-check-fill"></i>
                    </div>
                    <div class="step-content">
                        <div class="step-title">Order Placed</div>
                        <div class="step-description">Your purchase order has been received and confirmed</div>
                        <div class="step-date" id="orderDate">-</div>
                    </div>
                    <div class="step-status">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>

                <!-- In Production -->
                <div class="tracking-step" id="step-production">
                    <div class="step-icon">
                        <i class="bi bi-gear-fill"></i>
                    </div>
                    <div class="step-content">
                        <div class="step-title">In Production</div>
                        <div class="step-description">Items are being manufactured</div>
                        <div class="step-date">Pending</div>
                    </div>
                    <div class="step-status">
                        <i class="bi bi-circle"></i>
                    </div>
                </div>

                <!-- In Warehouse -->
                <div class="tracking-step" id="step-warehouse">
                    <div class="step-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="step-content">
                        <div class="step-title">In Warehouse</div>
                        <div class="step-description">Items are stored in our facility</div>
                        <div class="step-date">Pending</div>
                    </div>
                    <div class="step-status">
                        <i class="bi bi-circle"></i>
                    </div>
                </div>

                <!-- Shipped -->
                <div class="tracking-step" id="step-shipped">
                    <div class="step-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <div class="step-content">
                        <div class="step-title">Shipped</div>
                        <div class="step-description">Order is on its way to you</div>
                        <div class="step-date">Pending</div>
                    </div>
                    <div class="step-status">
                        <i class="bi bi-circle"></i>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i> Close
                </button>
                <a href="#" id="viewDetailBtn" class="btn btn-primary">
                    <i class="bi bi-eye"></i> View Details
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Dashboard Container */
    .dashboard-container {
        padding: 1.5rem;
        max-width: 100%;
    }

    /* Dashboard Title */
    .dashboard-title {
        color: var(--dark-green);
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .dashboard-title i {
        color: var(--secondary-green);
    }

    /* Statistics Cards */
    .stat-card {
        border: none;
        border-radius: 16px;
        background: white;
        box-shadow: 0 4px 15px rgba(45, 122, 79, 0.08);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(45, 122, 79, 0.15);
    }

    .stat-card .card-body {
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        flex-shrink: 0;
    }

    .stat-content {
        flex: 1;
    }

    .stat-label {
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
        margin-bottom: 0.5rem;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0;
        line-height: 1;
    }

    .stat-sub {
        color: #6c757d;
        font-size: 0.8rem;
        display: block;
        margin-top: 0.25rem;
    }

    /* Stat Card Variants */
    .stat-card-total {
        border-left: 4px solid var(--primary-green);
    }

    .stat-card-total .stat-icon {
        background: linear-gradient(135deg, var(--very-light-green) 0%, #e8f5e9 100%);
        color: var(--primary-green);
    }

    .stat-card-total .stat-value {
        color: var(--primary-green);
    }

    .stat-card-production {
        border-left: 4px solid #f39c12;
    }

    .stat-card-production .stat-icon {
        background: linear-gradient(135deg, #fef3e8 0%, #fff5e6 100%);
        color: #e67e22;
    }

    .stat-card-production .stat-value {
        color: #e67e22;
    }

    .stat-card-warehouse {
        border-left: 4px solid #3498db;
    }

    .stat-card-warehouse .stat-icon {
        background: linear-gradient(135deg, #e8f4fd 0%, #e3f2fd 100%);
        color: #2980b9;
    }

    .stat-card-warehouse .stat-value {
        color: #2980b9;
    }

    .stat-card-shipped {
        border-left: 4px solid #2ecc71;
    }

    .stat-card-shipped .stat-icon {
        background: linear-gradient(135deg, #e8f8ef 0%, #e8f5e9 100%);
        color: #27ae60;
    }

    .stat-card-shipped .stat-value {
        color: #27ae60;
    }

    /* Filter Card */
    .filter-card {
        background: white;
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .filter-card .card-body {
        padding: 1.5rem;
    }

    .btn-filter-apply {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--secondary-green) 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        padding: 0.7rem 1rem;
        box-shadow: 0 4px 15px rgba(45, 122, 79, 0.25);
        transition: all 0.3s ease;
    }

    .btn-filter-apply:hover {
        opacity: 0.9;
        box-shadow: 0 6px 20px rgba(45, 122, 79, 0.35);
        color: white;
    }

    .btn-filter-clear {
        background: white;
        color: #6c757d;
        border: 2px solid #dee2e6;
        border-radius: 10px;
        font-weight: 600;
        padding: 0.65rem 1rem;
        transition: all 0.3s ease;
    }

    .btn-filter-clear:hover {
        background: #f8f9fa;
        border-color: #adb5bd;
    }

    /* Table Card */
    .table-card {
        background: white;
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .table-card .card-header {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
        color: white;
        padding: 1.25rem 1.5rem;
        border: none;
    }

    .table-card .card-header h5 {
        font-weight: 700;
        margin: 0;
    }

    .buyer-count-badge {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 0.5rem 1.2rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    /* Accordion */
    .accordion-item {
        border: none;
        border-bottom: 1px solid #e8f5eb;
    }

    .accordion-item:last-child {
        border-bottom: none;
    }

    .buyer-accordion-btn {
        background: white;
        border: none;
        padding: 1.5rem 1.5rem;
        transition: all 0.3s ease;
    }

    .buyer-accordion-btn:hover {
        background: #f8fdf9;
    }

    .buyer-accordion-btn:not(.collapsed) {
        background: linear-gradient(135deg, #e8f5eb 0%, #d4edda 100%);
        border-left: 5px solid var(--primary-green);
        box-shadow: inset 0 2px 8px rgba(45, 122, 79, 0.1);
    }

    .buyer-accordion-btn:focus {
        box-shadow: none;
    }

    .buyer-avatar i {
        font-size: 3rem;
        color: var(--primary-green);
    }

    .buyer-name {
        color: var(--dark-green);
        font-weight: 700;
        font-size: 1.15rem;
    }

    .buyer-stats {
        display: flex;
        align-items: center;
    }

    .stat-item-mini {
        text-align: center;
        min-width: 80px;
    }

    .stat-item-mini small {
        font-size: 0.7rem;
        color: #6c757d;
        text-transform: uppercase;
        display: block;
        margin-bottom: 0.25rem;
    }

    .stat-total {
        font-size: 1.1rem;
        color: var(--dark-green);
        font-weight: 700;
    }

    .mini-badge {
        padding: 0.3rem 0.6rem;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .mini-badge.production {
        background: #fef3e8;
        color: #e67e22;
    }

    .mini-badge.warehouse {
        background: #e8f4fd;
        color: #2980b9;
    }

    .mini-badge.shipped {
        background: #e8f8ef;
        color: #27ae60;
    }

    /* PO List Container */
    .po-list-container {
        background: white;
        border-radius: 0;
        overflow: hidden;
    }

    .po-list-container .table {
        margin-bottom: 0;
    }

    .po-list-container .table thead {
        background: #e8f5eb;
    }

    .po-list-container .table thead th {
        color: var(--dark-green);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        padding: 1rem;
        border: none;
    }

    .po-list-container .table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #e8f5eb;
    }

    /* PO Main Row */
    .po-main-row {
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .po-main-row:hover {
        background: #f8fdf9;
    }

    .po-main-row[aria-expanded="true"] {
        background: #e8f5eb;
    }

    .po-main-row[aria-expanded="true"] .btn-expand i {
        transform: rotate(180deg);
    }

    .btn-expand {
        background: none;
        border: none;
        color: var(--primary-green);
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .btn-expand:hover {
        background: #d4edda;
    }

    .btn-expand i {
        transition: transform 0.3s ease;
        font-size: 1rem;
        font-weight: bold;
    }

    .po-number {
        font-weight: 700;
        color: var(--dark-green);
        font-size: 0.95rem;
    }

    .net-value {
        color: var(--primary-green);
        font-weight: 700;
    }

    .progress-column .progress {
        border-radius: 10px;
        background: #e9ecef;
    }

    .progress-column .progress-bar {
        font-weight: 600;
        font-size: 0.75rem;
    }

    /* Items Container */
    .items-row > td {
        padding: 0 !important;
        border: none !important;
    }

    .items-container {
        background: linear-gradient(135deg, #f8fdf9 0%, #e8f5eb 100%);
        margin: 0 1rem 1rem 1rem;
        border-radius: 12px;
        border: 2px solid #c8e6cc;
        overflow: hidden;
    }

    .items-header {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--secondary-green) 100%);
        color: white;
        padding: 1rem 1.5rem;
        font-weight: 600;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .items-header i {
        margin-right: 0.5rem;
    }

    .items-completion-badge {
        background: rgba(255, 255, 255, 0.2);
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .items-content {
        background: white;
    }

    .items-table {
        background: white;
        margin: 0;
    }

    .items-table thead {
        background: #e8f5eb;
    }

    .items-table thead th {
        color: var(--dark-green);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.7rem;
        padding: 0.85rem 1rem;
        border: none;
    }

    .items-table tbody td {
        padding: 1rem;
        border-bottom: 1px solid #e8f5eb;
        font-size: 0.85rem;
        vertical-align: middle;
    }

    .items-table tbody tr:last-child td {
        border-bottom: none;
    }

    .items-table tbody tr:hover {
        background: #f8fdf9;
    }

    .item-code {
        background: linear-gradient(135deg, #e8f5eb 0%, #d4edda 100%);
        color: var(--primary-green);
        padding: 0.5rem 0.9rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.8rem;
        display: inline-block;
        border: 1px solid #c8e6cc;
    }

    /* Quantity Badges */
    .qty-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        border: 2px solid;
        transition: all 0.3s ease;
    }

    .qty-badge i {
        font-size: 1rem;
    }

    .qty-badge-total {
        background: linear-gradient(135deg, #1a5632 0%, #2d7a4f 100%);
        color: white;
        border-color: #145228;
    }

    .qty-badge-production {
        background: linear-gradient(135deg, #fef3e8 0%, #fff5e6 100%);
        color: #e67e22;
        border-color: #f39c12;
    }

    .qty-badge-warehouse {
        background: linear-gradient(135deg, #e8f4fd 0%, #e3f2fd 100%);
        color: #2980b9;
        border-color: #3498db;
    }

    .qty-badge-shipped {
        background: linear-gradient(135deg, #e8f8ef 0%, #d4edda 100%);
        color: #27ae60;
        border-color: #2ecc71;
    }

    /* Status Buttons */
    .btn-status {
        display: inline-block;
        width: 140px;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        color: white;
    }

    .btn-status:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        color: white;
    }

    .btn-status-in-production {
        background: linear-gradient(135deg, #e67e22 0%, #f39c12 100%);
    }

    .btn-status-in-warehouse {
        background: linear-gradient(135deg, #2980b9 0%, #3498db 100%);
    }

    .btn-status-shipped {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
    }

    /* Empty State */
    .empty-state {
        opacity: 0.6;
    }

    .empty-state i {
        font-size: 4rem;
        color: #c8e6cc;
    }

    /* Tracking Modal */
    .tracking-modal-content {
        border: none;
        border-radius: 20px;
        overflow: hidden;
    }

    .tracking-modal-content .modal-header {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
        color: white;
        border: none;
        padding: 1.5rem;
    }

    .tracking-modal-content .modal-title {
        font-weight: 700;
        font-size: 1.25rem;
    }

    .modal-subtitle {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .tracking-modal-content .modal-body {
        padding: 2rem;
        background: #f8fdf9;
    }

    .tracking-step {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem;
        margin-bottom: 0.5rem;
        background: white;
        border-radius: 12px;
        border: 2px solid #e0e0e0;
        position: relative;
    }

    .tracking-step::before {
        content: '';
        position: absolute;
        left: 39px;
        top: 100%;
        width: 3px;
        height: 0.5rem;
        background: #e0e0e0;
    }

    .tracking-step:last-child::before {
        display: none;
    }

    .tracking-step.completed {
        border-color: #2ecc71;
        background: linear-gradient(135deg, #f0fff4 0%, #e8f5eb 100%);
    }

    .tracking-step.completed::before {
        background: #2ecc71;
    }

    .tracking-step.active {
        border-color: #f39c12;
        background: linear-gradient(135deg, #fffcf5 0%, #fef3e8 100%);
        box-shadow: 0 4px 15px rgba(243, 156, 18, 0.2);
    }

    .step-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        background: #e0e0e0;
        color: #999;
        flex-shrink: 0;
    }

    .tracking-step.completed .step-icon {
        background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        color: white;
    }

    .tracking-step.active .step-icon {
        background: linear-gradient(135deg, #e67e22 0%, #f39c12 100%);
        color: white;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(243, 156, 18, 0.4);
        }
        70% {
            box-shadow: 0 0 0 15px rgba(243, 156, 18, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(243, 156, 18, 0);
        }
    }

    .step-content {
        flex: 1;
    }

    .step-title {
        font-weight: 700;
        color: #999;
        margin-bottom: 0.25rem;
        font-size: 1rem;
    }

    .tracking-step.completed .step-title {
        color: var(--dark-green);
    }

    .tracking-step.active .step-title {
        color: #e67e22;
    }

    .step-description {
        color: #999;
        font-size: 0.85rem;
        margin-bottom: 0.25rem;
    }

    .tracking-step.completed .step-description,
    .tracking-step.active .step-description {
        color: #666;
    }

    .step-date {
        color: #bbb;
        font-size: 0.8rem;
    }

    .tracking-step.completed .step-date {
        color: var(--primary-green);
        font-weight: 600;
    }

    .tracking-step.active .step-date {
        color: #e67e22;
        font-weight: 600;
    }

    .step-status {
        font-size: 1.5rem;
        color: #e0e0e0;
    }

    .tracking-step.completed .step-status {
        color: #2ecc71;
    }

    .tracking-step.active .step-status {
        color: #f39c12;
    }

    .tracking-modal-content .modal-footer {
        border: none;
        padding: 1rem 2rem 1.5rem;
        background: #f8fdf9;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .buyer-stats {
            flex-direction: column;
            gap: 0.5rem !important;
            margin-right: 1rem;
        }

        .stat-item-mini {
            min-width: auto;
            text-align: left;
        }

        .status-mini {
            display: none !important;
        }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1rem;
        }

        .stat-card .card-body {
            padding: 1rem;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
        }

        .stat-value {
            font-size: 1.5rem;
        }

        .btn-status {
            width: 120px;
            font-size: 0.7rem;
            padding: 0.4rem 0.8rem;
        }

        .items-container {
            margin: 0 0.5rem 0.5rem 0.5rem;
        }

        .qty-badge {
            padding: 0.4rem 0.7rem;
            font-size: 0.75rem;
        }

        .qty-badge i {
            display: none;
        }

        .items-header {
            flex-direction: column;
            gap: 0.5rem;
            align-items: flex-start;
        }

        .items-completion-badge {
            font-size: 0.7rem;
            padding: 0.3rem 0.6rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle PO row expand/collapse
        document.querySelectorAll('.po-main-row').forEach(row => {
            row.addEventListener('click', function(e) {
                if (e.target.closest('.btn-status')) return;
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                this.setAttribute('aria-expanded', !isExpanded);
            });
        });

        // Tracking Modal
        const trackingModal = document.getElementById('trackingModal');
        if (trackingModal) {
            trackingModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const poNumber = button.getAttribute('data-po-number');
                const poId = button.getAttribute('data-po-id');
                const buyer = button.getAttribute('data-buyer');
                const status = button.getAttribute('data-status');
                const createdDate = button.getAttribute('data-created');
                
                document.getElementById('modalPoNumber').textContent = poNumber;
                document.getElementById('modalBuyer').textContent = 'Buyer: ' + buyer;
                document.getElementById('orderDate').textContent = createdDate;
                document.getElementById('viewDetailBtn').href = '/po/' + poId;
                
                // Reset all steps
                const steps = ['step-order', 'step-production', 'step-warehouse', 'step-shipped'];
                steps.forEach(stepId => {
                    const el = document.getElementById(stepId);
                    el.classList.remove('completed', 'active');
                    el.querySelector('.step-status i').className = 'bi bi-circle';
                });
                
                // Helper functions
                function markCompleted(stepId) {
                    const el = document.getElementById(stepId);
                    el.classList.add('completed');
                    el.querySelector('.step-status i').className = 'bi bi-check-circle-fill';
                }
                
                function markActive(stepId) {
                    const el = document.getElementById(stepId);
                    el.classList.add('active');
                    el.querySelector('.step-status i').className = 'bi bi-hourglass-split';
                }
                
                // Update based on status
                markCompleted('step-order');
                
                if (status === 'IN_PRODUCTION') {
                    markActive('step-production');
                } else if (status === 'IN_WAREHOUSE') {
                    markCompleted('step-production');
                    markActive('step-warehouse');
                } else if (status === 'SHIPPED') {
                    markCompleted('step-production');
                    markCompleted('step-warehouse');
                    markCompleted('step-shipped');
                }
            });
        }
    });
</script>
@endsection
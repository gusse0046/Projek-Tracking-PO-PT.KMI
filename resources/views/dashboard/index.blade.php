@extends('layouts.app')

@section('title', 'Dashboard - PO Tracking System')

@section('content')
<div class="container-fluid dashboard-container">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h2 class="dashboard-title">
                 Purchase Order Dashboard
            </h2>
            <p class="text-muted mb-0">Track and manage your purchase orders</p>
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
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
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
                    <label for="status" class="form-label fw-semibold">
                        <i class="bi bi-funnel"></i> Filter by Status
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

    <!-- PO Table with Expandable Items -->
    <div class="card table-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-list-ul"></i> Purchase Orders List
                </h5>
                @if(request('search') || request('status'))
                    <span class="filter-badge">
                        <i class="bi bi-funnel-fill"></i> Filtered Results
                    </span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" id="poTable">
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
                        @forelse($purchaseOrders as $po)
                        <!-- Main PO Row -->
                        <tr class="po-main-row" data-bs-toggle="collapse" data-bs-target="#items-{{ $po->id }}" aria-expanded="false">
                            <td class="text-center">
                                <button class="btn btn-expand" type="button">
                                    <i class="bi bi-chevron-down"></i>
                                </button>
                            </td>
                            <td class="px-3">
                                {{-- PO Number is now correctly showing BSTNK (Customer PO) --}}
                                <span class="po-number">{{ $po->po_number }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge" style="background: #F3F4F6; color: #1F2937;">{{ $po->itemDetails->count() }} items</span>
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
                                        <div class="progress-bar" 
                                             style="width: {{ $po->overall_completion_percentage }}%; background: #22C55E;"
                                             role="progressbar" 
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
                                        </div>
                                        <table class="table table-sm items-table mb-0">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px;">No</th>
                                                    <th style="width: 250px;">Item Code</th>
                                                    <th style="width: 150px;">SO Number</th>
                                                    <th>Description</th>
                                                    <th class="text-center" style="width: 120px;">Total Qty</th>
                                                    <th class="text-center" style="width: 120px;">In Production</th>
                                                    <th class="text-center" style="width: 120px;">In Warehouse</th>
                                                    <th class="text-center" style="width: 120px;">Shipped</th>
                                                    <th class="text-center" style="width: 180px;">Progress</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($po->itemDetails as $itemIndex => $item)
                                                <tr>
                                                    <td class="text-center">
                                                        <span class="badge" style="background: #F3F4F6; color: #1F2937;">{{ $itemIndex + 1 }}</span>
                                                    </td>
                                                    <td><code class="item-code">{{ $item->item_code }}</code></td>
                                                    <td>
                                                        <strong style="color: #1F6F43;">
                                                            {{ $item->so_number ?: '-' }}
                                                        </strong>
                                                    </td>
                                                    <td class="item-description">{{ $item->description }}</td>
                                                    <td class="text-center">
                                                        <span class="qty-badge qty-total">
                                                            <i class="bi bi-boxes"></i>
                                                            <strong>{{ number_format($item->qty) }}</strong>
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="qty-badge qty-production">
                                                            <i class="bi bi-gear-fill"></i>
                                                            {{ number_format($item->qty_in_production) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="qty-badge qty-warehouse">
                                                            <i class="bi bi-box-seam"></i>
                                                            {{ number_format($item->qty_in_warehouse) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="qty-badge qty-shipped">
                                                            <i class="bi bi-truck"></i>
                                                            {{ number_format($item->qty_shipped) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        @if($item->qty_shipped > 0)
                                                            <div class="item-progress">
                                                                <div class="progress" style="height: 18px;">
                                                                    <div class="progress-bar"
                                                                         style="width: {{ $item->qty_completion_percentage }}%; background: #22C55E;"
                                                                         role="progressbar"
                                                                         aria-valuenow="{{ $item->qty_completion_percentage }}"
                                                                         aria-valuemin="0"
                                                                         aria-valuemax="100">
                                                                        <strong>{{ $item->qty_completion_percentage }}%</strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <span class="text-muted small">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="9" class="text-center text-muted py-3">
                                                        <i class="bi bi-inbox"></i> No item details available
                                                    </td>
                                                </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                        
                                        <!-- Summary Info -->
                                        <div class="qty-summary">
                                            <div class="summary-item">
                                                <i class="bi bi-check-circle-fill text-success"></i>
                                                <span>Completed: <strong>{{ number_format($po->qty_shipped) }}</strong> / {{ number_format($po->qty) }}</span>
                                            </div>
                                            @if($po->remaining_qty > 0)
                                            <div class="summary-item">
                                                <i class="bi bi-clock-fill text-warning"></i>
                                                <span>Remaining: <strong>{{ number_format($po->remaining_qty) }}</strong></span>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <p class="mt-3 mb-0">No purchase orders found</p>
                                    @if(request('search') || request('status'))
                                        <small>Try adjusting your filters</small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($purchaseOrders->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="pagination-info">
                    <i class="bi bi-info-circle"></i>
                    Showing <strong>{{ $purchaseOrders->firstItem() ?? 0 }}</strong> to 
                    <strong>{{ $purchaseOrders->lastItem() ?? 0 }}</strong> of 
                    <strong>{{ $purchaseOrders->total() }}</strong> results
                </div>
                <div>
                    {{ $purchaseOrders->links('vendor.pagination.bootstrap-5-custom') }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Tracking Modal -->
<div class="modal fade" id="trackingModal" tabindex="-1" aria-labelledby="trackingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content tracking-modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="trackingModalLabel">
                        <i class="bi bi-geo-alt-fill"></i> Order Tracking
                    </h5>
                    <p class="mb-0 modal-subtitle" id="modalPoNumber">PO-XXXXX</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="tracking-timeline">
                    <div class="tracking-step" id="step-order">
                        <div class="step-icon"><i class="bi bi-clipboard-check"></i></div>
                        <div class="step-content">
                            <h6 class="step-title">Order Placed</h6>
                            <p class="step-description">Your order has been received and confirmed</p>
                            <small class="step-date" id="orderDate">-</small>
                        </div>
                        <div class="step-status"><i class="bi bi-circle"></i></div>
                    </div>
                    <div class="tracking-step" id="step-production">
                        <div class="step-icon"><i class="bi bi-gear-fill"></i></div>
                        <div class="step-content">
                            <h6 class="step-title">In Production</h6>
                            <p class="step-description">Your order is being manufactured</p>
                            <small class="step-date">Processing...</small>
                        </div>
                        <div class="step-status"><i class="bi bi-circle"></i></div>
                    </div>
                    <div class="tracking-step" id="step-warehouse">
                        <div class="step-icon"><i class="bi bi-box-seam"></i></div>
                        <div class="step-content">
                            <h6 class="step-title">In Warehouse</h6>
                            <p class="step-description">Your order is packed and ready for shipping</p>
                            <small class="step-date">Waiting...</small>
                        </div>
                        <div class="step-status"><i class="bi bi-circle"></i></div>
                    </div>
                    <div class="tracking-step" id="step-shipped">
                        <div class="step-icon"><i class="bi bi-truck"></i></div>
                        <div class="step-content">
                            <h6 class="step-title">Shipped</h6>
                            <p class="step-description">Your order has been dispatched</p>
                            <small class="step-date">Waiting...</small>
                        </div>
                        <div class="step-status"><i class="bi bi-circle"></i></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" class="btn btn-primary" id="viewDetailBtn">
                    <i class="bi bi-eye"></i> View Full Details
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .progress-column {
        padding: 0 10px;
    }

    .progress-column .progress {
        background-color: #E5E7EB;
        border-radius: 8px;
        overflow: hidden;
    }

    .progress-column .progress-bar {
        font-size: 0.75rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: width 0.3s ease;
    }

    .item-progress {
        padding: 0 5px;
    }

    .item-progress .progress {
        background-color: #E5E7EB;
        border-radius: 6px;
        overflow: hidden;
    }

    .item-progress .progress-bar {
        font-size: 0.6rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: width 0.3s ease;
    }

    .dashboard-container {
        background: #F4F6F8;
        min-height: 100vh;
        padding: 2rem;
    }

    .dashboard-title { color: #1F2937; font-weight: 700; font-size: 1.75rem; }
    .dashboard-title i { color: #1F6F43; margin-right: 0.5rem; }

    /* Statistics Cards */
    .stat-card { border: none; border-radius: 12px; overflow: hidden; transition: all 0.3s ease; background: #FFFFFF; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06); }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 2px 4px rgba(0, 0, 0, 0.06); }
    .stat-card .card-body { padding: 1.5rem; display: flex; align-items: center; gap: 1rem; }
    .stat-icon { width: 56px; height: 56px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    .stat-label { font-size: 0.8rem; font-weight: 600; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.5px; color: #6B7280; }
    .stat-value { font-size: 1.75rem; font-weight: 800; margin: 0; line-height: 1; color: #1F2937; }
    .stat-card-total .stat-icon { background: #1F6F43; color: white; }
    .stat-card-production .stat-icon { background: #F59E0B; color: white; }
    .stat-card-warehouse .stat-icon { background: #3B82F6; color: white; }
    .stat-card-shipped .stat-icon { background: #22C55E; color: white; }

    /* Filter Card */
    .filter-card { background: #FFFFFF; border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06); }
    .filter-card .form-label { color: #374151; font-size: 0.875rem; font-weight: 600; }
    .filter-card .input-group-text { background: #F3F4F6; border-color: #E5E7EB; color: #6B7280; }
    .filter-card .form-control, .filter-card .form-select { border-color: #E5E7EB; color: #1F2937; background: #FFFFFF; }
    .filter-card .form-control:focus, .filter-card .form-select:focus { border-color: #1F6F43; box-shadow: 0 0 0 3px rgba(31, 111, 67, 0.1); }
    .btn-filter-apply { background: #1F6F43; color: white; border: none; border-radius: 8px; font-weight: 600; padding: 0.625rem 1rem; transition: all 0.2s ease; }
    .btn-filter-apply:hover { background: #175A35; color: white; transform: translateY(-1px); }
    .btn-filter-clear { background: #FFFFFF; color: #6B7280; border: 1px solid #E5E7EB; border-radius: 8px; font-weight: 600; padding: 0.5rem 1rem; transition: all 0.2s ease; }
    .btn-filter-clear:hover { background: #F9FAFB; color: #374151; border-color: #D1D5DB; }

    /* Table Card */
    .table-card { background: #FFFFFF; border: none; border-radius: 12px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06); overflow: hidden; }
    .table-card .card-header { background: #1F6F43; color: white; padding: 1rem 1.5rem; border: none; }
    .filter-badge { background: rgba(255, 255, 255, 0.2); color: white; padding: 0.4rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; }

    /* Main Table */
    .table thead { background: #F9FAFB; }
    .table thead th { color: #374151; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; padding: 0.875rem 1rem; border-bottom: 1px solid #E5E7EB; }
    .table tbody td { padding: 1rem; vertical-align: middle; border-bottom: 1px solid #F3F4F6; color: #1F2937; }

    /* PO Main Row */
    .po-main-row { cursor: pointer; transition: all 0.2s ease; }
    .po-main-row:hover { background: #F9FAFB; }
    .po-number { font-weight: 700; color: #1F2937; font-size: 1rem; }
    .net-value { color: #1F6F43; font-size: 1rem; font-weight: 600; }

    /* Expand Button */
    .btn-expand { background: transparent; border: none; color: #6B7280; padding: 0.25rem 0.5rem; transition: all 0.2s ease; }
    .btn-expand:hover { color: #1F6F43; }
    .btn-expand i { font-size: 1.25rem; transition: transform 0.2s ease; }
    [aria-expanded="true"] .btn-expand i { transform: rotate(180deg); }

    /* Qty Badges */
    .qty-badge { display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.375rem 0.75rem; border-radius: 6px; font-size: 0.8rem; font-weight: 600; }
    .qty-total { background: #F3F4F6; color: #1F2937; }
    .qty-production { background: #FEF3C7; color: #F59E0B; }
    .qty-warehouse { background: #DBEAFE; color: #3B82F6; }
    .qty-shipped { background: #DCFCE7; color: #22C55E; }

    .qty-summary { display: flex; gap: 1.5rem; padding: 1rem 1.5rem; background: #FFFFFF; border-top: 1px solid #E5E7EB; }
    .summary-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; color: #6B7280; }
    .summary-item i { font-size: 1.125rem; }

    /* Items Expandable */
    .items-row > td { padding: 0 !important; border: none !important; }
    .items-container { background: #F9FAFB; margin: 0 1rem 1rem 1rem; border-radius: 8px; border: 1px solid #E5E7EB; overflow: hidden; }
    .items-header { background: #1F6F43; color: white; padding: 0.75rem 1rem; font-weight: 600; font-size: 0.8rem; }
    .items-header i { margin-right: 0.5rem; }

    .items-table { background: #FFFFFF; }
    .items-table thead { background: #F9FAFB; }
    .items-table thead th { color: #374151; font-weight: 600; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.05em; padding: 0.75rem 1rem; border-bottom: 1px solid #E5E7EB; }
    .items-table tbody td { padding: 0.75rem 1rem; border-bottom: 1px solid #F3F4F6; font-size: 0.875rem; color: #1F2937; }
    .items-table tbody tr:last-child td { border-bottom: none; }
    .items-table tbody tr:hover { background: #F9FAFB; }

    .item-code { background: #F3F4F6; color: #1F6F43; padding: 0.375rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.8rem; }
    .item-description { color: #4B5563; }

    /* Status Button */
    .btn-status { display: inline-block; width: 140px; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border: none; cursor: pointer; transition: all 0.2s ease; text-align: center; color: white; }
    .btn-status:hover { transform: translateY(-1px); box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15); color: white; }
    .btn-status-in-production { background: #F59E0B; }
    .btn-status-in-production:hover { background: #D97706; }
    .btn-status-in-warehouse { background: #3B82F6; }
    .btn-status-in-warehouse:hover { background: #2563EB; }
    .btn-status-shipped { background: #22C55E; }
    .btn-status-shipped:hover { background: #16A34A; }

    /* Empty State */
    .empty-state { opacity: 0.5; }
    .empty-state i { font-size: 4rem; color: #D1D5DB; }
    .empty-state p { color: #6B7280; font-size: 1rem; }
    .empty-state small { color: #9CA3AF; font-size: 0.875rem; }

    /* Pagination */
    .card-footer { background: #F9FAFB; border-top: 1px solid #E5E7EB; padding: 1rem 1.5rem; }
    .pagination-info { color: #6B7280; font-size: 0.875rem; }
    .pagination-info strong { color: #1F2937; }

    /* Tracking Modal */
    .tracking-modal-content { border: none; border-radius: 12px; overflow: hidden; }
    .tracking-modal-content .modal-header { background: #1F6F43; color: white; border: none; padding: 1.25rem 1.5rem; }
    .tracking-modal-content .modal-title { font-weight: 700; font-size: 1.125rem; }
    .modal-subtitle { font-size: 0.875rem; opacity: 0.9; }
    .tracking-modal-content .modal-body { padding: 1.5rem; background: #F9FAFB; }

    .tracking-timeline { position: relative; padding: 1rem 0; }
    .tracking-step { display: flex; align-items: flex-start; gap: 1rem; padding: 1rem; margin-bottom: 0.5rem; background: #FFFFFF; border-radius: 8px; position: relative; border: 1px solid #E5E7EB; transition: all 0.3s ease; }
    .tracking-step::before { content: ''; position: absolute; left: 39px; top: 100%; width: 2px; height: 0.5rem; background: #E5E7EB; }
    .tracking-step:last-child::before { display: none; }
    .tracking-step.completed { border-color: #22C55E; background: #F0FDF4; }
    .tracking-step.completed::before { background: #22C55E; }
    .tracking-step.active { border-color: #F59E0B; background: #FFFBEB; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.15); }

    .step-icon { width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.125rem; background: #F3F4F6; color: #9CA3AF; flex-shrink: 0; }
    .tracking-step.completed .step-icon { background: #22C55E; color: white; }
    .tracking-step.active .step-icon { background: #F59E0B; color: white; animation: pulse 2s infinite; }
    @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.4); } 70% { box-shadow: 0 0 0 10px rgba(245, 158, 11, 0); } 100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); } }

    .step-content { flex: 1; }
    .step-title { font-weight: 600; color: #9CA3AF; margin-bottom: 0.25rem; font-size: 0.9rem; }
    .tracking-step.completed .step-title { color: #1F6F43; }
    .tracking-step.active .step-title { color: #F59E0B; }
    .step-description { color: #9CA3AF; font-size: 0.8rem; margin-bottom: 0.25rem; }
    .tracking-step.completed .step-description, .tracking-step.active .step-description { color: #6B7280; }
    .step-date { color: #D1D5DB; font-size: 0.75rem; }
    .tracking-step.completed .step-date { color: #1F6F43; font-weight: 600; }
    .tracking-step.active .step-date { color: #F59E0B; font-weight: 600; }
    .step-status { font-size: 1.25rem; color: #E5E7EB; }
    .tracking-step.completed .step-status { color: #22C55E; }
    .tracking-step.active .step-status { color: #F59E0B; }

    .tracking-modal-content .modal-footer { border: none; padding: 1rem 1.5rem 1.25rem; background: #F9FAFB; }
    .tracking-modal-content .btn-primary { background: #1F6F43; border: none; padding: 0.625rem 1.25rem; border-radius: 8px; font-weight: 600; transition: all 0.2s ease; }
    .tracking-modal-content .btn-primary:hover { background: #175A35; }
    .tracking-modal-content .btn-secondary { background: #FFFFFF; color: #6B7280; border: 1px solid #E5E7EB; padding: 0.5rem 1.25rem; border-radius: 8px; font-weight: 600; transition: all 0.2s ease; }
    .tracking-modal-content .btn-secondary:hover { background: #F9FAFB; color: #374151; border-color: #D1D5DB; }

    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-container { padding: 1rem; }
        .stat-card .card-body { padding: 1rem; }
        .stat-icon { width: 48px; height: 48px; font-size: 1.25rem; }
        .stat-value { font-size: 1.5rem; }
        .btn-status { width: 120px; font-size: 0.65rem; padding: 0.4rem 0.75rem; }
        .items-container { margin: 0 0.5rem 0.5rem 0.5rem; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tracking Modal Handler
    const trackingModal = document.getElementById('trackingModal');
    
    trackingModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const poNumber = button.getAttribute('data-po-number');
        const poId = button.getAttribute('data-po-id');
        const status = button.getAttribute('data-status');
        const created = button.getAttribute('data-created');
        
        // Update modal content
        document.getElementById('modalPoNumber').textContent = 'PO: ' + poNumber;
        document.getElementById('orderDate').textContent = created;
        document.getElementById('viewDetailBtn').href = `/po/${poId}`;
        
        // Reset all steps
        const steps = ['order', 'production', 'warehouse', 'shipped'];
        steps.forEach(step => {
            document.getElementById('step-' + step).classList.remove('completed', 'active');
        });
        
        // Mark completed and active steps based on status
        if (status === 'IN_PRODUCTION') {
            document.getElementById('step-order').classList.add('completed');
            document.getElementById('step-production').classList.add('active');
        } else if (status === 'IN_WAREHOUSE') {
            document.getElementById('step-order').classList.add('completed');
            document.getElementById('step-production').classList.add('completed');
            document.getElementById('step-warehouse').classList.add('active');
        } else if (status === 'SHIPPED') {
            steps.forEach(step => {
                document.getElementById('step-' + step).classList.add('completed');
            });
        }
    });
});
</script>
@endsection
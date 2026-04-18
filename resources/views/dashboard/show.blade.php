@extends('layouts.app')

@section('title', 'PO Detail - ' . $purchaseOrder->po_number)

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
            <h2>
               Purchase Order Detail
            </h2>
            <p class="text-muted">Complete information about your purchase order</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- PO Information Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                         PO Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="detail-item">
                                <label class="text-muted small mb-2">
                                     PO Number
                                </label>
                                <p class="fw-bold h5 mb-0" style="color: var(--dark-green);">
                                    {{ $purchaseOrder->po_number }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="detail-item">
                                <label class="text-muted small mb-2">
                                     Status
                                </label>
                                <p class="mb-0">
                                    <span class="status-badge status-{{ $purchaseOrder->status }}">
                                        {{ $purchaseOrder->status_name }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="detail-item">
                                <label class="text-muted small mb-2">
                                     Created Date
                                </label>
                                <p class="mb-0" style="font-weight: 600; color: var(--dark-green);">
                                    {{ $purchaseOrder->created_at->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <hr style="border-color: var(--light-green); opacity: 0.5;">

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="detail-item">
                                <label class="text-muted small mb-2">
                                    <i class="bi bi-upc"></i> Item Code
                                </label>
                                <p class="fw-bold mb-0">
                                    <code style="background: var(--very-light-green); color: var(--primary-green); padding: 0.5rem 1rem; border-radius: 8px; font-size: 1rem; font-weight: 700;">
                                        {{ $purchaseOrder->item_code }}
                                    </code>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <label class="text-muted small mb-2">
                                     Quantity
                                </label>
                                <p class="fw-bold mb-0" style="color: var(--primary-green); font-size: 1.1rem;">
                                    {{ number_format($purchaseOrder->qty) }} units
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="detail-item">
                            <label class="text-muted small mb-2">
                                CEKKKKKKKKK
                            </label>
                            <div style="background: var(--very-light-green); padding: 1rem; border-radius: 10px; border-left: 4px solid var(--secondary-green);">
                                <p class="mb-0" style="color: var(--dark-green); line-height: 1.6;">
                                    {{ $purchaseOrder->description }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <hr style="border-color: var(--light-green); opacity: 0.5;">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-item">
                                <label class="text-muted small mb-2">
                                     Unit Price
                                </label>
                                <p class="fw-bold mb-0" style="font-size: 1.2rem; color: var(--dark-green);">
                                    ${{ number_format($purchaseOrder->price, 2) }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <label class="text-muted small mb-2">
                                     Total Value
                                </label>
                                <div style="background: linear-gradient(135deg, var(--very-light-green) 0%, #e8f5e9 100%); padding: 1rem; border-radius: 10px; border: 2px solid var(--secondary-green);">
                                    <p class="fw-bold mb-0" style="font-size: 1.8rem; color: var(--primary-green);">
                                        ${{ number_format($purchaseOrder->total_value, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ========== ADDED: Item Details Section ========== --}}
            @if($purchaseOrder->isParent() && $purchaseOrder->itemDetails->isNotEmpty())
            <div class="card shadow-sm mb-4">
                <div class="card-header" style="background: linear-gradient(135deg, var(--primary-green) 0%, var(--secondary-green) 100%);">
                    <h5 class="mb-0 text-white">
                         Item Details
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background: var(--very-light-green);">
                                <tr>
                                    {{-- UPDATED: Changed from icon to numbered list --}}
                                    <th style="width: 60px;">No</th>
                                    <th>Item Code</th>
                                    {{-- ADDED: SO Number column --}}
                                    <th>SO Number</th>
                                    <th>Description</th>
                                    <th class="text-end">Quantity</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center" style="width: 120px;">Shipped %</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($purchaseOrder->itemDetails as $index => $item)
                                <tr>
                                    {{-- UPDATED: Show number instead of icon --}}
                                    <td>
                                        <span class="badge bg-secondary">{{ $index + 1 }}</span>
                                    </td>
                                    <td>
                                        <code style="background: var(--very-light-green); color: var(--primary-green); padding: 0.3rem 0.6rem; border-radius: 5px; font-weight: 600;">
                                            {{ $item->item_code }}
                                        </code>
                                    </td>
                                    {{-- ADDED: SO Number display --}}
                                    <td>
                                        <strong style="color: var(--primary-green);">
                                            {{ $item->so_number ?: '-' }}
                                        </strong>
                                    </td>
                                    <td>{{ $item->description }}</td>
                                    <td class="text-end">
                                        <strong style="color: var(--dark-green);">{{ number_format($item->qty) }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <span class="status-badge status-{{ $item->status }}">
                                            {{ $item->status_name }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($item->status === 'SHIPPED')
                                            <div class="progress" style="height: 20px; background-color: #e9ecef; border-radius: 10px;">
                                                <div class="progress-bar bg-success" 
                                                     role="progressbar" 
                                                     style="width: {{ $item->shipped_completion_percentage }}%"
                                                     aria-valuenow="{{ $item->shipped_completion_percentage }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                    <strong>{{ $item->shipped_completion_percentage }}%</strong>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot style="background: var(--very-light-green); font-weight: 600;">
                                <tr>
                                    <td colspan="4" class="text-end">Total:</td>
                                    <td class="text-end" style="color: var(--primary-green);">
                                        {{ number_format($purchaseOrder->itemDetails->sum('qty')) }}
                                    </td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            @endif
            {{-- ========== END: Item Details Section ========== --}}
        </div>

        <div class="col-lg-4">
            <!-- Buyer Information Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                         Buyer Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="buyer-info-box mb-3">
                        <label class="text-muted small mb-2">
                             Buyer Code
                        </label>
                        <p class="fw-bold mb-0" style="color: var(--dark-green); font-size: 1.1rem;">
                            {{ $purchaseOrder->buyer_code }}
                        </p>
                    </div>
                    <div class="buyer-info-box">
                        <label class="text-muted small mb-2">
                             Buyer Name
                        </label>
                        <p class="mb-0" style="font-weight: 600; color: var(--primary-green); font-size: 1.05rem;">
                            {{ $purchaseOrder->buyer->buyer_name }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tracking Information Card -->
            <div class="card shadow-sm" style="border: 2px solid var(--light-green); background: linear-gradient(135deg, #ffffff 0%, var(--very-light-green) 100%);">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div style="background: white; width: 60px; height: 60px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(45, 122, 79, 0.15);">
                            <i class="bi bi-graph-up" style="font-size: 1.5rem; color: var(--primary-green);"></i>
                        </div>
                    </div>
                    <h6 class="text-center mb-3" style="color: var(--dark-green); font-weight: 700;">
                         Tracking Information
                    </h6>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow-sm mt-4" style="border: 2px solid var(--very-light-green);">
                <div class="card-header" style="background: var(--very-light-green);">
                    <h6 class="mb-0" style="color: var(--dark-green);">
                       Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary w-100 mb-2">
                        <i class="bi bi-list"></i> View All POs
                    </a>
                    <button class="btn btn-outline-secondary w-100" disabled>
                        <i class="bi bi-printer"></i> Print Details
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .detail-item {
        padding: 0.5rem 0;
    }

    .detail-item label {
        display: block;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .buyer-info-box {
        padding: 1rem;
        background: var(--very-light-green);
        border-radius: 10px;
        border-left: 4px solid var(--secondary-green);
    }

    @media (max-width: 991px) {
        .col-lg-4 .card {
            margin-bottom: 1.5rem;
        }
    }
</style>
@endsection
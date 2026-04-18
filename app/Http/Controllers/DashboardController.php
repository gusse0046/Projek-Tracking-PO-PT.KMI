<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
    /**
     * Display buyer dashboard.
     */
    public function index(Request $request)
    {
        $buyer = Auth::guard('buyer')->user();
        
        // Build query - ONLY PARENT POs (exclude item details)
        $query = $buyer->isAdmin() 
            ? PurchaseOrder::query()->parentsOnly()
            : PurchaseOrder::query()->parentsOnly()->forBuyer($buyer->buyer_code);

        // Always load item details for percentage calculations
        $query->with(['itemDetails', 'buyer']);

        // Apply search filter
        if ($search = $request->input('search')) {
            $query->search($search);
        }

        // Apply status filter
        if ($status = $request->input('status')) {
            $query->byStatus($status);
        }

        // Apply buyer filter (admin only)
        if ($buyer->isAdmin() && $buyerCodeFilter = $request->input('buyer_code')) {
            $query->forBuyer($buyerCodeFilter);
        }

        if ($buyer->isAdmin()) {
            // For admin: Group POs by buyer
            $purchaseOrders = $query->get()
                ->groupBy('buyer_code')
                ->map(function ($pos, $buyerCode) {
                    return [
                        'buyer' => $pos->first()->buyer,
                        'pos' => $pos,
                        'total_pos' => $pos->count(),
                        'total_value' => $pos->sum('total_value'),
                        'in_production' => $pos->where('status', PurchaseOrder::STATUS_IN_PRODUCTION)->count(),
                        'in_warehouse' => $pos->where('status', PurchaseOrder::STATUS_IN_WAREHOUSE)->count(),
                        'shipped' => $pos->where('status', PurchaseOrder::STATUS_SHIPPED)->count(),
                    ];
                });
        } else {
            // For regular buyer: Normal pagination
            $purchaseOrders = $query->latest()->paginate(15)->withQueryString();
        }

        // Get statistics
        $stats = $this->getStatistics($buyer);

        // Get all buyers for admin filter
        $buyers = $buyer->isAdmin() 
            ? \App\Models\Buyer::where('role', 'buyer')->orderBy('buyer_name')->get()
            : null;

        // Use different view for admin
        $view = $buyer->isAdmin() ? 'dashboard.admin' : 'dashboard.index';

        return view($view, compact('purchaseOrders', 'stats', 'buyer', 'buyers'));
    }

    /**
     * Show PO detail.
     */
    public function show($id)
    {
        $buyer = Auth::guard('buyer')->user();
        
        // Get parent PO with all item details
        $purchaseOrder = $buyer->isAdmin()
            ? PurchaseOrder::with('itemDetails')->parentsOnly()->findOrFail($id)
            : PurchaseOrder::with('itemDetails')->parentsOnly()->forBuyer($buyer->buyer_code)->findOrFail($id);

        return view('dashboard.show', compact('purchaseOrder', 'buyer'));
    }

    /**
     * Get dashboard statistics.
     */
    private function getStatistics($buyer)
    {
        // Only count parent POs
        $query = $buyer->isAdmin()
            ? PurchaseOrder::query()->parentsOnly()
            : PurchaseOrder::query()->parentsOnly()->forBuyer($buyer->buyer_code);

        return [
            'total' => $query->count(),
            'in_production' => $query->clone()->byStatus(PurchaseOrder::STATUS_IN_PRODUCTION)->count(),
            'in_warehouse' => $query->clone()->byStatus(PurchaseOrder::STATUS_IN_WAREHOUSE)->count(),
            'shipped' => $query->clone()->byStatus(PurchaseOrder::STATUS_SHIPPED)->count(),
        ];
    }
}
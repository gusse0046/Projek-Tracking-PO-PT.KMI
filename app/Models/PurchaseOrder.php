<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'buyer_code',
        'customer_po',          // NEW: Customer PO Number (BSTNK dari SAP)
        'so_number',            // NEW: Sales Order Number (VBELN dari SAP)
        'po_number',            // DEPRECATED: Will be replaced by customer_po
        'item_code',
        'description',
        'qty',
        'qty_in_production',
        'qty_in_warehouse',
        'qty_shipped',
        'price',
        'status',
        'customer_code',        // NEW: Customer Code (KUNNR dari SAP)
        'customer_name',        // NEW: Customer Name (NAME1 dari SAP)
        'order_date',           // NEW: Order Date (AUDAT dari SAP)
        'delivery_date',        // NEW: Delivery Date (VDATU dari SAP)
    ];

    protected $casts = [
        'qty' => 'integer',
        'qty_in_production' => 'integer',
        'qty_in_warehouse' => 'integer',
        'qty_shipped' => 'integer',
        'price' => 'decimal:2',
        'order_date' => 'date',
        'delivery_date' => 'date',
    ];

    // Status constants
    const STATUS_IN_PRODUCTION = 'IN_PRODUCTION';
    const STATUS_IN_WAREHOUSE = 'IN_WAREHOUSE';
    const STATUS_SHIPPED = 'SHIPPED';

    /**
     * Get all available statuses.
     */
    public static function getStatuses(): array
    {
        return [
            self::STATUS_IN_PRODUCTION => 'In Production',
            self::STATUS_IN_WAREHOUSE => 'In Warehouse',
            self::STATUS_SHIPPED => 'Shipped',
        ];
    }

    /**
     * Get the buyer that owns the purchase order.
     */
    public function buyer()
    {
        return $this->belongsTo(Buyer::class, 'buyer_code', 'buyer_code');
    }

    /**
     * Get the parent PO (for item details).
     */
    public function parent()
    {
        return $this->belongsTo(PurchaseOrder::class, 'parent_id');
    }

    /**
     * Get the item details (child POs).
     */
    public function itemDetails()
    {
        return $this->hasMany(PurchaseOrder::class, 'parent_id');
    }

    /**
     * Check if this is a parent PO.
     */
    public function isParent(): bool
    {
        return is_null($this->parent_id);
    }

    /**
     * Check if this is an item detail (child PO).
     */
    public function isItemDetail(): bool
    {
        return !is_null($this->parent_id);
    }

    /**
     * Scope to get only parent POs.
     */
    public function scopeParentsOnly($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope to get only item details.
     */
    public function scopeItemDetailsOnly($query)
    {
        return $query->whereNotNull('parent_id');
    }

    /**
     * Scope to filter by buyer code.
     */
    public function scopeForBuyer($query, string $buyerCode)
    {
        return $query->where('buyer_code', $buyerCode);
    }

    /**
     * Scope to filter by status.
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to search by PO number or SO number.
     */
    public function scopeSearch($query, ?string $search)
    {
        if ($search) {
            return $query->where(function($q) use ($search) {
                $q->where('customer_po', 'like', "%{$search}%")
                  ->orWhere('so_number', 'like', "%{$search}%")
                  ->orWhere('po_number', 'like', "%{$search}%"); // Backward compatibility
            });
        }
        return $query;
    }

    /**
     * Get display PO number (prefer customer_po over po_number).
     */
    public function getDisplayPoNumberAttribute(): string
    {
        return $this->customer_po ?: $this->po_number;
    }

    /**
     * Get display SO number.
     */
    public function getDisplaySoNumberAttribute(): string
    {
        return $this->so_number ?: '';
    }

    /**
     * Get total value of PO.
     */
    public function getTotalValueAttribute(): float
    {
        return $this->qty * $this->price;
    }

    /**
     * Get formatted status name.
     */
    public function getStatusNameAttribute(): string
    {
        return self::getStatuses()[$this->status] ?? $this->status;
    }

    /**
     * Get remaining quantity (not yet allocated to any status).
     */
    public function getRemainingQtyAttribute(): int
    {
        return $this->qty - ($this->qty_in_production + $this->qty_in_warehouse + $this->qty_shipped);
    }

    /**
     * Get quantity completion percentage for this specific PO/item.
     */
    public function getQtyCompletionPercentageAttribute(): float
    {
        if ($this->qty == 0) {
            return 0;
        }
        return round(($this->qty_shipped / $this->qty) * 100, 2);
    }

    /**
     * Get overall completion percentage based on item details.
     * For parent POs: calculate from all item details (shipped qty / total qty).
     * For item details: return own percentage.
     */
    public function getOverallCompletionPercentageAttribute(): float
    {
        if ($this->isParent()) {
            $itemDetails = $this->itemDetails;
            
            if ($itemDetails->isEmpty()) {
                // If no item details, use own quantities
                return $this->qty_completion_percentage;
            }
            
            // Calculate from ALL items: total shipped / total qty
            $totalQty = $itemDetails->sum('qty');
            
            if ($totalQty == 0) {
                return 0;
            }
            
            $totalShipped = $itemDetails->sum('qty_shipped');
            return round(($totalShipped / $totalQty) * 100, 2);
        }
        
        // For item details, return own percentage
        return $this->qty_completion_percentage;
    }

    /**
     * Get shipped-only completion percentage for item detail.
     * This shows the percentage of shipped items out of total items that are in SHIPPED status.
     */
    public function getShippedCompletionPercentageAttribute(): float
    {
        if ($this->qty == 0) {
            return 0;
        }
        return round(($this->qty_shipped / $this->qty) * 100, 2);
    }

    /**
     * Get total quantity from all item details (for parent POs).
     */
    public function getTotalItemDetailsQtyAttribute(): int
    {
        if ($this->isParent()) {
            return $this->itemDetails->sum('qty');
        }
        return $this->qty;
    }

    /**
     * Get total shipped quantity from all item details (for parent POs).
     */
    public function getTotalItemDetailsShippedAttribute(): int
    {
        if ($this->isParent()) {
            return $this->itemDetails->sum('qty_shipped');
        }
        return $this->qty_shipped;
    }

    /**
     * Get total in production quantity from all item details (for parent POs).
     */
    public function getTotalItemDetailsInProductionAttribute(): int
    {
        if ($this->isParent()) {
            return $this->itemDetails->sum('qty_in_production');
        }
        return $this->qty_in_production;
    }

    /**
     * Get total in warehouse quantity from all item details (for parent POs).
     */
    public function getTotalItemDetailsInWarehouseAttribute(): int
    {
        if ($this->isParent()) {
            return $this->itemDetails->sum('qty_in_warehouse');
        }
        return $this->qty_in_warehouse;
    }

    /**
     * Get quantity details as array.
     */
    public function getQuantityDetails(): array
    {
        return [
            'total' => $this->qty,
            'in_production' => $this->qty_in_production,
            'in_warehouse' => $this->qty_in_warehouse,
            'shipped' => $this->qty_shipped,
            'remaining' => $this->remaining_qty,
            'completion_percentage' => $this->qty_completion_percentage,
        ];
    }

    /**
     * Check if all quantity has been allocated.
     */
    public function isFullyAllocated(): bool
    {
        return $this->remaining_qty <= 0;
    }

    /**
     * Get status color class based on completion.
     */
    public function getStatusColorClass(): string
    {
        $percentage = $this->overall_completion_percentage;
        
        if ($percentage >= 100) {
            return 'success';
        } elseif ($percentage >= 50) {
            return 'info';
        } elseif ($percentage > 0) {
            return 'warning';
        }
        
        return 'secondary';
    }

    /**
     * Get count of item details.
     */
    public function getItemDetailsCountAttribute(): int
    {
        if ($this->isParent()) {
            return $this->itemDetails()->count();
        }
        return 0;
    }
}
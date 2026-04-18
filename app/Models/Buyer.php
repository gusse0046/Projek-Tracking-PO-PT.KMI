<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Buyer extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'buyer_code',
        'buyer_name',
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Get the purchase orders for the buyer.
     */
    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class, 'buyer_code', 'buyer_code');
    }

    /**
     * Check if buyer is admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
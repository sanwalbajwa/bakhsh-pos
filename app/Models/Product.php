<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'generic_name',
        'sku',
        'barcode',
        'description',
        'price',
        'cost_price',
        'stock',
        'reorder_level',
        'unit',
        'manufacturer',
        'category',
        'expiry_date',
        'is_active',
    ];

    protected $casts = [
        'price'        => 'decimal:2',
        'cost_price'   => 'decimal:2',
        'stock'        => 'integer',
        'reorder_level' => 'integer',
        'is_active'    => 'boolean',
        'expiry_date'  => 'date',
    ];

    // Check if product is low on stock
    public function isLowStock(): bool
    {
        return $this->stock <= $this->reorder_level;
    }

    // Check if product is expired or expiring soon
    public function isExpiringSoon(int $days = 30): bool
    {
        if (!$this->expiry_date) {
            return false;
        }

        return $this->expiry_date->lte(now()->addDays($days));
    }

    // Check if product is expired
    public function isExpired(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }

        return $this->expiry_date->lt(now());
    }
}

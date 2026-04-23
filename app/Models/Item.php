<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $guarded = [];
    protected $casts = [
        'amazon_stock' => 'integer',
    ];

    public function vendorItems()
    {
        return $this->hasMany(VendorItem::class);
    }

    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function amazonStockMovements()
    {
        return $this->hasMany(AmazonStockMovement::class);
    }
}

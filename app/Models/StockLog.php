<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity_change',
        'action',
    ];

    // Relation: StockLog belongs to Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

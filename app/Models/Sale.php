<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $primaryKey = 'sales_id';

    protected $fillable = [
        'product_id',
        'sales_date',
        'sales_qty',
        'sales_total',
    ];

    /**
     * Get the product associated with the sale.
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Spoilage extends Model
{
    use HasFactory;

    protected $primaryKey = 'spoilage_id';

    protected $fillable = [
        'product_id',
        'spoilage_date',
        'spoilage_qty',
        'spoilage_reason',
        'spoilage_total_loss',
    ];

    /**
     * Get the product associated with the spoilage.
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
<?php

namespace App\Models;

use App\Models\Product;
use App\Models\StockSetting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Stock extends Model
{
    use HasFactory;
    protected $guarded = [];

    /**
     * Summary of product
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Summary of stockSetting
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function stockSetting()
    {
        return $this->hasOne(StockSetting::class);
    }
}

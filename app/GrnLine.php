<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GrnLine extends Model
{
    protected $guarded = ['id'];

    public function grn()
    {
        return $this->belongsTo(GRN::class);
    }

    public function purchaseLine()
    {
        return $this->belongsTo(PurchaseLine::class, 'purchase_line_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellGrn extends Model
{
    use HasFactory, \Illuminate\Database\Eloquent\SoftDeletes;

    protected $fillable = [
        'business_id',
        'transaction_id',
        'received_weight',
        'gross_weight',
        'tare_weight',
        'net_weight',
        'net_weight_without_bag',
        'document',
        'notes',
        'created_by',
    ];

    /**
     * Get the transaction (sell) that this GRN belongs to
     */
    public function transaction()
    {
        return $this->belongsTo(\App\Transaction::class, 'transaction_id');
    }

    /**
     * Get the business that this GRN belongs to
     */
    public function business()
    {
        return $this->belongsTo(\App\Business::class, 'business_id');
    }

    /**
     * Get the user who created this GRN
     */
    public function creator()
    {
        return $this->belongsTo(\App\User::class, 'created_by');
    }
}

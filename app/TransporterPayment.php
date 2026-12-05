<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TransporterPayment extends Model
{
    protected $guarded = ['id'];

    public function transporter()
    {
        return $this->belongsTo(\App\Transporter::class, 'transporter_id');
    }

    public function transaction()
    {
        return $this->belongsTo(\App\Transaction::class, 'transaction_id');
    }

    public function business()
    {
        return $this->belongsTo(\App\Business::class, 'business_id');
    }

    public function creator()
    {
        return $this->belongsTo(\App\User::class, 'created_by');
    }

    public function account()
    {
        return $this->belongsTo(\App\Account::class, 'account_id');
    }
}

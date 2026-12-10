<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BrokerPayment extends Model
{
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    public function broker()
    {
        return $this->belongsTo(\App\Broker::class, 'broker_id');
    }

    public function transaction()
    {
        return $this->belongsTo(\App\Transaction::class, 'transaction_id');
    }

    public function transactions()
    {
        return $this->belongsToMany(\App\Transaction::class, 'broker_payment_transactions', 'broker_payment_id', 'transaction_id')
            ->withPivot('allocated_amount')
            ->withTimestamps();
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

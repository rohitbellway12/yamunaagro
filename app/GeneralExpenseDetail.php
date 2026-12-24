<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GeneralExpenseDetail extends Model
{
    protected $table = 'general_expense_details';

    protected $guarded = ['id'];

    protected $casts = [
        'payment_date' => 'date',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
}

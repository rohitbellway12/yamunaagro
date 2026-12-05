<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Rebate extends Model
{
    protected $guarded = ['id'];

    protected $fillable = [
        'purchase_line_id',
        'transaction_id',  
        'invoice_number',
        'hold_date',
        'rebate_status',
        'vehicle_number',
        'parameters',
        'descriptions',
        'sender_email',  
        'subject',      
        'cc',           
        'bcc',        
        'rebate_amount',
         'email_body'
       
    ];
 
    public function purchaseLine()
    {
        return $this->belongsTo(PurchaseLine::class);
    }
 
    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
}

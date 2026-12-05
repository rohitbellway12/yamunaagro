<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GRN extends Model
{
    use HasFactory;

    public function purchase(){
        return $this->belongsTo(Transaction::class);
    }

    public function lines()
    {
        return $this->hasMany(GrnLine::class, 'grn_id');
    }
}

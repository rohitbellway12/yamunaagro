<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TransporterVehicle extends Model
{
    protected $guarded = ['id'];

    public function transporter()
    {
        return $this->belongsTo(\App\Transporter::class);
    }
}

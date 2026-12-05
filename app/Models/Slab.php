<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slab extends Model
{
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * Get the formatted rate attribute.
     *
     * @param  string  $value
     * @return string
     */
    public function getFormattedRateAttribute()
    {
        return number_format($this->rate, 2) . '%';
    }
} 
<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyDetail extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'dependent_name', 'dependent_relation'];

    // Relationship to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

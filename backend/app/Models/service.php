<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class service extends Model
{
    protected $fillable = [
        'business_id',
        'name',
        'description',
        'price',
        'duration',
        'status',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}

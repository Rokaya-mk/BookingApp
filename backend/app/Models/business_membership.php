<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class business_membership extends Model
{
    protected $table = 'business_memberships';
    protected $fillable = [
        'business_id',
        'user_id',
        'role',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

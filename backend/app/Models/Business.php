<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = [
        'business_name',
        'address',
        'website',
        'status',
    ];

    public function members()
    {
        return $this->belongsToMany(User::class, 'business_memberships')->withPivot('role')->withTimestamps();
    }
    public function services()
    {
        return $this->hasMany(Service::class);
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class employeeService extends Model
{
    protected $table = 'employee_services';
    protected $fillable = [
        'business_membership_id',
        'service_id',
    ];  
    public function businessMember()
    {
        return $this->belongsTo(businessMembership::class, 'business_membership_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}

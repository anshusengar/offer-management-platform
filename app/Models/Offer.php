<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
   protected $fillable = [
    'vendor_id',
    'title',
    'description',
    'reward_amount',
    'start_date',
    'end_date',
    'application_limit',
    'status',
    'created_by'
];

public function vendor()
{
    return $this->belongsTo(Vendor::class);
}

public function applications()
{
    return $this->hasMany(Application::class);
}


}

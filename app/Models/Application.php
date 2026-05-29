<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
   protected $fillable = [
    'user_id',
    'offer_id',
    'tracking_token',
    'status',
    'status_updated_by'
];
public function user()
{
    return $this->belongsTo(User::class);
}

public function offer()
{
    return $this->belongsTo(Offer::class);
}

public function postbackLogs()
{
    return $this->hasMany(PostbackLog::class);
}
}

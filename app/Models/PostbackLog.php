<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostbackLog extends Model
{
  protected $fillable = [
    'application_id',
    'tracking_token',
    'payload',
    'response'
];

public function application()
{
    return $this->belongsTo(Application::class);
}
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorLog extends Model
{
    //
protected $table = 'visitorlog';
    protected $fillable = [
        'ip',
        'country',
        'city',
        'region',
        'timezone',
        'latitude',
        'longitude',
        'user_agent',
        'referrer',
    ];
}

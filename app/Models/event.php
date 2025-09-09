<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class event extends Model
{
    protected $fillable = [
        'event_name',
        'location',
        'price',
        'discription',
        'guest_count',
        'guest_registered',
        'start_time',
        'end_time',
        'event_date',
    ];  
}

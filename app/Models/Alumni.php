<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $fillable = [
        'full_name',
        'course',
        'year_graduated',
        'email',
        'phone',
    ];
}

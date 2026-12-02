<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeekCard extends Model
{
    protected $table = 'week_cards';

    protected $fillable = ['card', 'weekday', 'lane', 'note'];

    protected $casts = [];
}

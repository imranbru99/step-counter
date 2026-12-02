<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StepDay extends Model
{
    protected $table = 'step_days';

    protected $fillable = ['for_date', 'steps', 'source', 'goal'];

    protected $casts = ['for_date' => 'date'];
}

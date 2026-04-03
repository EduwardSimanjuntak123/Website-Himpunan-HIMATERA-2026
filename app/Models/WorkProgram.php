<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkProgram extends Model
{
    protected $fillable = ['name', 'description', 'image', 'start_date', 'end_date', 'user_id'];
}

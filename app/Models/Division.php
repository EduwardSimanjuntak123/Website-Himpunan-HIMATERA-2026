<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $fillable = ['name', 'description', 'image', 'responsibilities', 'period_id'];

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }
}

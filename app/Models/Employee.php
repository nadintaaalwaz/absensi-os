<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = ['code', 'name', 'site'];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['st_name', 'roll', 'depertment', 'address', 'phone'];
}

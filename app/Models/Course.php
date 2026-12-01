<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquuent\Factories\HasFactory;

class Course extends Model
{
    protected $fillable =['name','description','is_active'];
}

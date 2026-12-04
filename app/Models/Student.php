<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;
    protected $fillable = ['name','age','email','marks'];
    // protected $guarded = ['name'];
    // if you fill the Guaded peroperty you cannot add or
    //  update the data of that property in the database.
    //  but if you fill the fillable property you can add or update the data of that property in the database
}

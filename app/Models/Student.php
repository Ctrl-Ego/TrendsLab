<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'students';

    protected $fillable = [
        'lname',
        'mname',
        'fname',
        'bday',
        'address',
        'created_user_id',
        'updated_user_id',
        'deleted_user_id',
    ];
}


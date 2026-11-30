<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    protected $fillable = [
        'name',
        'provider',
        'category',
        'description',
        'requirements',
        'benefits',
        'education_level',
        'deadline',
        'status',
        'registration_link',
    ];
}
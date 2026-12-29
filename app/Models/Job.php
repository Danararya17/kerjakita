<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'job_listings';

    protected $fillable = [
        'title',
        'company',
        'location',
        'category',
        'employment_type',
        'experience_level',
        'salary_min',
        'salary_max',
        'description',
        'requirements',
        'deadline',
        'status',
    ];
}

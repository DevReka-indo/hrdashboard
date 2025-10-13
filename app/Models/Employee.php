<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'employee_id',
        'first_name',
        'last_name',
        'email',
        'nik',
        'mobile_phone',
        'gender',
        'position',
        'department',
        'employment_status',
        'work_status',
        'branch',
        'join_date',
        'marital_status',
        'avatar',
        'education_degree',
        'institution_name',
        'majors'
    ];

    // Ganti dates jadi casts
    protected $casts = [
        'join_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['full_name'];

    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . ($this->last_name ?? ''));
    }
}


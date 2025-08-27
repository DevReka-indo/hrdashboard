<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';

    // Karena primary key bukan 'id', harus di-set
    protected $primaryKey = 'user_id';
    public $incrementing = false; // karena user_id string, bukan auto-increment
    protected $keyType = 'string'; // string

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
        'avatar',
        'education_degree',
        'institution_name',
        'majors',
    ];

    protected $dates = [
        'join_date',
        'created_at',
        'updated_at',
    ];

    // Atribut gabungan: full name
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . ($this->last_name ?? ''));
    }
}

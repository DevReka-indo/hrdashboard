<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dinas extends Model
{
        use SoftDeletes;

    protected $fillable = ['employee_id', 'tujuan_dinas', 'tanggal_berangkat', 'tanggal_pulang', 'deskripsi_dinas'];
    protected $appends = ['full_name'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'user_id');
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}

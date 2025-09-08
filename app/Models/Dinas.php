<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dinas extends Model
{
    use SoftDeletes;

    protected $fillable = ['employee_id', 'tujuan_dinas', 'tanggal_berangkat', 'tanggal_pulang', 'deskripsi_dinas', 'project', 'realisasi_biaya', 'group'];
    protected $appends = ['full_name'];
    protected $casts = [
        'tanggal_berangkat' => 'date',
        'tanggal_pulang' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'user_id');
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getRealisasiBiayaFormattedAttribute()
    {
        return number_format($this->realisasi_biaya, 0, ',', '.');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthDinas extends Model
{
    protected $table = 'auth_dinas';
    protected $primaryKey = 'id_pin';
    public $timestamps = false; // karena tabel tidak ada created_at/updated_at

    protected $fillable = ['pin'];
}

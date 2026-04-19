<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataAsisten extends Model
{
    use HasFactory;

    protected $table = 'data_asisten';

    protected $fillable = [
        'user_id',
        'nama',
        'nim',
        'prodi',
        'fakultas',
        'telepon',
        'aktif', // field status aktif/tidak aktif
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function asisten()
    {
        return $this->belongsTo(DataAsisten::class);
    }
}

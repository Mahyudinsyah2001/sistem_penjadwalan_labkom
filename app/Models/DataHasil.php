<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataHasil extends Model
{
    use HasFactory;

    protected $table = 'data_hasil';

    protected $fillable = [
        'asisten_id',
        'prodi',
        'mata_kuliah',
        'laboratorium_id',
        'hari',
        'jam',
        'semester',
        'angkatan',
        'tanggal',
        'keterangan',
    ];

    public function jadwal()
    {
        return $this->belongsTo(DataJadwal::class, 'jadwal_id');
    }
    public function asisten()
    {
        return $this->belongsTo(DataAsisten::class);
    }
    public function laboratorium()
    {
        return  $this->belongsTo(DataLaboratorium::class);
    }
}
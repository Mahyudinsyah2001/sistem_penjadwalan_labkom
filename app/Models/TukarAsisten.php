<?php
// app/Models/TukarAsisten.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TukarAsisten extends Model
{
    use HasFactory;
    protected $table = 'tukar_asisten';
    protected $fillable = [
        'jadwal_id',
        'asisten_lama_id',
        'asisten_pengganti_id',
        'status',
        'alasan_penolakan', // pastikan alasan_penolakan bisa diisi
    ];

    public function jadwal()
    {
        return $this->belongsTo(DataJadwal::class, 'jadwal_id');
    }
    public function asistenLama()
    {
        return $this->belongsTo(DataAsisten::class, 'asisten_lama_id');
    }
    public function asistenPengganti()
    {
        return $this->belongsTo(DataAsisten::class, 'asisten_pengganti_id');
    }
}

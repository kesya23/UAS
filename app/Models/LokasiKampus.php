<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiKampus extends Model
{
    protected $table = 'lokasi_kampus';
    protected $guarded = [];
    public function laporan() { return $this->hasMany(LaporanKehilangan::class, 'lokasi_id'); }
    public function temuan() { return $this->hasMany(BarangTemuan::class, 'lokasi_id'); }
}

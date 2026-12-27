<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKehilangan extends Model
{
    protected $table = 'laporan_kehilangan';
    protected $guarded = [];
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function kategori() { return $this->belongsTo(KategoriBarang::class, 'kategori_id'); }
    public function lokasi() { return $this->belongsTo(LokasiKampus::class, 'lokasi_id'); }
}

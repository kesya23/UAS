<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBarang extends Model
{
    protected $table = 'kategori_barang';
    protected $guarded = [];
    public function laporan() { return $this->hasMany(LaporanKehilangan::class, 'kategori_id'); }
    public function temuan() { return $this->hasMany(BarangTemuan::class, 'kategori_id'); }
}

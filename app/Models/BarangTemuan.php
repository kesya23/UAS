<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangTemuan extends Model
{
    protected $table = 'barang_temuan';
    protected $guarded = [];
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function kategori() { return $this->belongsTo(KategoriBarang::class, 'kategori_id'); }
    public function lokasi() { return $this->belongsTo(LokasiKampus::class, 'lokasi_id'); }
    public function klaim() { return $this->hasMany(KlaimBarang::class, 'barang_temuan_id'); }
}

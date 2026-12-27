<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerahTerima extends Model
{
    protected $table = 'serah_terima';
    protected $guarded = [];
    public function barang() { return $this->belongsTo(BarangTemuan::class, 'barang_temuan_id'); }
    public function klaim() { return $this->belongsTo(KlaimBarang::class, 'klaim_id'); }
    public function petugas() { return $this->belongsTo(User::class, 'petugas_id'); }
    public function penerima() { return $this->belongsTo(User::class, 'penerima_id'); }
}

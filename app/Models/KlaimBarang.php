<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KlaimBarang extends Model
{
    protected $table = 'klaim_barang';
    protected $guarded = [];
    public function barang() { return $this->belongsTo(BarangTemuan::class, 'barang_temuan_id'); }
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function serahTerima() { return $this->hasOne(SerahTerima::class, 'klaim_id'); }
}

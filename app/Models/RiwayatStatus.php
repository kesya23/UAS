<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';
    protected $guarded = [];
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public static function catat(string $jenis, int $id, ?string $lama, string $baru, ?string $ket = null): void
    {
        static::create(['user_id' => auth()->id(), 'jenis_barang' => $jenis, 'barang_id' => $id, 'status_sebelumnya' => $lama, 'status_baru' => $baru, 'keterangan' => $ket]);
    }
}

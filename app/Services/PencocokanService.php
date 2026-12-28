<?php
namespace App\Services;

use Illuminate\Support\Carbon;

class PencocokanService
{
    // Bobot: kategori 30, ciri 20, warna 15, merek 15, lokasi 10, tanggal 10.
    // Atribut kosong tidak dihitung; skor = poin / total bobot yang tersedia.
    public function hitung($hilang, $temu): int
    {
        $sama = fn ($a, $b) => mb_strtolower(trim($a)) === mb_strtolower(trim($b)) ? 1 : 0;
        $kata = fn ($s) => array_unique(preg_split('/\W+/u', mb_strtolower($s), -1, PREG_SPLIT_NO_EMPTY));
        $a = $kata($hilang->ciri_khusus);
        $hari = Carbon::parse($hilang->tanggal_kehilangan)->diffInDays(Carbon::parse($temu->tanggal_ditemukan), false);

        $nilai = [
            [30, $hilang->kategori_id == $temu->kategori_id ? 1 : 0],
            [20, $a ? count(array_intersect($a, $kata($temu->ciri_khusus))) / count($a) : null],
            [15, $sama($hilang->warna, $temu->warna)],
            [15, $hilang->merek && $temu->merek ? $sama($hilang->merek, $temu->merek) : null],
            [10, $hilang->lokasi_id == $temu->lokasi_id ? 1 : 0],
            // ditemukan sebelum hilang = tidak cocok; nilai turun bertahap selama 30 hari
            [10, $hari < 0 ? 0 : max(0, 1 - $hari / 30)],
        ];
        $poin = $total = 0;
        foreach ($nilai as [$bobot, $v]) if ($v !== null) { $poin += $bobot * $v; $total += $bobot; }
        return (int) round($poin / $total * 100);
    }
}

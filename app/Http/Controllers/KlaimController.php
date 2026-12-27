<?php
namespace App\Http\Controllers;

use App\Models\{BarangTemuan, KlaimBarang, RiwayatStatus, SerahTerima, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KlaimController extends Controller
{
    public function index(Request $req)
    {
        $u = auth()->user();
        $rows = KlaimBarang::with('barang', 'user')
            ->when($u->role === 'mahasiswa', fn ($q) => $q->where('user_id', $u->id))
            ->when($req->q, fn ($q, $s) => $q->whereHas('barang', fn ($b) => $b->where('nama_barang', 'like', "%$s%")))
            ->latest()->paginate(10)->withQueryString();
        $mahasiswa = $u->role === 'admin' ? User::where('role', 'mahasiswa')->orderBy('nama')->get() : collect();
        $tersedia = $u->role !== 'petugas' ? BarangTemuan::where('status', 'tersedia')->where('user_id', '!=', $u->id)->get() : collect();
        return view('klaim', compact('rows', 'mahasiswa', 'tersedia'));
    }

    public function store(Request $req)
    {
        $u = auth()->user();
        $d = $req->validate([
            'barang_temuan_id' => 'required|exists:barang_temuan,id',
            'user_id' => $u->role === 'admin' ? 'required|exists:users,id' : 'nullable',
            'bukti_kepemilikan' => 'required|min:10',
        ]);
        $d['user_id'] = $u->role === 'admin' ? $d['user_id'] : $u->id;
        $barang = BarangTemuan::findOrFail($d['barang_temuan_id']);
        if ($barang->status !== 'tersedia' || $barang->user_id == $d['user_id'] || $barang->klaim()->where('user_id', $d['user_id'])->where('status_klaim', 'diajukan')->exists())
            return back()->with('gagal', 'Klaim tidak dapat diajukan untuk barang ini.');
        KlaimBarang::create($d);
        return redirect()->route('klaim.index')->with('ok', 'Klaim berhasil diajukan.');
    }

    public function update(Request $req, KlaimBarang $klaim)
    {
        $klaim->update($req->validate(['bukti_kepemilikan' => 'required|min:10', 'catatan_petugas' => 'nullable']));
        return back()->with('ok', 'Klaim diperbarui.');
    }

    public function destroy(KlaimBarang $klaim)
    {
        if ($klaim->serahTerima) return back()->with('gagal', 'Klaim dengan serah terima tidak boleh dihapus.');
        DB::transaction(function () use ($klaim) {
            if ($klaim->status_klaim === 'disetujui') {
                RiwayatStatus::catat('temuan', $klaim->barang_temuan_id, 'diklaim', 'tersedia', 'Klaim dihapus admin');
                $klaim->barang->update(['status' => 'tersedia']);
            }
            $klaim->delete();
        });
        return back()->with('ok', 'Klaim dihapus.');
    }

    public function verifikasi(Request $req, KlaimBarang $klaim)
    {
        $d = $req->validate(['keputusan' => 'required|in:disetujui,ditolak', 'catatan_petugas' => 'required_if:keputusan,ditolak']);
        DB::transaction(function () use ($d, $klaim) {
            $barang = BarangTemuan::lockForUpdate()->findOrFail($klaim->barang_temuan_id);
            $klaim->refresh();
            abort_unless($klaim->status_klaim === 'diajukan', 422);
            $klaim->update(['status_klaim' => $d['keputusan'], 'catatan_petugas' => $d['catatan_petugas'] ?? null]);
            if ($d['keputusan'] === 'disetujui') {
                abort_unless($barang->status === 'tersedia', 422);
                $barang->klaim()->where('status_klaim', 'diajukan')->update(['status_klaim' => 'ditolak', 'catatan_petugas' => 'Klaim lain disetujui']);
                RiwayatStatus::catat('temuan', $barang->id, 'tersedia', 'diklaim');
                $barang->update(['status' => 'diklaim']);
            }
        });
        return back()->with('ok', 'Klaim diverifikasi.');
    }

    public function serah(Request $req)
    {
        $rows = SerahTerima::with('barang', 'penerima', 'petugas')
            ->when($req->q, fn ($q, $s) => $q->whereHas('barang', fn ($b) => $b->where('nama_barang', 'like', "%$s%")))
            ->latest()->paginate(10)->withQueryString();
        $siap = KlaimBarang::with('barang', 'user')->where('status_klaim', 'disetujui')->doesntHave('serahTerima')->get();
        return view('serah', compact('rows', 'siap'));
    }

    public function serahStore(Request $req, KlaimBarang $klaim)
    {
        $d = $req->validate(['tanggal_serah_terima' => 'required|date|before_or_equal:today', 'keterangan' => 'nullable']);
        DB::transaction(function () use ($d, $klaim) {
            $barang = BarangTemuan::lockForUpdate()->findOrFail($klaim->barang_temuan_id);
            abort_unless($klaim->status_klaim === 'disetujui' && $barang->status === 'diklaim', 422);
            SerahTerima::create($d + ['barang_temuan_id' => $barang->id, 'klaim_id' => $klaim->id, 'petugas_id' => auth()->id(), 'penerima_id' => $klaim->user_id]);
            RiwayatStatus::catat('temuan', $barang->id, 'diklaim', 'dikembalikan');
            $barang->update(['status' => 'dikembalikan']);
        });
        return back()->with('ok', 'Serah terima dicatat.');
    }
}

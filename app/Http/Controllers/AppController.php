<?php
namespace App\Http\Controllers;

use App\Models\{BarangTemuan, KategoriBarang, KlaimBarang, LaporanKehilangan, RiwayatStatus, SerahTerima};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AppController extends Controller
{
    public function beranda()
    {
        if (Auth::check()) return redirect()->route(auth()->user()->role.'.dashboard');
        $angka = ['Laporan kehilangan' => LaporanKehilangan::count(), 'Barang tersedia' => BarangTemuan::where('status', 'tersedia')->count(), 'Sudah kembali' => SerahTerima::count()];
        $terbaru = BarangTemuan::with('lokasi')->where('status', 'tersedia')->latest()->take(4)->get();
        return view('beranda', compact('angka', 'terbaru'));
    }

    public function login(Request $req)
    {
        $d = $req->validate(['username' => 'required', 'password' => 'required']);
        if (!Auth::attempt($d)) return back()->with('gagal', 'Username atau password salah.')->onlyInput('username');
        $req->session()->regenerate();
        return redirect()->route(auth()->user()->role.'.dashboard');
    }

    public function logout(Request $req)
    {
        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function dashboard()
    {
        $u = auth()->user();
        $milik = fn ($q) => $u->role === 'mahasiswa' ? $q->where('user_id', $u->id) : $q;
        $angka = [
            'Laporan kehilangan' => $milik(LaporanKehilangan::query())->count(),
            'Barang temuan' => $milik(BarangTemuan::query())->count(),
            'Klaim menunggu' => $milik(KlaimBarang::where('status_klaim', 'diajukan'))->count(),
            'Sudah dikembalikan' => $u->role === 'mahasiswa' ? SerahTerima::where('penerima_id', $u->id)->count() : SerahTerima::count(),
        ];
        $terbaru = BarangTemuan::with('lokasi')->where('status', 'tersedia')->latest()->take(4)->get();
        return view('dashboard', compact('angka', 'terbaru'));
    }

    public function riwayat(Request $req)
    {
        $u = auth()->user();
        $rows = RiwayatStatus::with('user')
            ->when($u->role === 'mahasiswa', fn ($q) => $q->where(fn ($w) => $w
                ->where(fn ($a) => $a->where('jenis_barang', 'kehilangan')->whereIn('barang_id', $u->laporanKehilangan()->select('id')))
                ->orWhere(fn ($a) => $a->where('jenis_barang', 'temuan')->whereIn('barang_id', $u->barangTemuan()->select('id')))))
            ->when($req->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('status_baru', 'like', "%$s%")->orWhere('jenis_barang', 'like', "%$s%")))
            ->latest('id')->paginate(15)->withQueryString();
        return view('riwayat', compact('rows'));
    }

    public function cocok()
    {
        $rows = LaporanKehilangan::with('kategori', 'user')->where('status', 'diverifikasi')->latest()->paginate(5);
        $temuan = BarangTemuan::where('status', 'tersedia')->whereIn('kategori_id', $rows->pluck('kategori_id'))->get()->groupBy('kategori_id');
        $skor = new \App\Services\PencocokanService;
        foreach ($rows as $l) $l->kandidat = ($temuan[$l->kategori_id] ?? collect())
            ->map(fn ($t) => ['barang' => $t, 'persen' => $skor->hitung($l, $t)])->sortByDesc('persen')->take(5);
        return view('cocok', compact('rows'));
    }

    public function laporan(Request $req)
    {
        $req->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date']);
        $f = fn ($q) => $q->when($req->dari, fn ($x, $v) => $x->whereDate('created_at', '>=', $v))->when($req->sampai, fn ($x, $v) => $x->whereDate('created_at', '<=', $v));
        $rekap = [];
        foreach (['Kehilangan' => [LaporanKehilangan::class, 'status'], 'Barang temuan' => [BarangTemuan::class, 'status'], 'Klaim' => [KlaimBarang::class, 'status_klaim']] as $nama => [$m, $kol])
            $rekap["$nama per status"] = $f($m::query())->selectRaw("$kol as k, count(*) as n")->groupBy($kol)->pluck('n', 'k');
        $rekap['Barang temuan per kategori'] = KategoriBarang::withCount(['temuan' => $f])->pluck('temuan_count', 'nama_kategori');
        $rekap['Serah terima'] = collect(['total' => $f(SerahTerima::query())->count()]);
        return view('laporan', compact('rekap'));
    }

    public function profil(Request $req)
    {
        $u = $req->user();
        $u->update($req->validate(['nama' => 'required|max:255', 'email' => ['nullable', 'email', Rule::unique('users')->ignore($u->id)], 'fakultas' => 'nullable|max:255', 'program_studi' => 'nullable|max:255']));
        return back()->with('ok', 'Profil diperbarui.');
    }

    public function password(Request $req)
    {
        $d = $req->validate(['password_lama' => 'required|current_password', 'password' => 'required|min:8|confirmed|different:password_lama']);
        $req->user()->update(['password' => $d['password']]);
        return back()->with('ok', 'Password berhasil diganti.');
    }
}

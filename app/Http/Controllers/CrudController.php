<?php
namespace App\Http\Controllers;

use App\Models\{KategoriBarang, LokasiKampus, RiwayatStatus};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash, Storage};
use Illuminate\Validation\Rule;

class CrudController extends Controller
{
    private function cfg(string $r): array
    {
        $c = config("crud.$r") ?? abort(404);
        abort_unless(in_array(auth()->user()->role, $c['roles']), 403);
        return $c;
    }

    private function query(string $r, array $c)
    {
        $q = $c['model']::query();
        $u = auth()->user();
        if (isset($c['role'])) $q->where('role', $c['role']);
        if ($u->role === 'mahasiswa' && $r === 'kehilangan') $q->where('user_id', $u->id);
        if ($u->role === 'mahasiswa' && $r === 'temuan') $q->where(fn ($w) => $w->where('status', 'tersedia')->orWhere('user_id', $u->id));
        return $q;
    }

    public static function bolehUbah(string $r, $row): bool
    {
        $u = auth()->user();
        return match ($u->role) {
            'petugas' => true,
            default => $row->user_id === $u->id && $row->status === 'menunggu',
        };
    }

    private function options(): array
    {
        return ['kategori' => KategoriBarang::orderBy('nama_kategori')->pluck('nama_kategori', 'id'),
                'lokasi' => LokasiKampus::orderBy('nama_lokasi')->pluck('nama_lokasi', 'id')];
    }

    public function index(Request $req, string $r)
    {
        $c = $this->cfg($r);
        $q = $this->query($r, $c);
        if ($s = $req->query('q')) {
            $cols = array_keys(array_filter($c['fields'], fn ($f) => in_array($f[1], ['text', 'email'])));
            $q->where(function ($w) use ($cols, $s) { foreach ($cols as $col) $w->orWhere($col, 'like', "%$s%"); });
        }
        if (isset($c['tanggal'])) {
            foreach (['kategori_id', 'lokasi_id'] as $f) if ($req->filled($f)) $q->where($f, $req->query($f));
            if ($req->filled('tanggal')) $q->whereDate($c['tanggal'], $req->query('tanggal'));
            if ($req->filled('status')) $q->where('status', $req->query('status'));
            if ($req->boolean('milik')) $q->where('user_id', auth()->id());
        }
        $rows = $q->latest()->paginate(10)->withQueryString();
        return view('index', compact('r', 'c', 'rows') + ['opts' => $this->options()]);
    }

    public function form(string $r, ?int $id = null)
    {
        $c = $this->cfg($r);
        $row = $id ? $this->query($r, $c)->findOrFail($id) : new $c['model'];
        if ($id) abort_unless(!isset($c['tanggal']) || self::bolehUbah($r, $row), 403);
        else abort_if($r === 'kehilangan' && auth()->user()->role === 'petugas', 403);
        return view('form', compact('r', 'c', 'row') + ['opts' => $this->options()]);
    }

    public function save(Request $req, string $r, ?int $id = null)
    {
        $c = $this->cfg($r);
        $row = $id ? $this->query($r, $c)->findOrFail($id) : new $c['model'];
        if (isset($c['tanggal'])) {
            if ($id) abort_unless(self::bolehUbah($r, $row), 403);
            else abort_if($r === 'kehilangan' && auth()->user()->role === 'petugas', 403);
        }
        $rules = array_map(fn ($f) => explode('|', $f[2]), $c['fields']);
        $unik = ['nim' => 'users', 'username' => 'users', 'email' => 'users', 'nama_kategori' => 'kategori_barang', 'nama_lokasi' => 'lokasi_kampus'];
        foreach ($unik as $f => $tabel) if (isset($rules[$f])) $rules[$f][] = Rule::unique($tabel, $f)->ignore($id);
        if (isset($rules['nim'])) $rules['nim'][] = Rule::unique('users', 'username')->ignore($id);
        if ($r === 'petugas' && !$id) $rules['password'] = ['required', 'min:8'];
        $data = $req->validate($rules);

        if (isset($c['role'])) {
            $data['role'] = $c['role'];
            if ($r === 'mahasiswa') {
                $data['username'] = $data['nim'];
                if (!$id) $data['password'] = Hash::make($data['nim']);
            } elseif (empty($data['password'])) unset($data['password']);
        }
        $lama = $row->foto;
        if ($req->hasFile('foto')) $data['foto'] = $req->file('foto')->store('foto', 'public');
        else unset($data['foto']);

        DB::transaction(function () use ($r, $c, $row, $data, $id) {
            if (isset($c['tanggal']) && !$id) {
                $data['user_id'] = auth()->id();
                $data['status'] = $r === 'temuan' && auth()->user()->role !== 'mahasiswa' ? 'tersedia' : 'menunggu';
            }
            $row->fill($data)->save();
            if (isset($c['tanggal']) && !$id) RiwayatStatus::catat($r, $row->id, null, $row->status, 'Laporan dibuat');
        });
        if (isset($data['foto']) && $lama) Storage::disk('public')->delete($lama);
        return redirect()->route('data.index', $r)->with('ok', 'Data berhasil disimpan.');
    }

    public function destroy(string $r, int $id)
    {
        $c = $this->cfg($r);
        $row = $this->query($r, $c)->findOrFail($id);
        if (isset($c['tanggal'])) abort_unless(self::bolehUbah($r, $row), 403);
        try { $row->delete(); }
        catch (QueryException) { return back()->with('gagal', 'Data tidak dapat dihapus karena masih digunakan data lain.'); }
        if ($row->foto) Storage::disk('public')->delete($row->foto);
        return back()->with('ok', 'Data berhasil dihapus.');
    }

    public function status(Request $req, string $r, int $id)
    {
        $c = $this->cfg($r);
        abort_unless(isset($c['alur']) && auth()->user()->role !== 'mahasiswa', 403);
        $baru = $req->input('status');
        DB::transaction(function () use ($r, $c, $id, $baru) {
            $row = $c['model']::lockForUpdate()->findOrFail($id);
            abort_unless(in_array($baru, $c['alur'][$row->status] ?? []), 422);
            RiwayatStatus::catat($r, $row->id, $row->status, $baru);
            $row->update(['status' => $baru]);
        });
        return back()->with('ok', 'Status diperbarui.');
    }
}

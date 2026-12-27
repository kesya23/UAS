<?php
namespace Database\Seeders;

use App\Models\{KategoriBarang, LokasiKampus, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin' => 'Administrator', 'petugas' => 'Petugas Lost & Found'] as $u => $nama)
            User::firstOrCreate(['username' => $u], ['nama' => $nama, 'role' => $u, 'password' => $u.'12345']);
        foreach (['0401234567' => 'Mahasiswa Contoh 1', '0701232001' => 'Mahasiswa Contoh 2', '0501232002' => 'Mahasiswa Contoh 3'] as $nim => $nama) {
            $nim = str_pad((string) $nim, 10, '0', STR_PAD_LEFT);
            User::firstOrCreate(['username' => $nim], ['nim' => $nim, 'nama' => $nama, 'role' => 'mahasiswa', 'password' => $nim]);
        }
        foreach (['Elektronik', 'Dokumen/Kartu', 'Kunci', 'Tas/Dompet', 'Pakaian', 'Buku', 'Lainnya'] as $n) KategoriBarang::firstOrCreate(['nama_kategori' => $n]);
        foreach (['Gedung Perkuliahan', 'Perpustakaan', 'Masjid', 'Kantin', 'Parkiran', 'Gedung Rektorat'] as $n) LokasiKampus::firstOrCreate(['nama_lokasi' => $n]);
    }
}

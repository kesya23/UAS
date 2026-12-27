<?php
// field => [label, tipe, aturan validasi]
$barang = fn (string $tgl, string $labelTgl, string $teks, string $labelTeks) => [
    'nama_barang' => ['Nama Barang', 'text', 'required|max:255'],
    'kategori_id' => ['Kategori', 'kategori', 'required|exists:kategori_barang,id'],
    'warna' => ['Warna', 'text', 'required|max:50'],
    'merek' => ['Merek', 'text', 'nullable|max:100'],
    'ciri_khusus' => ['Ciri Khusus', 'textarea', 'required'],
    'lokasi_id' => ['Lokasi', 'lokasi', 'required|exists:lokasi_kampus,id'],
    $tgl => [$labelTgl, 'date', 'required|date|before_or_equal:today'],
    $teks => [$labelTeks, 'textarea', 'required'],
    'foto' => ['Foto', 'file', 'nullable|image|max:2048'],
];
$semua = ['admin', 'petugas', 'mahasiswa'];

return [
    'mahasiswa' => ['judul' => 'Data Mahasiswa', 'model' => \App\Models\User::class, 'role' => 'mahasiswa', 'roles' => ['admin'], 'fields' => [
        'nim' => ['NIM', 'text', 'required|digits_between:8,20'],
        'nama' => ['Nama', 'text', 'required|max:255'],
        'email' => ['Email', 'email', 'nullable|email'],
        'fakultas' => ['Fakultas', 'text', 'nullable|max:255'],
        'program_studi' => ['Program Studi', 'text', 'nullable|max:255'],
    ]],
    'petugas' => ['judul' => 'Data Petugas', 'model' => \App\Models\User::class, 'role' => 'petugas', 'roles' => ['admin'], 'fields' => [
        'username' => ['Username', 'text', 'required|alpha_dash|max:50'],
        'nama' => ['Nama', 'text', 'required|max:255'],
        'email' => ['Email', 'email', 'nullable|email'],
        'password' => ['Password', 'password', 'nullable|min:8'],
    ]],
    'kategori' => ['judul' => 'Kategori Barang', 'model' => \App\Models\KategoriBarang::class, 'roles' => ['admin'], 'fields' => [
        'nama_kategori' => ['Nama Kategori', 'text', 'required|max:100'],
        'deskripsi' => ['Deskripsi', 'textarea', 'nullable'],
    ]],
    'lokasi' => ['judul' => 'Lokasi Kampus', 'model' => \App\Models\LokasiKampus::class, 'roles' => ['admin'], 'fields' => [
        'nama_lokasi' => ['Nama Lokasi', 'text', 'required|max:100'],
        'keterangan' => ['Keterangan', 'textarea', 'nullable'],
    ]],
    'kehilangan' => ['judul' => 'Laporan Kehilangan', 'model' => \App\Models\LaporanKehilangan::class, 'roles' => $semua, 'tanggal' => 'tanggal_kehilangan',
        'alur' => ['menunggu' => ['diverifikasi', 'ditolak'], 'diverifikasi' => ['ditemukan', 'selesai'], 'ditemukan' => ['selesai']],
        'fields' => $barang('tanggal_kehilangan', 'Tanggal Kehilangan', 'deskripsi', 'Deskripsi')],
    'temuan' => ['judul' => 'Barang Temuan', 'model' => \App\Models\BarangTemuan::class, 'roles' => $semua, 'tanggal' => 'tanggal_ditemukan',
        'alur' => ['menunggu' => ['tersedia', 'ditolak']],
        'fields' => $barang('tanggal_ditemukan', 'Tanggal Ditemukan', 'kondisi', 'Kondisi Barang')],
];

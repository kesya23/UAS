<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('username')->unique();
            $t->string('nim', 20)->nullable()->unique();
            $t->string('nama');
            $t->string('email')->nullable()->unique();
            $t->string('password');
            $t->enum('role', ['mahasiswa', 'petugas', 'admin']);
            $t->string('fakultas')->nullable();
            $t->string('program_studi')->nullable();
            $t->rememberToken();
            $t->timestamps();
        });
        Schema::create('sessions', function (Blueprint $t) {
            $t->string('id')->primary();
            $t->foreignId('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('payload');
            $t->integer('last_activity')->index();
        });
        Schema::create('kategori_barang', function (Blueprint $t) {
            $t->id();
            $t->string('nama_kategori', 100)->unique();
            $t->text('deskripsi')->nullable();
            $t->timestamps();
        });
        Schema::create('lokasi_kampus', function (Blueprint $t) {
            $t->id();
            $t->string('nama_lokasi', 100)->unique();
            $t->text('keterangan')->nullable();
            $t->timestamps();
        });
        foreach (['laporan_kehilangan' => ['tanggal_kehilangan', 'deskripsi'], 'barang_temuan' => ['tanggal_ditemukan', 'kondisi']] as $nama => [$tgl, $teks]) {
            Schema::create($nama, function (Blueprint $t) use ($tgl, $teks) {
                $t->id();
                $t->foreignId('user_id')->constrained('users')->restrictOnDelete();
                $t->foreignId('kategori_id')->constrained('kategori_barang')->restrictOnDelete();
                $t->foreignId('lokasi_id')->constrained('lokasi_kampus')->restrictOnDelete();
                $t->string('nama_barang');
                $t->string('warna', 50);
                $t->string('merek', 100)->nullable();
                $t->text('ciri_khusus');
                $t->date($tgl);
                $t->text($teks);
                $t->string('foto')->nullable();
                $t->string('status', 20)->default('menunggu')->index();
                $t->timestamps();
            });
        }
        Schema::create('klaim_barang', function (Blueprint $t) {
            $t->id();
            $t->foreignId('barang_temuan_id')->constrained('barang_temuan')->restrictOnDelete();
            $t->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $t->text('bukti_kepemilikan');
            $t->string('status_klaim', 20)->default('diajukan');
            $t->text('catatan_petugas')->nullable();
            $t->timestamps();
        });
        Schema::create('serah_terima', function (Blueprint $t) {
            $t->id();
            $t->foreignId('barang_temuan_id')->unique()->constrained('barang_temuan')->restrictOnDelete();
            $t->foreignId('klaim_id')->unique()->constrained('klaim_barang')->restrictOnDelete();
            $t->foreignId('petugas_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('penerima_id')->constrained('users')->restrictOnDelete();
            $t->date('tanggal_serah_terima');
            $t->text('keterangan')->nullable();
            $t->timestamps();
        });
        Schema::create('riwayat_status', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $t->string('jenis_barang', 20);
            $t->unsignedBigInteger('barang_id');
            $t->string('status_sebelumnya', 20)->nullable();
            $t->string('status_baru', 20);
            $t->text('keterangan')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['riwayat_status','serah_terima','klaim_barang','barang_temuan','laporan_kehilangan','lokasi_kampus','kategori_barang','sessions','users'] as $t) Schema::dropIfExists($t);
    }
};

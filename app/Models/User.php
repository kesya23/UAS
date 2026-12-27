<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['username','nim','nama','email','password','role','fakultas','program_studi'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['password' => 'hashed']; }

    public function laporanKehilangan() { return $this->hasMany(LaporanKehilangan::class); }
    public function barangTemuan() { return $this->hasMany(BarangTemuan::class); }
    public function klaim() { return $this->hasMany(KlaimBarang::class); }
}

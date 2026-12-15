<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\JenisSimpanan;
use App\Models\TransaksiSimpanan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Uji Petugas & Pimpinan (password: password)
        User::create([
            'name' => 'Petugas Koperasi',
            'email' => 'petugas@koperasi.test',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Pimpinan Koperasi',
            'email' => 'pimpinan@koperasi.test',
            'password' => Hash::make('password'),
            'role' => 'pimpinan',
            'email_verified_at' => now(),
        ]);

        // 2. Data Master Jenis Simpanan
        $pokok = JenisSimpanan::create([
            'kode_jenis' => 'SP',
            'nama_jenis' => 'Simpanan Pokok',
            'nominal_default' => 100000,
            'bisa_ditarik' => false,
        ]);

        JenisSimpanan::create([
            'kode_jenis' => 'SW',
            'nama_jenis' => 'Simpanan Wajib',
            'nominal_default' => 50000,
            'bisa_ditarik' => false,
        ]);

        $sukarela = JenisSimpanan::create([
            'kode_jenis' => 'SS',
            'nama_jenis' => 'Simpanan Sukarela',
            'nominal_default' => 0,
            'bisa_ditarik' => true,
        ]);

        // 3. Data Master Anggota
        $budi = Anggota::create([
            'kode_anggota' => 'A001',
            'nama' => 'Budi Santoso',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 10, Bandung',
            'status' => 'aktif',
        ]);

        $siti = Anggota::create([
            'kode_anggota' => 'A002',
            'nama' => 'Siti Aminah',
            'no_hp' => '081298765432',
            'alamat' => 'Jl. Asia Afrika No. 25, Bandung',
            'status' => 'aktif',
        ]);

        // 4. Transaksi Awal Simulasi
        TransaksiSimpanan::create([
            'no_transaksi' => 'TRX-' . now()->format('Ymd') . '0001',
            'anggota_id' => $budi->id,
            'jenis_simpanan_id' => $sukarela->id,
            'tanggal' => now()->toDateString(),
            'jenis_transaksi' => 'setor',
            'nominal' => 300000,
            'keterangan' => 'Setoran awal simpanan sukarela',
        ]);

        TransaksiSimpanan::create([
            'no_transaksi' => 'TRX-' . now()->format('Ymd') . '0002',
            'anggota_id' => $siti->id,
            'jenis_simpanan_id' => $pokok->id,
            'tanggal' => now()->toDateString(),
            'jenis_transaksi' => 'setor',
            'nominal' => 100000,
            'keterangan' => 'Setoran simpanan pokok anggota baru',
        ]);
    }
}
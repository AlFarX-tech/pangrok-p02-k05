<?php

namespace Database\Seeders;

use App\Models\Komoditas;
use App\Models\Pasar;
use App\Models\PencatatanHarga;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Isi data awal untuk uji coba PANGROK.
     * Memakai updateOrCreate agar aman dijalankan berulang kali.
     */
    public function run(): void
    {
        // 1. Akun uji petugas & pimpinan
        $petugas = User::updateOrCreate(
            ['email' => 'petugas@ukri.test'],
            [
                'name' => 'Petugas Pasar',
                'password' => Hash::make('password123'),
                'role' => 'petugas',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pimpinan@ukri.test'],
            [
                'name' => 'Pimpinan Dinas',
                'password' => Hash::make('password123'),
                'role' => 'pimpinan',
            ]
        );

        // 2. Master komoditas awal
        $cabai = Komoditas::updateOrCreate(
            ['nama_komoditas' => 'Cabai Rawit Merah'],
            [
                'satuan' => 'kg',
                'kategori' => 'Bumbu & Sayuran',
            ]
        );

        // 3. Master pasar tradisional awal (Kota Bandung)
        $kosambi = Pasar::updateOrCreate(
            ['nama_pasar' => 'Pasar Kosambi'],
            [
                'alamat' => 'Jl. Ahmad Yani No. 221-223',
                'kecamatan' => 'Sumur Bandung',
            ]
        );

        $caringin = Pasar::updateOrCreate(
            ['nama_pasar' => 'Pasar Caringin'],
            [
                'alamat' => 'Jl. Soekarno-Hatta No. 220',
                'kecamatan' => 'Babakan Ciparay',
            ]
        );

        // 4. Data transaksi harga awal (contoh kenaikan harga & pembanding pasar)
        $kemarin = Carbon::today()->subDay()->toDateString();
        $hariIni = Carbon::today()->toDateString();

        // Pasar Kosambi: 40.000 (kemarin) -> 50.000 (hari ini)
        PencatatanHarga::updateOrCreate(
            [
                'pasar_id' => $kosambi->id,
                'komoditas_id' => $cabai->id,
                'tanggal' => $kemarin,
            ],
            [
                'user_id' => $petugas->id,
                'harga' => 40000,
            ]
        );

        PencatatanHarga::updateOrCreate(
            [
                'pasar_id' => $kosambi->id,
                'komoditas_id' => $cabai->id,
                'tanggal' => $hariIni,
            ],
            [
                'user_id' => $petugas->id,
                'harga' => 50000,
            ]
        );

        // Pasar Caringin: 45.000 (hari ini)
        PencatatanHarga::updateOrCreate(
            [
                'pasar_id' => $caringin->id,
                'komoditas_id' => $cabai->id,
                'tanggal' => $hariIni,
            ],
            [
                'user_id' => $petugas->id,
                'harga' => 45000,
            ]
        );
    }
}

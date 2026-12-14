<?php

namespace Database\Seeders;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserPeranSeeder::class);

        $peralatanList = [
            [
                'kode_alat' => 'LAB-001',
                'nama_alat' => 'Mikrokontroler Arduino Uno R4 WiFi Kit',
                'kategori' => 'IoT & Embedded',
                'stok' => 12,
                'kondisi' => 'baik',
            ],
            [
                'kode_alat' => 'LAB-002',
                'nama_alat' => 'Router MikroTik hAP ac2 Dual-Band',
                'kategori' => 'Jaringan Komputer',
                'stok' => 8,
                'kondisi' => 'baik',
            ],
            [
                'kode_alat' => 'LAB-003',
                'nama_alat' => 'Proyektor Epson EB-X51 XGA',
                'kategori' => 'Multimedia',
                'stok' => 4,
                'kondisi' => 'baik',
            ],
            [
                'kode_alat' => 'LAB-004',
                'nama_alat' => 'Oscilloscope Digital Rigol DS1054Z',
                'kategori' => 'Elektronika',
                'stok' => 3,
                'kondisi' => 'rusak_ringan',
            ],
            [
                'kode_alat' => 'LAB-005',
                'nama_alat' => 'Raspberry Pi 5 8GB Starter Pack',
                'kategori' => 'IoT & Embedded',
                'stok' => 6,
                'kondisi' => 'baik',
            ],
        ];

        foreach ($peralatanList as $item) {
            Peralatan::updateOrCreate(
                ['kode_alat' => $item['kode_alat']],
                $item
            );
        }

        $vincent = User::where('email', 'vincent@lab.test')->first();
        $nadia = User::where('email', 'nadia@lab.test')->first();
        $arduino = Peralatan::where('kode_alat', 'LAB-001')->first();
        $mikrotik = Peralatan::where('kode_alat', 'LAB-002')->first();
        $proyektor = Peralatan::where('kode_alat', 'LAB-003')->first();
        $raspi = Peralatan::where('kode_alat', 'LAB-005')->first();

        if (TransaksiPeminjaman::count() === 0 && $vincent && $nadia) {
            TransaksiPeminjaman::create([
                'user_id' => $vincent->id,
                'peralatan_id' => $arduino->id,
                'jumlah' => 2,
                'tanggal_pinjam' => '2026-12-12',
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ]);

            TransaksiPeminjaman::create([
                'user_id' => $vincent->id,
                'peralatan_id' => $proyektor->id,
                'jumlah' => 1,
                'tanggal_pinjam' => '2026-12-10',
                'tanggal_kembali' => '2026-12-11',
                'status' => 'dikembalikan',
            ]);

            TransaksiPeminjaman::create([
                'user_id' => $nadia->id,
                'peralatan_id' => $mikrotik->id,
                'jumlah' => 2,
                'tanggal_pinjam' => '2026-12-13',
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ]);

            TransaksiPeminjaman::create([
                'user_id' => $nadia->id,
                'peralatan_id' => $raspi->id,
                'jumlah' => 1,
                'tanggal_pinjam' => '2026-12-09',
                'tanggal_kembali' => '2026-12-11',
                'status' => 'dikembalikan',
            ]);
        }
    }
}

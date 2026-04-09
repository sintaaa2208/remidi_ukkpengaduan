<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Kategori;
use App\Models\Aspirasi;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        // Create admin user
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create categories
        $kategori = [
            'Ruang Kelas',
            'Ruang Perpustakaan',
            'Ruang Laboratorium',
            'Ruang Olahraga',
            'Kamar Mandi',
            'Kantin Sekolah',
            'Peralatan Sekolah',
            'Fasilitas Umum',
        ];

        foreach ($kategori as $kat) {
            Kategori::create(['ket_kategori' => $kat]);
        }

        // Create sample students
        $siswas = [
            ['nis' => 1005676871, 'nama_siswa' => 'Sinta ambar wulan', 'kelas' => 'X A', 'email' => 'ahmad@student.com'],
            ['nis' => 1004567772, 'nama_siswa' => 'sepila lingga aulia', 'kelas' => 'X A', 'email' => 'budi@student.com'],
            ['nis' => 1005467893, 'nama_siswa' => 'silvia aisyatul', 'kelas' => 'X B', 'email' => 'citra@student.com'],
           
            
        ];

        foreach ($siswas as $siswa) {
            Siswa::create($siswa);
        }

        // Create sample aspirations
        $aspirations = [
            [
                'nis' => 10046781,
                'id_kategori' => 1,
                'lokasi' => 'Ruang Kelas X A',
                'ket' => 'Pintu rusak dan perlu perbaikan',
                'status' => 'Selesai',
                'feedback' => null,
            ],
            [
                
                'nis' => 1004672,
                'id_kategori' => 2,
                'lokasi' => 'Perpustakaan Lantai 2',
                'ket' => 'Rak buku perlu ditambah',
                'status' => 'Proses',
                'feedback' => null,
            ],
            [
                
                'nis' => 10456703,
                'id_kategori' => 3,
                'lokasi' => 'Lab IPA',
                'ket' => 'Beberapa peralatan praktikum hilang',
                'status' => 'Menunggu',
                'feedback' => null,
            ],
            [
            
                'nis' => 1567888004,
                'id_kategori' => 5,
                'lokasi' => 'Kamar Mandi Lantai 1',
                'ket' => 'Kran air bocor dan perlu ganti',
                'status' => 'Proses',
                'feedback' => null,
            ],
            [
                'nis' => 154678005,
                'id_kategori' => 4,
                'lokasi' => 'Lapangan Olahraga',
                'ket' => 'Jaring bola voli rusak',
                'status' => 'Selesai',
                'feedback' => 4,
            ],
        ];

        foreach ($aspirations as $aspiration) {
            Aspirasi::create($aspiration);
        }
    }
}

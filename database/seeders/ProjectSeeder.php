<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('project_technology')->delete();
        Project::withTrashed()->forceDelete();

        $categories = Category::pluck('id');
        $technologies = Technology::pluck('id');

        $projects = [
            [
                'title' => 'Website Portfolio Pribadi',
                'description' => 'Website portfolio pribadi untuk menampilkan profil, pengalaman, serta daftar project yang pernah dikerjakan.',
                'tech' => 'HTML · CSS · JavaScript · Laravel',
                'author' => 'Haidar Daffa',
                'price' => 1500000,
            ],
            [
                'title' => 'Sistem Manajemen Data Buku',
                'description' => 'Aplikasi web CRUD untuk mengelola katalog buku, penulis, harga, dan stok di perpustakaan kampus.',
                'tech' => 'Laravel · PHP · MySQL',
                'author' => 'Haidar Daffa',
                'price' => 2750000,
            ],
            [
                'title' => 'Modern Landing Page SaaS',
                'description' => 'Landing page responsif dengan fokus pada tata letak antarmuka yang bersih dan performa cepat.',
                'tech' => 'HTML · CSS · JavaScript',
                'author' => 'Raka Pratama',
                'price' => 1200000,
            ],
            [
                'title' => 'Portal Berita Kampus',
                'description' => 'Portal informasi mahasiswa dengan fitur kategori berita, pencarian artikel, dan panel editor.',
                'tech' => 'Laravel · Blade · Tailwind',
                'author' => 'Nadia Putri',
                'price' => 3200000,
            ],
            [
                'title' => 'Aplikasi Kasir Toko Sederhana',
                'description' => 'Sistem point of sale ringan untuk mencatat transaksi harian, diskon, dan rekap laporan penjualan.',
                'tech' => 'PHP · Laravel · SQLite',
                'author' => 'Bima Sakti',
                'price' => 4500000,
            ],
            [
                'title' => 'Dashboard Monitoring Inventaris',
                'description' => 'Dashboard pemantauan barang masuk dan keluar lengkap dengan ringkasan stok minimum.',
                'tech' => 'Laravel · Chart.js · MySQL',
                'author' => 'Haidar Daffa',
                'price' => 3800000,
            ],
            [
                'title' => 'Web Pendaftaran Event Seminar',
                'description' => 'Formulir registrasi peserta seminar dengan validasi kuota otomatis dan cetak tiket digital.',
                'tech' => 'Laravel · Blade · CSS',
                'author' => 'Nadia Putri',
                'price' => 2100000,
            ],
            [
                'title' => 'Sistem Informasi Klinik Pratama',
                'description' => 'Aplikasi pencatatan jadwal dokter, antrean pasien, dan rekam medis dasar berbasis web.',
                'tech' => 'Laravel · PHP · PostgreSQL',
                'author' => 'Bima Sakti',
                'price' => 6500000,
            ],
            [
                'title' => 'Katalog Produk UMKM Kuliner',
                'description' => 'Etalase digital untuk menampilkan menu makanan lokal lengkap dengan harga dan tautan pemesanan.',
                'tech' => 'HTML · CSS · Laravel',
                'author' => 'Raka Pratama',
                'price' => 1750000,
            ],
            [
                'title' => 'Aplikasi Catatan Keuangan Mahasiswa',
                'description' => 'Pelacak pemasukan dan pengeluaran bulanan dengan statistik ringkas kategori belanja.',
                'tech' => 'Laravel · Vite · JavaScript',
                'author' => 'Salsa Aulia',
                'price' => 1900000,
            ],
            [
                'title' => 'Sistem Peminjaman Ruangan Fakultas',
                'description' => 'Aplikasi pengajuan jadwal ruang kelas dan laboratorium agar tidak terjadi bentrok penggunaan.',
                'tech' => 'Laravel · PHP · MySQL',
                'author' => 'Haidar Daffa',
                'price' => 3400000,
            ],
            [
                'title' => 'Web Profil Organisasi Mahasiswa',
                'description' => 'Website profil himpunan mahasiswa berisi struktur pengurus, program kerja, dan galeri kegiatan.',
                'tech' => 'HTML · CSS · Blade',
                'author' => 'Salsa Aulia',
                'price' => 1350000,
            ],
            [
                'title' => 'Sistem Review Film Komunitas',
                'description' => 'Platform berbagi ulasan dan rating film antar anggota komunitas pecinta sinema.',
                'tech' => 'Laravel · Blade · SQLite',
                'author' => 'Raka Pratama',
                'price' => 2600000,
            ],
            [
                'title' => 'Aplikasi Presensi Magang Harian',
                'description' => 'Pencatatan kehadiran dan logbook aktivitas harian mahasiswa magang beserta persetujuan pembimbing.',
                'tech' => 'Laravel · PHP · MySQL',
                'author' => 'Nadia Putri',
                'price' => 4100000,
            ],
            [
                'title' => 'Marketplace Jasa Desain Grafis',
                'description' => 'Platform penghubung desainer lepas dengan klien untuk pemesanan poster, logo, dan ilustrasi.',
                'tech' => 'Laravel · Tailwind · MySQL',
                'author' => 'Bima Sakti',
                'price' => 5800000,
            ],
            [
                'title' => 'Sistem Pengelolaan Tugas Kelompok',
                'description' => 'Papan daftar tugas sederhana untuk memantau progres pengerjaan proyek mata kuliah.',
                'tech' => 'Laravel · JavaScript · CSS',
                'author' => 'Salsa Aulia',
                'price' => 2300000,
            ],
            [
                'title' => 'Web Galeri Fotografi Alam',
                'description' => 'Galeri foto beresolusi tinggi dengan pengelompokan lokasi pemotretan dan informasi kamera.',
                'tech' => 'HTML · CSS · Laravel',
                'author' => 'Raka Pratama',
                'price' => 1650000,
            ],
            [
                'title' => 'Aplikasi Reservasi Meja Kafe',
                'description' => 'Sistem pemesanan tempat duduk kafe secara daring lengkap dengan pilihan jam kedatangan.',
                'tech' => 'Laravel · PHP · SQLite',
                'author' => 'Haidar Daffa',
                'price' => 2950000,
            ],
            [
                'title' => 'Portal Lowongan Magang Vokasi',
                'description' => 'Daftar informasi lowongan magang dari mitra industri dengan filter bidang keahlian.',
                'tech' => 'Laravel · Blade · MySQL',
                'author' => 'Nadia Putri',
                'price' => 4750000,
            ],
            [
                'title' => 'Sistem Pengaduan Fasilitas Kampus',
                'description' => 'Layanan pelaporan kerusakan fasilitas gedung kampus beserta status tindak lanjut teknisi.',
                'tech' => 'Laravel · PHP · PostgreSQL',
                'author' => 'Bima Sakti',
                'price' => 5200000,
            ],
        ];

        foreach ($projects as $index => $project) {
            $project['slug'] = Str::slug($project['title']);
            $project['category_id'] = $categories->isNotEmpty() ? $categories[$index % $categories->count()] : null;
            $project['short_description'] = str($project['description'])->limit(90)->toString();
            $project['project_date'] = now()->subDays($index * 7)->toDateString();
            $project['is_featured'] = $index < 3;

            $created = Project::create($project);

            if ($technologies->isNotEmpty()) {
                $created->technologies()->sync($technologies->random(min(2, $technologies->count()))->all());
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DatasetProjectSeeder extends Seeder
{
    /**
     * Seed projects, thumbnails, and gallery images from dataset/UI2App-dataset.
     */
    public function run(): void
    {
        $datasetDir = base_path('dataset/UI2App-dataset');
        $categoriesCsv = $datasetDir . '/application_categories.csv';
        $manifestCsv = $datasetDir . '/reference_apps_manifest.csv';
        $screenshotsDir = $datasetDir . '/screenshots';

        if (!is_file($categoriesCsv) || !is_file($manifestCsv) || !is_dir($screenshotsDir)) {
            $this->command?->error('Dataset UI2App-dataset tidak ditemukan.');

            return;
        }

        // Bersihkan data project & file upload sebelumnya
        DB::table('project_technology')->delete();
        ProjectImage::query()->delete();
        Project::withTrashed()->forceDelete();

        $thumbStorage = storage_path('app/public/projects/thumbnails');
        $galleryStorage = storage_path('app/public/projects/gallery');
        File::deleteDirectory($thumbStorage);
        File::deleteDirectory($galleryStorage);
        File::ensureDirectoryExists($thumbStorage);
        File::ensureDirectoryExists($galleryStorage);

        // Pastikan kategori & teknologi tersedia
        $categoryMap = [];
        foreach (['Web Application', 'Landing Page', 'Dashboard', 'API Service'] as $name) {
            $cat = Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
            $categoryMap[$name] = $cat->id;
        }

        $techIds = [];
        foreach (['Laravel', 'PHP', 'JavaScript', 'MySQL', 'Tailwind CSS'] as $name) {
            $tech = Technology::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
            $techIds[$name] = $tech->id;
        }

        // Baca manifest GitHub URL
        $githubUrls = [];
        if (($handle = fopen($manifestCsv, 'r')) !== false) {
            fgetcsv($handle); // header
            while (($row = fgetcsv($handle)) !== false) {
                if (!empty($row[0])) {
                    $githubUrls[$row[0]] = $row[1] ?? null;
                }
            }
            fclose($handle);
        }

        // Daftar nama penulis Indonesia
        $indonesianAuthors = [
            'Haidar Daffa',
            'Raka Pratama',
            'Nadia Putri',
            'Bima Sakti',
            'Salsa Aulia',
            'Bagas Saputra',
            'Alya Ramadhani',
            'Dimas Prakoso',
            'Tari Lestari',
            'Fajar Nugroho',
            'Rizky Ramadhan',
            'Putri Maharani',
            'Gilang Permana',
            'Intan Kusuma',
            'Yoga Aditya',
            'Dewi Anggraini',
            'Arif Hidayat',
            'Citra Wulandari',
            'Reza Mahendra',
            'Laras Puspita',
        ];

        $subcategoryTaglines = [
            'Online Stores' => 'Katalog produk interaktif dengan keranjang belanja dan alur checkout ringkas.',
            'Publishing & Docs' => 'Portal artikel dan dokumentasi teknis dengan navigasi terstruktur.',
            'General Administration' => 'Panel kontrol terpadu untuk memantau metrik dan aktivitas harian.',
            'Personal Sites' => 'Website profil dan portofolio responsif untuk menampilkan karya unggulan.',
            'Marketing Sites' => 'Halaman promosi produk yang fokus pada konversi dan kecepatan akses.',
            'Markets & Booking' => 'Aplikasi marketplace dan pemesanan daring dengan pencarian instan.',
            'Business Management' => 'Sistem pengelolaan klien, penawaran, dan alur kerja bisnis.',
            'Integrated Workspaces' => 'Ruang kerja kolaboratif dengan kalender, analitik, dan manajemen tugas.',
            'Analytics & Monitoring' => 'Dashboard pemantauan data real-time lewat grafik dan tabel interaktif.',
            'Task-focused Apps' => 'Aplikasi produktivitas harian dengan antarmuka ringan dan fokus pada tugas.',
        ];

        $subcategoryDescriptions = [
            'Online Stores' => 'Dibangun dengan struktur komponen modular, filter kategori cepat, serta manajemen keranjang yang responsif di berbagai ukuran layar.',
            'Publishing & Docs' => 'Menyajikan daftar konten terindeks, pencarian artikel instan, serta tata letak baca yang nyaman untuk perangkat desktop maupun seluler.',
            'General Administration' => 'Dilengkapi ringkasan statistik, manajemen pengguna, tabel data terpaginasi, dan kontrol akses berbasis peran.',
            'Personal Sites' => 'Menggabungkan halaman profil, daftar pengalaman, galeri proyek, dan formulir kontak dalam tampilan yang bersih.',
            'Marketing Sites' => 'Menghadirkan bagian hero, sorotan fitur, paket harga, serta testimoni pelanggan yang tersusun rapi dan mudah dikustomisasi.',
            'Markets & Booking' => 'Mendukung penelusuran penawaran, filter multi-kriteria, riwayat transaksi, dan konfirmasi pemesanan secara langsung.',
            'Business Management' => 'Membantu tim memantau prospek penjualan, status proyek, serta laporan performa berkala dari satu antarmuka.',
            'Integrated Workspaces' => 'Menyatukan papan kanban, jadwal tim, dan catatan aktivitas agar kolaborasi antar anggota berjalan lebih terarah.',
            'Analytics & Monitoring' => 'Menampilkan visualisasi metrik utama, perbandingan periode, dan log sistem yang mudah diaudit kapan saja.',
            'Task-focused Apps' => 'Dirancang dengan pintasan cepat, status progres yang jelas, serta pembaruan tampilan instan tanpa memuat ulang halaman.',
        ];

        $rows = [];
        if (($handle = fopen($categoriesCsv, 'r')) !== false) {
            fgetcsv($handle); // header
            while (($row = fgetcsv($handle)) !== false) {
                if (!empty($row[0])) {
                    $rows[] = [
                        'app_id' => $row[0],
                        'category' => $row[1] ?? 'Specialty',
                        'subcategory' => $row[2] ?? 'General Administration',
                    ];
                }
            }
            fclose($handle);
        }

        foreach ($rows as $index => $item) {
            $appId = $item['app_id'];
            $appFolder = $screenshotsDir . '/' . $appId;
            if (!is_dir($appFolder)) {
                continue;
            }

            $images = collect(File::files($appFolder))
                ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['png', 'jpg', 'jpeg', 'webp'], true))
                ->sortBy(fn ($file) => $file->getFilename())
                ->values();

            if ($images->isEmpty()) {
                continue;
            }

            // Format judul bersih dari app_id (mis. 63_nextadmin-dashboard -> Nextadmin Dashboard)
            $cleanSlugName = preg_replace('/^\d+_/', '', $appId);
            $title = Str::of($cleanSlugName)->replace(['-', '_'], ' ')->title()->toString();

            // Map kategori dataset ke kategori aplikasi
            $mappedCategory = match ($item['category']) {
                'Admin' => 'Dashboard',
                'Commerce' => ($item['subcategory'] === 'Marketing Sites' ? 'Landing Page' : 'Web Application'),
                'Content' => ($item['subcategory'] === 'Personal Sites' ? 'Landing Page' : 'Web Application'),
                default => 'Web Application',
            };

            $author = $indonesianAuthors[$index % count($indonesianAuthors)];
            $shortDesc = $subcategoryTaglines[$item['subcategory']]
                ?? 'Aplikasi web modern dengan antarmuka responsif dan struktur komponen rapi.';
            $detailBody = $subcategoryDescriptions[$item['subcategory']]
                ?? 'Dirancang dengan antarmuka konsisten, navigasi jelas, dan struktur data yang mudah dikembangkan.';
            $description = "{$detailBody} Proyek ini dikerjakan untuk klien {$author} pada kategori {$item['subcategory']}.";

            // Copy thumbnail (gambar pertama)
            $firstImage = $images->first();
            $thumbExt = strtolower($firstImage->getExtension());
            $thumbFilename = $appId . '.' . $thumbExt;
            File::copy($firstImage->getPathname(), $thumbStorage . '/' . $thumbFilename);
            $thumbPath = 'projects/thumbnails/' . $thumbFilename;

            // Pilih 2-3 teknologi
            $assignedTechNames = match ($mappedCategory) {
                'Dashboard' => ['JavaScript', 'Tailwind CSS', 'MySQL'],
                'Landing Page' => ['JavaScript', 'Tailwind CSS'],
                default => ['Laravel', 'PHP', 'JavaScript'],
            };

            $project = Project::create([
                'title' => $title,
                'slug' => Str::slug($title . '-' . ($index + 1)),
                'category_id' => $categoryMap[$mappedCategory] ?? null,
                'short_description' => $shortDesc,
                'description' => $description,
                'tech' => implode(' · ', $assignedTechNames),
                'author' => $author,
                'price' => (15 + (($index * 7) % 65)) * 100000,
                'status' => ($index + 1) % 8 === 0 ? 'draft' : 'published',
                'thumbnail' => $thumbPath,
                'project_date' => now()->subDays($index * 2)->toDateString(),
                'is_featured' => $index < 6,
                'repository_url' => $githubUrls[$appId] ?? null,
            ]);

            $syncIds = array_values(array_filter(array_map(fn ($name) => $techIds[$name] ?? null, $assignedTechNames)));
            if (!empty($syncIds)) {
                $project->technologies()->sync($syncIds);
            }

            // Copy hingga 4 gambar gallery dari screenshot app
            foreach ($images->slice(0, 4) as $imgFile) {
                $galleryFilename = $appId . '_' . $imgFile->getFilename();
                File::copy($imgFile->getPathname(), $galleryStorage . '/' . $galleryFilename);

                $captionBase = preg_replace('/^img_\d+_/', '', pathinfo($imgFile->getFilename(), PATHINFO_FILENAME));
                $captionBase = preg_replace('/^en([_-]|$)/i', '', $captionBase);
                $caption = $captionBase !== ''
                    ? 'Halaman ' . Str::of($captionBase)->replace(['-', '_'], ' ')->title()->toString()
                    : 'Halaman Utama';

                ProjectImage::create([
                    'project_id' => $project->id,
                    'image' => 'projects/gallery/' . $galleryFilename,
                    'caption' => $caption,
                ]);
            }
        }

        Cache::forget('portfolio.featured');
    }
}

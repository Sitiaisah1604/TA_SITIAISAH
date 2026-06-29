<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\AuditTrail;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── ADMIN USERS ──
        $admins = [
            ['name'=>'Ketua',       'email'=>'ketua@nurulfikri.ac.id',       'role'=>'Administrator'],
            ['name'=>'Kontributor', 'email'=>'kontributor@nurulfikri.ac.id', 'role'=>'Administrator'],
            ['name'=>'LPPM',        'email'=>'lppm@nurulfikri.ac.id',        'role'=>'Administrator'],
            ['name'=>'PIPT',        'email'=>'pipt@nurulfikri.ac.id',        'role'=>'Administrator'],
            ['name'=>'Admin STT NF','email'=>'admin@stt-nf.ac.id',          'role'=>'Administrator'],
        ];
        foreach ($admins as $a) {
            User::firstOrCreate(['email' => $a['email']], [
                'name'     => $a['name'],
                'password' => 'admin123',
                'role'     => $a['role'],
                'aktif'    => true,
            ]);
        }

        // ── SDG ──
        $sdgs = [
            ['01','Tidak Adanya Kemiskinan','#E5243B'],
            ['02','Tidak Adanya Kelaparan','#DDA63A'],
            ['03','Kehidupan Sehat dan Sejahtera','#4C9F38'],
            ['04','Pendidikan Berkualitas','#C5192D'],
            ['05','Kesetaraan Gender','#FF3A21'],
            ['06','Air Bersih dan Sanitasi Layak','#26BDE2'],
            ['07','Energi Bersih dan Terjangkau','#FCC30B'],
            ['08','Pekerjaan Layak dan Pertumbuhan Ekonomi','#A21942'],
            ['09','Industri, Inovasi, dan Infrastruktur','#FD6925'],
            ['10','Berkurangnya Kesenjangan','#DD1367'],
            ['11','Kota dan Pemukiman yang Berkelanjutan','#FD9D24'],
            ['12','Konsumsi dan Produksi Bertanggung Jawab','#BF8B2E'],
            ['13','Penanganan Perubahan Iklim','#3F7E44'],
            ['14','Kehidupan Ekosistem Laut','#0A97D9'],
            ['15','Kehidupan Ekosistem Darat','#56C02B'],
            ['16','Perdamaian, Keadilan & Kelembagaan','#00689D'],
            ['17','Kemitraan untuk Mencapai Tujuan','#19486A'],
        ];
        foreach ($sdgs as [$no,$nama,$warna]) {
            DB::table('sdgs')->insertOrIgnore([
                'nomor'=>$no,'nama'=>$nama,'warna'=>$warna,
                'created_at'=>now(),'updated_at'=>now()
            ]);
        }

        // ── BIDANG KEILMUAN ──
        $bidangs = [
            'Software Engineering','Artificial Intelligence','Cyber Security',
            'Enterprise Information System','Human Centered Design',
            'Digital Transformation','Entrepreneurship','Computer Engineering','Data Science'
        ];
        foreach ($bidangs as $i=>$nama) {
            DB::table('bidang_keilmuans')->insertOrIgnore([
                'nama'=>$nama,'urutan'=>$i+1,'created_at'=>now(),'updated_at'=>now()
            ]);
        }

        // ── BIDANG PENERAPAN ──
        $penerapans = [
            'Kesehatan','Pendidikan','UMKM dan Bisnis','Pertanian',
            'Lingkungan','Pemerintahan','Sosial Kemasyarakatan','Teknologi Informasi'
        ];
        foreach ($penerapans as $i=>$nama) {
            DB::table('bidang_penerapans')->insertOrIgnore([
                'nama'=>$nama,'urutan'=>$i+1,'created_at'=>now(),'updated_at'=>now()
            ]);
        }

        // ── KATEGORI MITRA ──
        foreach (['Pemerintahan/Badan','Perusahaan/UMKM','Yayasan/LSM','Sekolah/Pesantren'] as $k) {
            DB::table('kategori_mitras')->insertOrIgnore([
                'nama'=>$k,'created_at'=>now(),'updated_at'=>now()
            ]);
        }

        // ── PRODI ──
        foreach ([['Teknik Informatika','TI'],['Sistem Informasi','SI']] as [$n,$s]) {
            DB::table('prodis')->insertOrIgnore([
                'nama'=>$n,'singkatan'=>$s,'created_at'=>now(),'updated_at'=>now()
            ]);
        }

        // ── TAHUN ──
        foreach ([2022,2023,2024,2025,2026] as $t) {
            DB::table('tahuns')->insertOrIgnore([
                'tahun'=>$t,'created_at'=>now(),'updated_at'=>now()
            ]);
        }

        // ── MITRA ──
        $mitras = [
            ['nama'=>'BAZNAS Kota Depok',              'kategori'=>'Pemerintahan/Badan'],
            ['nama'=>'Puri Interior',                  'kategori'=>'Perusahaan/UMKM'],
            ['nama'=>'Asuransi Jiwa Syariah Kitabisa', 'kategori'=>'Perusahaan/UMKM'],
        ];
        foreach ($mitras as $m) {
            DB::table('mitras')->insertOrIgnore(
                array_merge($m, ['created_at'=>now(),'updated_at'=>now()])
            );
        }

        // ── LAYANAN ──
        $layanans = [
            [
                'nama'            => 'Lembaga Pendidikan dan Pengembangan Profesi Terpadu (LP3T)',
                'deskripsi_singkat'=> 'Memberikan layanan pelatihan dan sertifikasi kompetensi bidang teknologi informasi bagi mahasiswa, profesional dan masyarakat.',
                'sdg_list'        => 'SDG 04 Pendidikan Berkualitas,SDG 05 Kesetaraan Gender,SDG 16 Perdamaian Keadilan & Kelembagaan,SDG 17 Kemitraan untuk Mencapai Tujuan',
                'urutan'          => 1,
            ],
            [
                'nama'            => 'Pusat Inovasi dan Penerapan Teknologi (PIPT)',
                'deskripsi_singkat'=> 'Memberikan layanan pengembangan dan penerapan solusi teknologi kepada organisasi, perusahaan dan masyarakat.',
                'sdg_list'        => 'SDG 06 Air Bersih dan Sanitasi Layak,SDG 07 Energi Bersih dan Terjangkau,SDG 09 Industri Inovasi dan Infrastruktur,SDG 11 Kota dan Pemukiman,SDG 13 Penanganan Perubahan Iklim,SDG 14 Kehidupan Ekosistem Laut,SDG 15 Kehidupan Ekosistem Darat',
                'urutan'          => 2,
            ],
            [
                'nama'            => 'Pusat Inkubasi dan Pengembangan Bisnis (PIPB)',
                'deskripsi_singkat'=> 'Memberikan layanan pendampingan bisnis kepada pelaku UMKM, usaha rintisan dan masyarakat.',
                'sdg_list'        => 'SDG 01 Tidak Adanya Kemiskinan,SDG 02 Tidak Adanya Kelaparan,SDG 03 Kehidupan Sehat dan Sejahtera,SDG 08 Pekerjaan Layak dan Pertumbuhan Ekonomi,SDG 10 Berkurangnya Kesenjangan,SDG 12 Konsumsi dan Produksi Bertanggung Jawab',
                'urutan'          => 3,
            ],
        ];
        foreach ($layanans as $l) {
            DB::table('layanans')->insertOrIgnore(
                array_merge($l, ['created_at'=>now(),'updated_at'=>now()])
            );
        }

        // ── AUDIT TRAIL CONTOH (agar tidak kosong) ──
        $adminUser = User::where('email','admin@stt-nf.ac.id')->first();
        $uid = $adminUser?->id ?? null;

        $logs = [
            ['user_id'=>null, 'action'=>'autologin','script'=>'login',      'table_name'=>'','record_id'=>null,'field'=>'','description'=>'Percobaan login sistem'],
            ['user_id'=>$uid, 'action'=>'login',    'script'=>'login',      'table_name'=>'','record_id'=>$uid,'field'=>'','description'=>'Login berhasil: Admin STT NF'],
            ['user_id'=>$uid, 'action'=>'C',        'script'=>'admin/mitra','table_name'=>'mitras',     'record_id'=>1,'field'=>'','description'=>'Tambah mitra: BAZNAS Kota Depok'],
            ['user_id'=>$uid, 'action'=>'C',        'script'=>'admin/mitra','table_name'=>'mitras',     'record_id'=>2,'field'=>'','description'=>'Tambah mitra: Puri Interior'],
            ['user_id'=>$uid, 'action'=>'U',        'script'=>'admin/kepakaran/1','table_name'=>'kepakarans','record_id'=>1,'field'=>'bidang','description'=>'Edit kepakaran: Aditya Putra'],
            ['user_id'=>$uid, 'action'=>'logout',   'script'=>'logout',     'table_name'=>'','record_id'=>$uid,'field'=>'','description'=>'Logout: Admin STT NF'],
        ];

        foreach ($logs as $log) {
            DB::table('audit_trails')->insertOrIgnore(
                array_merge($log, ['created_at'=>now(),'updated_at'=>now()])
            );
        }

        echo "\n=== Seeder selesai! ===\n";
        echo "Login: admin@stt-nf.ac.id | password: admin123\n";
    }
}

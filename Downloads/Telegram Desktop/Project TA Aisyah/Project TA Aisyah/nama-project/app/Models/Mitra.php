<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Mitra extends Model {
    protected $fillable = ['nama','kategori','deskripsi','logo'];

    /**
     * Sync: ambil semua nama mitra unik dari tabel portofolios
     * dan pastikan ada di tabel mitras
     */
    public static function syncFromPortofolio(): void
    {
        $rows = \DB::table('portofolios')
            ->whereNotNull('mitra')
            ->where('mitra','!=','')
            ->select('mitra','kategori_mitra')
            ->distinct()
            ->get();

        foreach ($rows as $row) {
            static::firstOrCreate(
                ['nama' => trim($row->mitra)],
                ['kategori' => $row->kategori_mitra ?? 'Perusahaan/UMKM']
            );
        }
    }
}

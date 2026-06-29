<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Portofolio;
use App\Models\Kepakaran;
use App\Models\Mitra;
use App\Models\Layanan;
use App\Observers\PortofolioObserver;
use App\Observers\KeparanObserver;
use App\Observers\MitraObserver;
use App\Observers\LayananObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Daftarkan observer — otomatis log setiap create/update/delete
        Portofolio::observe(PortofolioObserver::class);
        Kepakaran::observe(KeparanObserver::class);
        Mitra::observe(MitraObserver::class);
        Layanan::observe(LayananObserver::class);
    }
}

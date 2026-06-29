<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Portofolio;
use App\Models\Layanan;
use App\Models\Mitra;
use App\Models\Kepakaran;
class DashboardController extends Controller {
    public function index() {
        return view('admin.dashboard', [
            'totalPortofolio' => Portofolio::count(),
            'totalLayanan'    => Layanan::count(),
            'totalMitra'      => Mitra::count(),
            'totalKepakaran'  => Kepakaran::count(),
        ]);
    }
}

<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\AuditTrail;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class AuditTrailController extends Controller
{
    public function index()
    {
        // Jika belum ada model AuditTrail, tampilkan tabel kosong
        try {
            $items = AuditTrail::with('user')->latest()->paginate(20);
        } catch (\Exception $e) {
            $items = new LengthAwarePaginator(collect([]), 0, 20);
        }
        return view('admin.audit_trail.index', compact('items'));
    }
}

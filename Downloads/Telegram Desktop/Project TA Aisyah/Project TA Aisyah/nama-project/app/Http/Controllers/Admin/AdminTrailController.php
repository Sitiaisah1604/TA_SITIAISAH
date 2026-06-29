<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditTrail;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('perPage', 20);
        $query   = AuditTrail::with('user')->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($qb) use ($q) {
                $qb->where('action', 'like', "%$q%")
                   ->orWhere('script', 'like', "%$q%")
                   ->orWhere('table_name', 'like', "%$q%")
                   ->orWhere('description', 'like', "%$q%");
            });
        }

        $items = $query->paginate($perPage)->withQueryString();
        return view('admin.audit_trail.index', compact('items'));
    }
}

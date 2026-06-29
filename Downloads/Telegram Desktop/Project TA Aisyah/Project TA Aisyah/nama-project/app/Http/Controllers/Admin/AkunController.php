<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    public function index()
    {
        $items = User::paginate(20);
        return view('admin.akun.index', compact('items'));
    }
    public function create()
    {
        return view('admin.akun.form', ['item' => null]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
            'role'     => $request->role ?? 'Default',
            'aktif'    => true,
        ]);
        return redirect()->route('admin.akun.index')->with('success','Akun berhasil dibuat.');
    }
    public function edit(User $akun)
    {
        return view('admin.akun.form', ['item' => $akun]);
    }
    public function update(Request $request, User $akun)
    {
        $akun->update([
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role ?? $akun->role,
        ]);
        return redirect()->route('admin.akun.index')->with('success','Akun berhasil diperbarui.');
    }
    public function destroy(User $akun)
    {
        if ($akun->id === Auth::id()) {
            return back()->with('error','Tidak bisa menghapus akun sendiri.');
        }
        $akun->delete();
        return redirect()->route('admin.akun.index')->with('success','Akun dihapus.');
    }

    // Profil
    public function profil()
    {
        return view('admin.profil');
    }
    public function updateProfil(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.Auth::id(),
        ]);
        Auth::user()->update(['name' => $request->name, 'email' => $request->email]);
        return redirect()->route('admin.profil')->with('success','Profil berhasil diperbarui.');
    }

    // Ganti password
    public function gantiPassword()
    {
        return view('admin.ganti_password');
    }
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ], [
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);
        Auth::user()->update(['password' => $request->password]);
        return redirect()->route('admin.ganti-password')->with('success','Password berhasil diperbarui.');
    }
}

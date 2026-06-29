<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','email','password','role','nim','prodi','aktif'];
    protected $hidden   = ['password','remember_token'];

    // PERBAIKAN: Hapus cast 'password'=>'hashed' agar tidak double-hash
    // Password di-hash manual di Controller
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'aktif'             => 'boolean',
        ];
    }

    // Auto-hash saat set password
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::needsRehash($value)
            ? Hash::make($value)
            : $value;
    }
}

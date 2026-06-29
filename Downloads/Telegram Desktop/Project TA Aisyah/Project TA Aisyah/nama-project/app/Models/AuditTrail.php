<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditTrail extends Model
{
    protected $fillable = [
        'user_id',
        'action',       // C=create, U=update, D=delete, autologin, login
        'script',       // URL path
        'table_name',
        'record_id',
        'field',
        'description',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Catat log secara manual dari mana saja
     * Contoh: AuditTrail::log('U', 'portofolios', $id, 'judul');
     */
    public static function log(string $action, string $table = '', $recordId = null, string $field = '', string $desc = '')
    {
        try {
            static::create([
                'user_id'    => auth()->id(),
                'action'     => $action,
                'script'     => request()->path(),
                'table_name' => $table,
                'record_id'  => $recordId,
                'field'      => $field,
                'description'=> $desc,
            ]);
        } catch (\Exception $e) {
            // Jangan biarkan error audit menghentikan proses utama
        }
    }
}

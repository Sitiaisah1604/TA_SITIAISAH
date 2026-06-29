<?php
namespace App\Observers;

use App\Models\Layanan;
use App\Models\AuditTrail;

class LayananObserver
{
    public function created(Layanan $l)
    {
        AuditTrail::log('C', 'layanans', $l->id, '', 'Tambah layanan: '.$l->nama);
    }
    public function updated(Layanan $l)
    {
        $changed = implode(', ', array_keys($l->getChanges()));
        AuditTrail::log('U', 'layanans', $l->id, $changed, 'Edit layanan: '.$l->nama);
    }
    public function deleted(Layanan $l)
    {
        AuditTrail::log('D', 'layanans', $l->id, '', 'Hapus layanan: '.$l->nama);
    }
}

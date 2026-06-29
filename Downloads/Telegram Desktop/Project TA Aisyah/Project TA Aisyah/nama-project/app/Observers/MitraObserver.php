<?php
namespace App\Observers;

use App\Models\Mitra;
use App\Models\AuditTrail;

class MitraObserver
{
    public function created(Mitra $m)
    {
        AuditTrail::log('C', 'mitras', $m->id, '', 'Tambah mitra: '.$m->nama);
    }
    public function updated(Mitra $m)
    {
        $changed = implode(', ', array_keys($m->getChanges()));
        AuditTrail::log('U', 'mitras', $m->id, $changed, 'Edit mitra: '.$m->nama);
    }
    public function deleted(Mitra $m)
    {
        AuditTrail::log('D', 'mitras', $m->id, '', 'Hapus mitra: '.$m->nama);
    }
}

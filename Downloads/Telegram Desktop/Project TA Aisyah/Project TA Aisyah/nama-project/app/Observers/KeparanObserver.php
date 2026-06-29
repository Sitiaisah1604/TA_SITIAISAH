<?php
namespace App\Observers;

use App\Models\Kepakaran;
use App\Models\AuditTrail;

class KeparanObserver
{
    public function created(Kepakaran $k)
    {
        AuditTrail::log('C', 'kepakarans', $k->id, '', 'Tambah dosen: '.$k->nama);
    }
    public function updated(Kepakaran $k)
    {
        $changed = implode(', ', array_keys($k->getChanges()));
        AuditTrail::log('U', 'kepakarans', $k->id, $changed, 'Edit dosen: '.$k->nama);
    }
    public function deleted(Kepakaran $k)
    {
        AuditTrail::log('D', 'kepakarans', $k->id, '', 'Hapus dosen: '.$k->nama);
    }
}

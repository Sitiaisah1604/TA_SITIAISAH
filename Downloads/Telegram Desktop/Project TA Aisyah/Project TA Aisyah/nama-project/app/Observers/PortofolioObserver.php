<?php
namespace App\Observers;

use App\Models\Portofolio;
use App\Models\Mitra;
use App\Models\AuditTrail;

class PortofolioObserver
{
    public function created(Portofolio $p)
    {
        Mitra::syncFromPortofolio();
        AuditTrail::log('C','portofolios',$p->id,'','Tambah: '.$p->judul);
    }
    public function updated(Portofolio $p)
    {
        Mitra::syncFromPortofolio();
        $changed = implode(', ', array_keys($p->getChanges()));
        AuditTrail::log('U','portofolios',$p->id,$changed,'Edit: '.$p->judul);
    }
    public function deleted(Portofolio $p)
    {
        Mitra::syncFromPortofolio();
        AuditTrail::log('D','portofolios',$p->id,'','Hapus: '.$p->judul);
    }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Layanan extends Model {
    protected $fillable = ['nama','deskripsi_singkat','deskripsi','gambar','sdg_list','urutan'];
}

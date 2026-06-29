<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kepakaran extends Model {
    protected $fillable = [
        'nama','gelar_depan','gelar_belakang',
        'bidang','foto','email','prodi',
        'ditampilkan','judul_ta',
    ];
}

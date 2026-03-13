<?php

namespace App\Models;

use CodeIgniter\Model;

class lokModel extends Model
{
    protected $table      = 'lokasi';
    protected $primaryKey = 'id_lokasi';
    protected $allowedFields = ['nama_lokasi', 'jenis_lokasi', 'desa', 'kecamatan', 'titik_lokasi', 'gambar'];
    protected $useAutoIncrement = false;
}

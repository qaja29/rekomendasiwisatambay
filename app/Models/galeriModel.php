<?php

namespace App\Models;

use CodeIgniter\Model;

class galeriModel extends Model
{
    protected $table      = 'gambar';
    protected $primaryKey = 'id_gambar';
    protected $allowedFields = ['id_lokasi', 'nama_gambar'];
}

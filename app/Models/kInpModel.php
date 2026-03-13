<?php

namespace App\Models;

use CodeIgniter\Model;

class kInpModel extends Model
{
    protected $table      = 'kriteria_lokasi';
    protected $primaryKey = 'id_Kinput';
    protected $allowedFields = ['id_cek', 'id_kriteria', 'id_subkriteria', 'keterangan'];
}

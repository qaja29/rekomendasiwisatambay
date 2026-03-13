<?php

namespace App\Models;

use CodeIgniter\Model;

class datlokModel extends Model
{
    protected $table      = 'data_kriteria_lokasi';
    protected $primaryKey = 'id_data';
    protected $allowedFields = ['id_lokasi', 'id_kriteria', 'nilai'];
}

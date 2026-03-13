<?php

namespace App\Models;

use CodeIgniter\Model;

class hasilModel extends Model
{
    protected $table      = 'hasil_ranking';
    protected $primaryKey = 'id_hasil';

    protected $allowedFields = ['id_cek', 'id_lokasi', 'rank', 'outdegree', 'indegree', 'net', 'created_at'];
}

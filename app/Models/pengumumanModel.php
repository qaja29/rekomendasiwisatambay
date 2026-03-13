<?php

namespace App\Models;

use CodeIgniter\Model;

class pengumumanModel extends Model
{
    protected $table      = 'pengumuman';
    protected $primaryKey = 'id_pengumuman';
    protected $allowedFields = ['judul', 'keterangan', 'file'];
}

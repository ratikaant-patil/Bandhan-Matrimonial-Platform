<?php

namespace App\Models;

use CodeIgniter\Model;

class CasteModel extends Model
{
    protected $table = 'caste';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'name',
        'status'
    ];

    protected $useTimestamps = false;
}

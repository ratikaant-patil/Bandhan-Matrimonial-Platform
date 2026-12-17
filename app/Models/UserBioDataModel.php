<?php

namespace App\Models;

use CodeIgniter\Model;

class UserBioDataModel extends Model
{
    protected $table = 'user_bio_data';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'user_id',
        'bio_data_name'
    ];

    protected $useTimestamps = false;
}

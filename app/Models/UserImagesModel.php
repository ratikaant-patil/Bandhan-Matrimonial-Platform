<?php

namespace App\Models;

use CodeIgniter\Model;

class UserImagesModel extends Model
{
    protected $table = 'user_images';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'user_id',
        'image_name'
    ];

    protected $useTimestamps = false;
}

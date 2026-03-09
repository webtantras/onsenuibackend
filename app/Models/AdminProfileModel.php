<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminProfileModel extends Model
{
    protected $table         = 'admin_profiles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id',
        'full_name',
        'designation',
        'phone',
        'bio',
    ];
    protected $useTimestamps = true;
}


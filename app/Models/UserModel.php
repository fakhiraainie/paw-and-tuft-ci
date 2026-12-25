<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'full_name',
        'email',
        'password',
        'phone',
        'role',
        'customer_type',
        'company_name',
        'family_size',
        'remember_token'
    ];

    protected $returnType = 'array';
    protected $useTimestamps = false;
}
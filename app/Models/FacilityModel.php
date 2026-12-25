<?php

namespace App\Models;

use CodeIgniter\Model;

class FacilityModel extends Model
{
    protected $table = 'facilities_instructors';
    protected $primaryKey = 'item_id';

    protected $allowedFields = [
        'name',
        'type',
        'description',
        'image_url'
    ];

    protected $returnType = 'array';
    protected $useTimestamps = false;
}
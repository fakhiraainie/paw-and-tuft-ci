<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageModel extends Model
{
   protected $table = 'packages';
   protected $primaryKey = 'package_id';

   protected $allowedFields = [
       'package_name',
       'category',
       'price',
       'privileges',
       'duration',
       'image_url'
   ];

   protected $returnType = 'array';
   protected $useTimestamps = false;
}

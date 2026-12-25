<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'booking_id';

    protected $allowedFields = [
        'user_id',
        'package_id',
        'booking_date',
        'time_slot',
        'pax',
        'booking_status'
    ];

    protected $returnType = 'array';
    protected $useTimestamps = false;
}
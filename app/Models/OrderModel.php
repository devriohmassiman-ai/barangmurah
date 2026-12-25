<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends ParentModel
{
    protected $table            = 'order';
    protected $allowedFields = [
        'customer_number',
        'product_id',
        'product_name',
        'price',
        'price_uniq',
        'status',
        'expired_at',
    ];   
}
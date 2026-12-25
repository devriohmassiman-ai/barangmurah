<?php

namespace App\Models;

use CodeIgniter\Model;

class DigitalProductModel extends ParentModel
{
    protected $table            = 'digital_products';
    protected $allowedFields = [
        'provider_id',
        'code',
        'name',
        'price',
        'status',
    ];   
}
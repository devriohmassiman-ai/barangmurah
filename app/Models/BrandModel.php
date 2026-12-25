<?php

namespace App\Models;

use CodeIgniter\Model;

class BrandModel extends ParentModel
{
    protected $table            = 'digital_product_brands';
    protected $allowedFields = [
        'name',
        'image',
    ];   
}
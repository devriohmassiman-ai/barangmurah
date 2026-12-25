<?php

namespace App\Models;

use CodeIgniter\Model;

class ProviderModel extends ParentModel
{
    protected $table            = 'digital_product_providers';
    protected $allowedFields = [
        'name',
        'category_id',
        'brand_id',
        'active'
    ];   
}
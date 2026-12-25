<?php

namespace App\Models;

use CodeIgniter\Model;

class TargetMdl extends ParentModel
{
    protected $table            = 'digital_product_target';
    protected $allowedFields = [
        'provider_name',
        'provider_name_show',
        'product_codes',
        'category_id',
        'brand_id',
    ];   
}
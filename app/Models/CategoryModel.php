<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends ParentModel
{
    protected $table            = 'digital_product_categories';
    protected $allowedFields = [
        'slug',
        'name',
        'background',
        'color',
        'icon',
        'soon',
    ];   
}
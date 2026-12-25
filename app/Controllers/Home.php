<?php

namespace App\Controllers;
use App\Services\ProductService;
use App\Models\CategoryModel;
use App\Models\BrandModel;
use App\Models\ProviderModel;
use App\Models\TargetMdl;
use Ramsey\Uuid\Uuid;


class Home extends BaseController
{
    private $productServ;
    private $catMdl;
    private $brandMdl;
    private $provMdl;
    private $targetMdl;

    function __construct(){
        $this->productServ = new ProductService();
        $this->catMdl = new CategoryModel();
        $this->provMdl = new ProviderModel();
        $this->brandMdl = new BrandModel();
        $this->targetMdl = new TargetMdl();

    }

    function index(){       
        $categories = $this->productServ->catList();
        $data = array();
        $data['categories'] = $categories;
        return view('home/index', $data);
    }
    
}

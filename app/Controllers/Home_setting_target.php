<?php

namespace App\Controllers;
use App\Services\ProductService;
use App\Services\DflashService;
use App\Models\CategoryModel;
use App\Models\BrandModel;
use App\Models\ProviderModel;
use App\Models\TargetMdl;
use Ramsey\Uuid\Uuid;


class Home extends BaseController
{
    private $productServ;
    private $dflashServ;
    private $catMdl;
    private $brandMdl;
    private $provMdl;
    private $targetMdl;

    function __construct(){
        helper("dflash");
        $this->productServ = new ProductService();
        $this->dflashServ = new DflashService();
        $this->catMdl = new CategoryModel();
        $this->provMdl = new ProviderModel();
        $this->brandMdl = new BrandModel();
        $this->targetMdl = new TargetMdl();

    }

    function index(){

        // echo  Uuid::uuid7()->toString() . '<br>';
       
        if (!isset($_POST['submit'])){
            $categories = $this->catMdl->orderBy('name')->findAll();
            $brands = $this->brandMdl->orderBy('name')->findAll();
            $data = [];
            $data['categories'] = $categories;
            $data['category_select'] ='01a268b5-328e-7768-a2a4-28c46020754c' ;

            $data['brands'] = $brands;
            return view("home/insert_categories", $data);
        } else {

            $category_id = $this->request->getPost("category_id");
            $brand_id = $this->request->getPost("brand_id");
            $dflash_provider_name = $this->request->getPost("dflash_provider_name");
            $dflash_product_codes = $this->request->getPost("dflash_product_codes");
            $provider_name_show = $this->request->getPost("provider_name_show") ?? $dflash_provider_name;


            if (empty($category_id) || empty($brand_id) || empty($dflash_provider_name) || empty($dflash_product_codes)){
                // printr($this->request->getPost());
                return "Invalid form data, please check";
            }


            $category = $this->catMdl->where("id", $category_id)->first();
            $brand = $this->brandMdl->where("id", $brand_id)->first();
            if (empty($category)){
                return "Invalid Category" ;
            } elseif (empty($brand)){
                return "Invalid Brand" ;
            }


            $provider_target = $this->targetMdl
                ->where("provider_name", $dflash_provider_name)
                ->first();



            $saveData = [];
            $saveData['provider_name'] = $dflash_provider_name;
            $saveData['product_codes'] = $dflash_product_codes;
            $saveData['category_id'] = $category_id;
            $saveData['brand_id'] = $brand_id;
            $saveData['provider_name_show'] = !empty($provider_name_show) ? 
                $provider_name_show 
                : $dflash_provider_name;
            if ($provider_target){
                $saveData['id']=$provider_target['id'];
            }

            $this->targetMdl->saveFormData($saveData);


            echo "Save Success";

            $categories = $this->catMdl->orderBy('name')->findAll();
            $brands = $this->brandMdl->orderBy('name')->findAll();
            $data['categories'] = $categories;
            $data['category_select'] ='01a268b5-328e-7768-a2a4-28c46020754c' ;
            $data['brands'] = $brands;
            return view("home/insert_categories", $data);
        }
        


        try{
            printr($this->dflashServ->productList());

        } catch(\Throwable $e){
            $message = log_error($e);
            echo $message;
        }
        return ;













       
        $categories = $this->productServ->catList();
        $data = array();
        $data['cat'] = $categories;
        return view('home/index', $data);
    }

    function get_product_list(){
        printr($this->dflashServ->productList());
    }

    
}

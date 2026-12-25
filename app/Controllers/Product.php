<?php

namespace App\Controllers;
use App\Services\ProductDigitalService;
use App\Services\DflashService;

class Product extends BaseController
{
    private $productServ;
    private $dflashServ;
    protected $db;


    function __construct(){
        $this->productServ = new ProductDigitalService();
        $this->dflashServ = new DflashService();
        $this->db = \Config\Database::connect();
    }

    function category($slug){
        try{
            $cat = $this->productServ->catDetailBySlug($slug);
            $data = [];
            $data['category'] = $cat;
            return view("digital_product/{$slug}", $data);
        } catch (\Throwable $e){
            return view_error_get($e);
        }
    }

    function ajxNominalList(){
        try{

            // sleep(100);

            $custNumber = $this->request->getPost("target");
            $category_id = $this->request->getPost("category");
            $providerPrd = $this->productServ->providerNominalList($custNumber, $category_id);
            return $this->response->setJSON([
                "success"=>1,
                "data"=>$providerPrd,
            ]);

        } catch(\Throwable $e){
            $msg = log_error($e);
            return responseJsonErr($msg);
        }
    }

    function ajxOpenOrder(){
        try{
            // collect data
            $catId = trim($this->request->getPost("category_id"));
            $prodId = trim($this->request->getPost("product_id"));
            $brandId = trim($this->request->getPost("brand_id"));
            $target = trim($this->request->getPost("customerNumber"));
            $data = $this->productServ->productValidation(
                $catId, $prodId, $brandId, $target
            );

            $this->db->transBegin();
            $data = $this->productServ->openOrder($data);

            show_error(json_encode($data));
            

            $this->db->transCommit();
            $this->response->setJSON([
                "success" => true,
                "data" => $data
            ]);


        } catch(\Throwable $e){
            $this->db->transRollback();
            $msg = log_error($e);
            return responseJsonErr($msg);
        }
    }

    function import_dflash_product(){
        try{
            $this->db->transBegin();
            $this->dflashServ->importProduct();
            $this->db->transCommit();
            return "Success import product";
        } catch(\Throwable $e){
            $this->db->transRollback();
            return view_error_get($e);
        }
    }
}

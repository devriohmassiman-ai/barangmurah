<?php

namespace App\Services;
use App\Models\CategoryModel;
use App\Models\ProviderModel;
use App\Models\BrandModel;

class ProductService
{

   private $catMdl;
   private $providerMdl;
   private $brandMdl;

   function __construct(){
      $this->catMdl = new CategoryModel();
      $this->providerMdl = new ProviderModel();
      $this->brandMdl = new BrandModel();
   }

   function catDetailBySlug($slug = ""){
      $res = $this->catMdl
         ->select("id, slug, name")
         ->where("slug", $slug)
         ->first();
      if (!$res){
         show_error("Invalid Category");
      }
      return $res;
   }

   function catList(){
      return $this->catMdl
         ->select("id, slug, name, background, color, icon, soon")
         ->orderBy("order", "ASC")
         ->findAll();
   }

   function providerList($catId=""){
      return $this->providerMdl 
         ->where("category_id", $catId)
         ->orderBy("name")
         ->find();
   }

   function brandProviderList($catId=""){
      $a = $this->brandMdl->table;
      return $this->brandMdl->select("$a.id, $a.name, $a.image")
         ->join("digital_product_providers b", "b.brand_id = $a.id")
         ->where("b.category_id", $catId)
         ->groupBy("$a.id")
         ->find();
   }

   function providerNominalList($providerId){
      return[
         100000,
         200000,
         300000,
      ];
   }
   
}
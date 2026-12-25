<?php

namespace App\Services;
use App\Models\CategoryModel;
use App\Models\ProviderModel;
use App\Models\DigitalProductModel;
use App\Models\OrderModel;
use App\Models\BrandModel;
use Ramsey\Uuid\Uuid;


class ProductDigitalService
{

   private $catMdl;
   private $providerMdl;
   private $brandMdl;
   private $operator_prefix;
   private $digProdMdl;
   private $orderMdl;


   private function normalize(?string $input): string {
     if ($input === null || $input === '') {
         return '';
     }

     // buang selain angka (spasi, -, (), +)
     $n = preg_replace('/\D/', '', $input);

     // 0062812... -> 62812...
     if (str_starts_with($n, '00')) {
         $n = substr($n, 2);
     }

     // 62812... atau 620812... -> 0812...
     if (str_starts_with($n, '62')) {
         $n = substr($n, 2);
         if (str_starts_with($n, '0')) {
             $n = substr($n, 1);
         }
         $n = '0' . $n;
     }

     // 812... (lupa nol di depan) -> 0812...
     if (str_starts_with($n, '8')) {
         $n = '0' . $n;
     }

     
      if ($n === '') {
         show_error('Nomor tujuan wajib diisi');
      } elseif (!str_starts_with($n, '08')) {
         show_error ('Nomor harus diawali 08 atau +628');
      } elseif (strlen($n) < 10) {
         show_error('Nomor terlalu pendek');
      } elseif (strlen($n) > 13) {
         show_error('Nomor terlalu panjang');
      }

      return $n;
   }

   private function detectOperator(string $normalized)    {
      $prefix = substr($normalized, 0, 4);
      foreach ($this->operator_prefix as $brand_id => $list) {
         if (in_array($prefix, $list, true)) {
             return $brand_id;
         }
      }

     return null;
    }

   private function format(string $phone): string{
      return preg_replace('/^(\d{4})(\d{4})(\d+)$/', '$1-$2-$3', $phone);
   }

   private function custNumberBrandId($custNumber){
      $prefix = substr($custNumber, 0,4);
      foreach ($this->operator_prefix as $brand_id => $list) {
         if (in_array($prefix, $list, true)) {
             return $brand_id;
         }
      }

      return null;
   }

   function productValidation($catId, $prodId, $brandId, $target){

      $data = [];
      $a = $this->digProdMdl->table;
      $product = $this->digProdMdl->select("
         $a.id, $a.name, $a.price, c.slug as category"
         )->join("digital_product_providers b", "b.id = $a.provider_id")
         ->join("digital_product_categories c", "c.id = b.category_id")
         ->where("$a.id", $prodId)
         ->where("b.category_id", $catId)
         ->where("b.brand_id", $brandId)
         ->first();
      if (!$product){
         show_error("Error validation customer number");
      }

      // validation prefix target - brand
      if ($product['category'] == "pulsa"){
         $phone = $this->normalize($target);
         $optBrandId = $this->detectOperator($phone);
         if ($optBrandId !== $brandId){
            show_error("Brand Not Match");
         }

         $data['customer_number'] = $phone;
         $data['product'] = $product;
         return $data;
      }
   }

   private function uniqx(int $price, int $attempt = 0){
      
      $start = (int) env('kasimurah_startrange_uniq', 400);
      $end   = (int) env('kasimurah_endrange_uniq', 600);

      if ($attempt > 50) {
         $end += 100;
      }

      $int = random_int($start, $end);
      $priceUniq = $price + $int;
      $exist = $this->orderMdl
         ->where("price + price_uniq", $priceUniq, false)
         ->where("expired_at >" , date("Y-m-d H:i:s"))
         ->where("status" , "open")
         ->first();
      if ($exist){
         return $this->uniqx($price, $attempt+1);
      }
      
      return [
         "max" => $end,
         "code" => $int,
      ];


   }

   function openOrder($data){
      // show_error(json_encode($data));
      $product = $data['product'];
      $originalPrice = $product['price'];
      $custNumber = $data['customer_number'];

      // uniqCode
      $uniqx = $this->uniqx($product['price']);

      // expired_at
      $now = date("Y-m-d H:i:s");
      $duration = env("kasimurah_qris_duration_expired");
      $expiredAt = date('Y-m-d H:i:s', strtotime($now . ' + ' . $duration));

      $orderId = Uuid::uuid7()->toString();
      $data['order_code'] = $orderId;

      $this->orderMdl->insert([
         "id"              => $orderId,
         "customer_number" => $custNumber,
         "product_id"      => $product['id'],
         "product_name"    => $product['name'],
         "price"           => $product['price'],
         "price_uniq"      => $uniqx['code'],
         "expired_at"      => $expiredAt,
         "status"          => "created",
      ]);

      if ($this->orderMdl->errors()){
         show_error("Error Open Order");
      }



      $product['price'] += $uniqx['max'];
      $product['discount'] = $product['price'] - ($originalPrice + $uniqx['code']); 
      $data['product'] = $product;

      return $data;
   }



   function __construct(){
      $this->catMdl = new CategoryModel();
      $this->providerMdl = new ProviderModel();
      $this->brandMdl = new BrandModel();
      $this->digProdMdl = new DigitalProductModel();
      $this->orderMdl = new OrderModel();
      $this->operator_prefix = [

         // brand_id (Telkomsel, Indosat dll dari table digital_product_brands) 
         // Telkomsel_id
         'fba538b1-f626-11f1-84e4-84d6a6bab351' => ['0811', '0812', '0813', '0821', '0822', '0823', '0851', '0852', '0853'],

         // Indosat_id
         '01a26a37-90d3-7e18-b0d8-199c6fdc6645' => ['0814', '0815', '0816', '0855', '0856', '0857', '0858'],

         // XL_id
         '01a26a3a-30c3-78ac-bd39-5f01a9d36dca' => ['0817', '0818', '0819', '0859', '0877', '0878'],
        
         // AXIS_id
         '01a26a3a-30c3-7828-bd39-5f01a98a9398' => ['0831', '0832', '0833', '0838'],
        
         // Tri_id
         '01a26a3b-22ce-720c-9c3b-d1dc9d29edb4' => ['0895', '0896', '0897', '0898', '0899'],
        
         // Smartfren_id
         '01a26a3b-7f0d-75ae-89b7-54cdaa71806d' => ['0881', '0882', '0883', '0884', '0885', '0886', '0887', '0888', '0889'],
      ];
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

   function providerNominalList($custNumber, $category_id){
      
      // get brand_id
      $res = [];
      $brand_id = $this->custNumberBrandId($custNumber);
      if (!$brand_id) show_error("Invalid Brand");

      // get provider
      $res['brand_id'] = $brand_id;
      $provider = $this->providerMdl
         ->select("id, name")
         ->where("category_id", $category_id)
         ->where("brand_id", $brand_id)
         ->where("active", 1 )
         ->find();
      if (!$provider){
         show_error("Invalid provider");
      }

      // get nominal provider
      $res['provider'] = $provider;
      $providerIds = array_column($provider, "id");
      $nominals = $this->digProdMdl
         ->select("id,code,name,(price+".env('kasimurah_endrange_uniq').") as price, provider_id")
         ->whereIn("provider_id", $providerIds)
         ->orderBy("price", "ASC")
         ->find();


      foreach ($provider as $l => $val){
         foreach($nominals as $ln => $valn){
            if ($val['id'] == $valn['provider_id']){
               // unset($valn['provider_id']);
               $provider[$l]['product'][] = $valn;
            }
         }
      }
      $res['provider'] = $provider;
      return $res;
      



   }
   
}
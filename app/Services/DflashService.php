<?php

namespace App\Services;
use App\Models\TargetMdl;
use App\Models\DigitalProductModel;
use App\Models\ProviderModel;
use Ramsey\Uuid\Uuid;


class DflashService
{

   private $baseUrl; 
   private $memberId;
   private $pin;
   private $password;
   private $targetMdl;
   private $prodMdl;
   private $provMdl;

   function __construct(){
      $this->baseUrl  = env("dflash_ip"); 
      $this->memberId = env("dflash_member_id");
      $this->pin      = env("dflash_pin");
      $this->password = env("dflash_password");
      $this->targetMdl = new TargetMdl();
      $this->prodMdl = new DigitalProductModel();
      $this->provMdl = new ProviderModel();
   }

   private function requestDflash($url, $data = []){
      $ch = curl_init();
      curl_setopt_array($ch, [
         CURLOPT_URL            => $url,
         CURLOPT_RETURNTRANSFER => true,
         CURLOPT_ENCODING       => '', // Otomatis handle gzip
         CURLOPT_TIMEOUT        => 30,
         CURLOPT_FOLLOWLOCATION => true,
         CURLOPT_SSL_VERIFYPEER => false,
         CURLOPT_HTTPHEADER     => [
            'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Accept: application/json, text/plain, */*',
            'Connection: keep-alive'
         ]
      ]);

      $response = curl_exec($ch);
      $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
      curl_close($ch);


      // if ($httpCode !== 200 && $httpCode !== 201) {
      //    return null;
      // }

      return $response;
   }

   private function decodeResp($resp){
      $decoded = json_decode($resp, true);
      if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
         return $decoded;
      }

      return $resp;
   }

   private function generateSign($product="",$dest="",$refID="") { 
   
      $template = "OtomaX|" 
         . $this->memberId 
         . "|" . $product 
         . "|" . $dest 
         . "|" . $refID 
         . "|" . $this->pin 
         . "|" . $this->password;

      $signcode = base64_encode(sha1($template));
      $sign = str_replace("/", "_", str_replace("+", "-" ,rtrim($template, "="))); 
      return $sign; 
   } 


   function balance() { 
      $sign = $this->generateSign("","",""); 
      $url = $this->baseUrl. "balance"
         . "?memberID=" . $this->memberId
         . "&sign=" . $sign;  

      $data = $this->requestDflash($url);

      // good response
      // {   "status": 20,   "memberID": "H2H001",   "nama": "DFLASH",   "trxcount": 382132,   "saldo": 254408825,   "pemakaian": 771305850, } 

      $res = $this->decodeResp($data);
      if (!is_array($res) ||  !$res['status'] || $res['status'] !== 20){
         show_error("Invalid check saldo",$res);
      } 
      return $res;
   }

   function importProduct(){
      $productList = $this->productList();
      $target = $this->targetMdl->findAll();
      
      //deactive provider
      $this->provMdl
         ->where('id !=', '')
         ->set('active', 0)
         ->update();

      foreach($productList as $l => $val){
         $dflasProv = $val['provider'];
         foreach($target as $lt => $valt){
            $targetProv = $valt['provider_name'];
            $targetProvShow = $valt['provider_name_show'];

            if ($dflasProv == $targetProv){
               $codes   = explode(",", $valt['product_codes']);
               $uuid    = Uuid::uuid7()->toString();
               $prov    = $this->provMdl->where("name", $targetProvShow)->first();
               $prov_id = empty($prov) ? $uuid : $prov['id'];
               
               // save provider
               $saveData = [];
               $saveData['id'] = $prov_id;
               $saveData['name'] = $targetProvShow;
               $saveData['category_id'] = $valt['category_id'];
               $saveData['brand_id'] = $valt['brand_id'];
               $saveData['active'] = 1;
               if (empty($prov)){
                  $this->provMdl->insert($saveData);
               } else{
                  $this->provMdl->set($saveData)
                     ->where("id", $prov_id)
                     ->update();
               }

               if ($this->provMdl->errors()){
                  show_error("Invalid save providers");
               }

               // save product
               if (!empty($val['data'])){
                  foreach ($val['data'] as $listData => $valListData){
                     $kode = $valListData['kode'];

                     if (in_array($kode, $codes)){

                        $prod = $this->prodMdl
                           ->where("code", $kode)
                           ->first();
                        $prod_id = empty($prod['id']) 
                           ? null 
                           : $prod['id'];
                        $saveData = [
                           'id'     => $prod_id,
                           'code'   => $kode,
                           'name'   => $valListData['nama'],
                           'price'  =>$valListData['harga'],
                           'status' =>$valListData['status'],
                           'provider_id' => $prov_id,
                        ];
                        $this->prodMdl->saveFormData($saveData);

                        if ($this->prodMdl->errors()){
                           $errors = $this->prodMdl->errors();
                           $errorString = implode(', ', $errors); 
                           show_error("Invalid save Products", [
                              "error db: "=>$errorString
                           ]);
                        }
                     }
                  }
               }
            }
         }
      }
   }





   function myIp(){
      $url  = $this->baseUrl."myip"
         . "?memberid=" .$this->memberId
         . "&pin=" . $this->pin
         . "&password=" . $this->password ;

      $data = $this->requestDflash($url);
      return $this->decodeResp($data);
   }

   function transact($product,$dest,$refID) { 
      $sign = $this->generateSign($product,$dest,$refID); 
      $url = $this->baseUrl. "trx"
         . "?memberID=" . $this->memberId
         . "&product=". $product
         . "&dest=". $dest
         . "&refID=". $refID
         . "&sign=" . $sign; 

      $data = $this->requestDflash($url);
      $res = $this->decodeResp($data);


   } 

   function historyTrxById($refID) { 
      $sign = $this->generateSign("","",$refID); 
      $url = $this->baseUrl. "check"
         . "?memberID=" . $this->memberId
         . "&refID=".$refID
         . "&sign=" . $sign;
      $data = $this->requestDflash($url);
      return $this->decodeResp($data);
   }

   function historyTrxByNo($product, $dest) { 
      $sign = $this->generateSign($product,$dest); 
      $url = $this->baseUrl. "check"
         . "?memberID=" . $this->memberId
         . "&product=".$product
         . "&dest=".$dest
         . "&sign=" . $sign;
      $data = $this->requestDflash($url);
      return $this->decodeResp($data);
   }
   

   

   function productList(){
      $url = 'https://home2.dflash.co.id/harga/pricelist_json.php';
      $data = $this->requestDflash($url);
      return $this->decodeResp($data);
   }
   
}
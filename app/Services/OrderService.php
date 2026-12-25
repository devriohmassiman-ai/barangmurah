<?php

namespace App\Services;
use App\Models\OrderModel;

class OrderService
{

   private $orderMdl;

   function __construct(){
      $this->orderMdl = new OrderModel();
   }

   function detail($code, $custNumber){
      return $this->orderMdl
         ->where("id", $code)
         ->where("customer_number", $custNumber)
         ->first();
   }
   
}
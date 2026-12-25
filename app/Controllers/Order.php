<?php

namespace App\Controllers;
use App\Services\OrderService;
class Order extends BaseController
{
    private $orderServ;

    function __construct(){
        $this->orderServ = new OrderService();
    }

    function riwayat(){
        return view('order/riwayat');
    }
    function status_pesanan(){
        return view('order/status_pesanan');
    }
    function ajxFind(){
        try{
            $trxCode = $this->request->getPost('code');
            $custNumber = $this->request->getPost('number');
            $detail = $this->orderServ->detail($trxCode, $custNumber);

            if ($detail){
                $this->response->setJSON([
                    "success"=>true,
                    "data"=>$detail
                ]);
            } else {
                show_error("Pesanan tidak ditemukan. Periksa kode transaksi dan nomor tujuan.");
            }

        } catch(\Throwable $e){
            $msg = log_error($e);
            return responseJsonErr($msg);
        }


    }

    
}

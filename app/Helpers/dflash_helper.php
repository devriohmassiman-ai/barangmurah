<?php
//Isi dengan data member anda 

// function generateSign($product,$dest,$refID) { 
   
//    $template = "OtomaX|" 
//       . env("dflash_member_id") 
//       . "|" . $product 
//       . "|" . $dest 
//       . "|" . $refID 
//       . "|" . env("dflash_pin") 
//       . "|" . env("dflash_password");

//    $signcode = base64_encode($template, true);
//    $sign = str_replace("/", "_", str_replace("+", "-" ,rtrim($template, "="))); 
//    return $sign; 
// } 


// function TopUp($product,$dest,$refID) { 
//    $sign = generateSign($product,$dest,$refID); 
//    $url = "http://".env("dflash_ip")
//       . "/trx?memberID=". env("dflash_member_id")
//       . "&product=". $product
//       . "&dest=". $dest
//       . "&refID=". $refID
//       . "&sign=". $sign; 
//    $data = file_get_contents($url); 
//    $result = json_decode($data,true); 
//    return $result; 
// } 



// function CheckTrxByID($refID) { 
//    $sign = generateSign("","",$refID); 
//    $url = "http://" . env("dflash_ip") 
//       ."/check?memberID=".env("dflash_member_id")
//       . "&refID=".$refID
//       . "&sign=".$sign; 
//    $data = file_get_contents($url); 
//    $result = json_decode($data,true); 
//    return $result; } 

function CheckTrxByNo($product,$dest) { 
   $sign = generateSign($product,$dest,”); 
   $url = "http://".env("dflash_ip")."/check?memberID=" . env("dflash_member_id") 
         ."&product=".$product
         ."&dest=".$dest
         ."&sign=".$sign; 
   $data = file_get_contents($url); 
   $result = json_decode($data,true); 
   return $result;
}

function Balance() { 
   $sign = generateSign("","",""); 
   $url = "http://" .env("dflash_ip") 
   . "/balance?memberID="
   . env("dflash_member_id")
   . "&sign=".$sign; 
   $data = file_get_contents($url);
    $result = json_decode($data,true); 
    return $result;
}


function PriceList() {
   $url = 'https://home2.dflash.co.id/harga/pricelist_json.php';
   $cookieFile = WRITEPATH . 'cache/dflash_cookie.txt'; // Jika pakai PHP native, ganti jadi 'cookie.txt'

   $ch = curl_init($url);
   curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_TIMEOUT        => 30,
      CURLOPT_SSL_VERIFYPEER => false,
      CURLOPT_ENCODING       => '',
      CURLOPT_COOKIEJAR      => $cookieFile,
      CURLOPT_COOKIEFILE     => $cookieFile,
      CURLOPT_HTTPHEADER     => [
         'Host: home2.dflash.co.id',
         'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
         'Accept: application/json, text/plain, */*',
         'Accept-Language: id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7',
         'Referer: https://home2.dflash.co.id/',
         'Connection: keep-alive'
      ]
   ]);

   $response = curl_exec($ch);
   $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
   $error    = curl_error($ch);
   curl_close($ch);

   if ($httpCode === 200) {
      // Simpan ke file lokal agar tidak perlu request berulang kali saat ngoding
      file_put_contents(WRITEPATH . 'cache/pricelist_dflash.json', $response);
      
      $data = json_decode($response, true);
      return $data;
   } else {
      return "Gagal (HTTP $httpCode): $error";
   }
}



function requestDflash(string $url){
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

   if ($httpCode !== 200 || !$response) {
      return null;
   }

   // dd($response);

   return $response;
}  
?>


<?php
function printr($data=array()){
	echo "<pre>";
	print_r($data);
	echo "</pre>";
}
function printx($data=array()){
    echo "<pre>";
    print_r($data);
    echo "</pre>";
    exit;
}

function array_to_hash($key, $array=[]){
    $res = [];

    foreach ($array as $l => $val){
        if (!empty($val[$key])){
            $newKey = $val[$key];
            $res[$newKey] = $val;
        }
    }

    return $res;
}

function prodImgPath($img){
    return base_url("img/$img.jpg");
}

function discount_price($price, $percent){
    return $price - roundDiscount($price, $percent);
}



function checkactive($value){	
	$uri = service('uri');
	$segment = $uri->getSegment(1);
	if ($segment == $value){
		return 'active';
	}

	

	return '';
}
function roundNFormat($number)
{
    $number = roundNumber($number);

   if ($number == floor($number)) {
        return number_format($number, 0, ',', '.');
    }

    return number_format($number, 2, ',', '.');
}


function roundNumber($number)
{
    $number = round((float) $number, 2);

    return $number == floor($number)
        ? (int) $number
        : $number;
}

function roundDiscount($price=0, $discount=0){
    return (int) round($price * $discount / 100);
}




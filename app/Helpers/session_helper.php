<?php
function loginRegister ($value){
	$sessNm = env("TOKOONLINE_SESSION_LOGIN_NM");
	session()->set([
     $sessNm => [
        'customer_login' => true,
        'customer_id'  => $value['id'],
        'customer_name'  => $value['name'],
        'customer_email' => $value['email'],
        'customer_phone' => $value['phone'],
     ]
   ]);
return true;
}

function loginSession(){
	$sessNm = env("TOKOONLINE_SESSION_LOGIN_NM");
	$value = session()->get($sessNm);
	return $value;
}

function loginRemove (){
	$sessNm = env("TOKOONLINE_SESSION_LOGIN_NM");
	session()->remove($sessNm);
	return true;
}

function loggedUserId(){
	$value = loginSession();
	if ($value) return $value['customer_id'] ?? null;
	else return null;
}

function loggedName(){
	$value = loginSession();
	if ($value) return $value['customer_name'];
	else return null;
}

function loggedEmail(){
	$value = loginSession();
	if ($value) return $value['customer_email'];
	else return null;
}

function loggedPhone(){
	$value = loginSession();
	if ($value) return $value['customer_phone'] ?? "";
	else return null;
}


<?php
function show_error($message="", $data=[]){
	$pref = env("kasimurah_prefix_err_app");
	$prefDt = env("kasimurah_prefix_data_for_log");
	
	if (str_starts_with($message, $pref)) {
		throw new \Exception($message);

    } else{
		$message = $pref . $message;
		if ($data){
			$message .= $prefDt . json_encode($data);
		}

		throw new \Exception($message);

    }
}

function view_error_get($e){
	$msg = log_error($e);
	$data = array("message" => $msg);
	return view("errors/get", $data);
}

function validationMsg($message){
	

	$prefixUser = env('kasimurah_prefix_err_app');
	$prefixLogBase = env('kasimurah_prefix_data_for_log');

	if (str_contains($message, $prefixUser)) {
	   $afterPrefix = explode($prefixUser, $message, 2)[1];
	   $errStr   = explode($prefixLogBase, $afterPrefix, 2)[0];
	   $errStr   = trim($errStr);
	} else {
	   $errStr = "server error, please see log";
	}

	return $errStr;
}

function log_error($e){
	log_message('error', PHP_EOL . str_repeat('=', 60) . PHP_EOL
	    . "ERROR : {$e->getMessage()}" . PHP_EOL
	    . "FILE  : {$e->getFile()}" . PHP_EOL
	    . "LINE  : {$e->getLine()}" . PHP_EOL
	    . "USERID : " . loggedUserId()  . PHP_EOL
	    . "DETAIL : " . $e->getTraceAsString() . PHP_EOL
	    . str_repeat('=', 60)
	);

	return validationMsg($e->getMessage());
}

function responseJsonErr($message, $data=[]){
	return service('response')
        ->setStatusCode(400)
		->setJSON(
	        array_merge([
	            'success' => 0,
	            'message' => $message
	        ], $data)
    	);
} 

function responseJsonViewErr($message, $data=[]){
	$html = view("errors/html/ajx_view",array("message"=>$message));
	return service('response')->setJSON(
        array_merge([
            'success' => 0,
            'html' => $html,
        ], $data)
    );
} 

function databaseJsonErr($datatableReq){
	return service('response')->setJSON([
    	"draw" => $datatableReq['draw'],
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => []
	]);
}
?>
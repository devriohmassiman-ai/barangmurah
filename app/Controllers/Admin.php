<?php

namespace App\Controllers;

class Admin extends BaseController
{


    function __construct(){
    }

    function bantuan(){
        return view('admin/bantuan');
    }

    
}

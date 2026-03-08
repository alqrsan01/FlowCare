<?php

namespace App\Controllers;

use App\Services\CustomerService;

class CustomerController
{
    public static function register()
    {
        $data = $_POST;

        $file = $_FILES["id_image"] ?? null;

        $id = CustomerService::register($data,$file);

        echo json_encode([
            "message"=>"Customer registered",
            "id"=>$id
        ]);
    }
}
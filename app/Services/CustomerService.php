<?php

namespace App\Services;

use App\Repositories\CustomerRepository;

class CustomerService
{
    public static function register($data,$file)
    {
        $imagePath = FileService::uploadCustomerId($file);

        $password = password_hash(
            $data["password"],
            PASSWORD_BCRYPT
        );

        return CustomerRepository::create(
            $data["name"],
            $data["email"],
            $password,
            $data["phone"],
            $imagePath
        );
    }
}
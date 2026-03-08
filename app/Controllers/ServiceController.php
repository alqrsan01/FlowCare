<?php

namespace App\Controllers;

use App\Services\ServiceTypeService;

class ServiceController
{
    public static function byBranch($vars)
    {
        $services = ServiceTypeService::byBranch($vars["id"]);

        echo json_encode($services);
    }
}
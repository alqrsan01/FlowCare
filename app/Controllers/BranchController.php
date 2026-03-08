<?php

namespace App\Controllers;

use App\Services\BranchService;

class BranchController
{
    public static function list()
    {
        $branches = BranchService::getAll();

        echo json_encode($branches);
    }
}
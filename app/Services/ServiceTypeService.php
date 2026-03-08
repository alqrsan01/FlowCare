<?php

namespace App\Services;

use App\Repositories\ServiceTypeRepository;

class ServiceTypeService
{
    public static function byBranch($branchId)
    {
        return ServiceTypeRepository::byBranch($branchId);
    }
}
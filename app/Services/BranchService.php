<?php
namespace App\Services;

use App\Repositories\BranchRepository;

class BranchService
{
    public static function getAll()
    {
        return BranchRepository::all();
    }
}

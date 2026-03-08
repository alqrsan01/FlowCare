<?php

namespace App\Repositories;

use App\Config\Database;

class ServiceTypeRepository
{
    public static function byBranch($branchId)
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            "SELECT id,name,duration_minutes
             FROM service_types
             WHERE branch_id = :branch"
        );

        $stmt->execute([
            "branch" => $branchId
        ]);

        return $stmt->fetchAll();
    }
}
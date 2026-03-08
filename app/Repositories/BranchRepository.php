<?php
namespace App\Repositories;

use App\Config\Database;

class BranchRepository
{
    public static function all()
    {
        $db = Database::connect();

        $stmt = $db->query("SELECT id,name,location FROM branches");

        return $stmt->fetchAll();
    }
}

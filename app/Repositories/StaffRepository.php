<?php

namespace App\Repositories;

use App\Config\Database;
use PDO;

class StaffRepository
{
    public static function all()
    {
        $db = Database::connect();

        $stmt = $db->query("SELECT * FROM staff");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
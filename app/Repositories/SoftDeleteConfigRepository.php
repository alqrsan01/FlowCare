<?php

namespace App\Repositories;

use App\Config\Database;
use PDO;

class SoftDeleteConfigRepository
{
    public static function getRetentionDays()
    {
        $db = Database::connect();

        $stmt = $db->query(
            "SELECT retention_days
             FROM soft_delete_config
             LIMIT 1"
        );

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row["retention_days"];
    }
}
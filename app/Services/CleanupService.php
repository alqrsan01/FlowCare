<?php
namespace App\Services;

use App\Repositories\SlotRepository;
use App\Repositories\SoftDeleteConfigRepository;

class CleanupService
{
    public static function cleanupSlots()
    {
        $days = SoftDeleteConfigRepository::getRetentionDays();

        return SlotRepository::hardDeleteExpired($days);
    }

    public static function hardDeleteExpired($days)
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            "DELETE FROM slots
         WHERE deleted_at IS NOT NULL
         AND deleted_at < NOW() - INTERVAL '$days days'"
        );

        $stmt->execute();

        return $stmt->rowCount();
    }
}

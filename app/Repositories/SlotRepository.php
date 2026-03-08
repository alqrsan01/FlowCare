<?php
namespace App\Repositories;

use App\Config\Database;

class SlotRepository
{
    public static function available()
    {
        $db = Database::connect();

        $stmt = $db->query(
            "SELECT *
             FROM slots
             WHERE deleted_at IS NULL"
        );

        return $stmt->fetchAll();
    }

    public static function softDelete($id)
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            "UPDATE slots
             SET deleted_at = NOW()
             WHERE id = :id"
        );

        $stmt->execute([
            "id" => $id,
        ]);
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

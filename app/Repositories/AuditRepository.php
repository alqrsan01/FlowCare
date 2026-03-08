<?php
namespace App\Repositories;

use App\Config\Database;

class AuditRepository
{
    public static function create(
        $actorId,
        $actorRole,
        $action,
        $entityType,
        $entityId,
        $branchId = null,
        $metadata = []
    ) {
        $db = Database::connect();

        $stmt = $db->prepare(
            "INSERT INTO audit_logs
            (actor_id,actor_role,action,entity_type,entity_id,branch_id,metadata)
            VALUES (:actor,:role,:action,:type,:entity,:branch,:meta)"
        );

        $stmt->execute([
            "actor"  => $actorId,
            "role"   => $actorRole,
            "action" => $action,
            "type"   => $entityType,
            "entity" => $entityId,
            "branch" => $branchId,
            "meta"   => json_encode($metadata),
        ]);
    }

    public static function all()
    {
        $db = Database::connect();

        $stmt = $db->query(
            "SELECT *
             FROM audit_logs
             ORDER BY created_at DESC"
        );

        return $stmt->fetchAll();
    }

    public static function export()
    {
        $db = Database::connect();

        $stmt = $db->query(
            "SELECT
            actor_id,
            actor_role,
            action,
            entity_type,
            entity_id,
            branch_id,
            metadata,
            created_at
        FROM audit_logs
        ORDER BY created_at DESC"
        );

        return $stmt->fetchAll();
    }
}

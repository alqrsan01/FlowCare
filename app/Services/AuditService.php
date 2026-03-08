<?php
namespace App\Services;

use App\Config\Database;

class AuditService
{
    public static function log($actorId, $actorRole, $action, $entityType, $entityId, $branchId = null, $metadata = [])
    {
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
}

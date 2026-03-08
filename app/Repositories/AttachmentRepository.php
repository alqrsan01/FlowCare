<?php

namespace App\Repositories;

use App\Config\Database;

class AttachmentRepository
{
    public static function create($appointmentId,$path)
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            "INSERT INTO attachments
            (appointment_id,file_path)
            VALUES (:appointment,:path)"
        );

        $stmt->execute([
            "appointment"=>$appointmentId,
            "path"=>$path
        ]);
    }
}
<?php

namespace App\Repositories;

use App\Config\Database;
use PDO;

class AppointmentRepository
{
    public static function create($customerId,$slotId)
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            "INSERT INTO appointments
             (customer_id,slot_id,status)
             VALUES (:customer,:slot,'booked')"
        );

        $stmt->execute([
            "customer"=>$customerId,
            "slot"=>$slotId
        ]);

        return $db->lastInsertId();
    }

    public static function byCustomer($customerId)
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            "SELECT *
             FROM appointments
             WHERE customer_id=:customer"
        );

        $stmt->execute([
            "customer"=>$customerId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function cancel($id)
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            "UPDATE appointments
             SET status='cancelled'
             WHERE id=:id"
        );

        return $stmt->execute([
            "id"=>$id
        ]);
    }
}
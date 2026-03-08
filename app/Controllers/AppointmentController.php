<?php
namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Services\AppointmentService;

class AppointmentController
{
    public static function book()
    {
        $user = AuthMiddleware::handle();

        $slotId = $_POST["slot_id"];

        $file = $_FILES["attachment"] ?? null;

        $id = AppointmentService::bookWithAttachment(
            $user["id"],
            $slotId,
            $file
        );

        echo json_encode([
            "message" => "Appointment booked",
            "id"      => $id,
        ]);
    }

    public static function my()
    {
        $user = AuthMiddleware::handle();

        $appointments = AppointmentService::getCustomerAppointments(
            $user["id"]
        );

        echo json_encode($appointments);
    }

    public static function cancel($vars)
    {
        $user = AuthMiddleware::handle();
        AppointmentService::cancel(
            $vars["id"],
            $user
        );

        echo json_encode([
            "message" => "Appointment cancelled",
        ]);
    }
}

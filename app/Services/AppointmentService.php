<?php
namespace App\Services;

use App\Repositories\AppointmentRepository;
use App\Repositories\AttachmentRepository;
use App\Services\AuditService;
use App\Services\FileService;

class AppointmentService
{
    public static function book($customerId, $slotId)
    {
        return AppointmentRepository::create($customerId, $slotId);
    }

    public static function getCustomerAppointments($customerId)
    {
        return AppointmentRepository::byCustomer($customerId);
    }

    public static function cancel($appointmentId, $user)
    {
        AppointmentRepository::cancel($appointmentId);

        AuditService::log(
            $user["id"],
            "customer",
            "appointment_cancelled",
            "appointment",
            $appointmentId
        );
    }
    public static function bookWithAttachment($customerId, $slotId, $file = null)
    {
        $appointmentId = AppointmentRepository::create(
            $customerId,
            $slotId
        );

        AuditService::log(
            $customerId,
            "customer",
            "appointment_created",
            "appointment",
            $appointmentId
        );

        if ($file) {
            $path = FileService::uploadAttachment($file);

            AttachmentRepository::create(
                $appointmentId,
                $path
            );
        }

        return $appointmentId;
    }
}

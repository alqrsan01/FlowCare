<?php
namespace App\Services;

use App\Repositories\SlotRepository;
use App\Services\AuditService;

class SlotService
{
    public static function getAvailableSlots()
    {
        return SlotRepository::available();
    }

    public static function deleteSlot($id, $userId)
    {
        SlotRepository::softDelete($id);

        AuditService::log(
            $userId,
            "manager",
            "slot_deleted",
            "slot",
            $id
        );
    }
}

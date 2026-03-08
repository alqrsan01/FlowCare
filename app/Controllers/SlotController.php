<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Services\SlotService;

class SlotController
{
    public static function list()
    {
        $slots = SlotService::getAvailableSlots();

        echo json_encode($slots);
    }

    public static function delete($vars)
    {
        $user = AuthMiddleware::handle();

        SlotService::deleteSlot($vars["id"], $user["id"]);

        echo json_encode([
            "message" => "Slot deleted"
        ]);
    }
}
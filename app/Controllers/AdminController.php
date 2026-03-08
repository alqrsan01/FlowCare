<?php

namespace App\Controllers;

use App\Services\CleanupService;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;

class AdminController
{
    public static function cleanup()
    {
        $user = AuthMiddleware::handle();

        RoleMiddleware::check($user,[
            '11111111-1111-1111-1111-111111111111'
        ]);

        $deleted = CleanupService::cleanupSlots();

        echo json_encode([
            "message"=>"Cleanup completed",
            "deleted_records"=>$deleted
        ]);
    }
}
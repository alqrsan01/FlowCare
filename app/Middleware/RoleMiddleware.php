<?php

namespace App\Middleware;

class RoleMiddleware
{
    public static function check($user, $allowedRoles)
    {
        if (!$user) {
            http_response_code(401);

            echo json_encode([
                "error" => "Unauthorized"
            ]);

            exit;
        }

        if (!in_array($user['role_id'], $allowedRoles)) {

            http_response_code(403);

            echo json_encode([
                "error" => "Forbidden - insufficient permissions"
            ]);

            exit;
        }
    }
}
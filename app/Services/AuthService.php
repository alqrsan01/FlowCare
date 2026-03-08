<?php
namespace App\Services;

use App\Config\Database;
use App\Repositories\AuditRepository;
use PDO;

class AuthService
{
    public static function authenticate()
    {
        if (! isset($_SERVER['PHP_AUTH_USER'])) {
            self::unauthorized();
        }

        $email    = $_SERVER['PHP_AUTH_USER'];
        $password = $_SERVER['PHP_AUTH_PW'];

        $db = Database::connect();

        $stmt = $db->prepare("SELECT * FROM staff WHERE email = :email");
        $stmt->execute(['email' => $email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (! $user || ! password_verify($password, $user['password'])) {
            self::unauthorized();
        }

        return $user;
    }

    private static function unauthorized()
    {
        header('WWW-Authenticate: Basic realm="FlowCare API"');
        http_response_code(401);

        echo json_encode([
            "error" => "Unauthorized",
        ]);

        exit;
    }

    public static function getAllLogs()
    {
        return AuditRepository::all();
    }

    public static function log(
        $actorId,
        $actorRole,
        $action,
        $entityType,
        $entityId,
        $branchId = null,
        $metadata = []
    ) {
        AuditRepository::create(
            $actorId,
            $actorRole,
            $action,
            $entityType,
            $entityId,
            $branchId,
            $metadata
        );
    }
}

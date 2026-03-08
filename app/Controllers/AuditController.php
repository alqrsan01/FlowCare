<?php
namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Repositories\AuditRepository;
use App\Services\ExportService;

class AuditController
{
    public static function list()
    {
        $user = AuthMiddleware::handle();

        RoleMiddleware::check($user, [
            '11111111-1111-1111-1111-111111111111',
        ]);

        echo json_encode(
            AuditRepository::all()
        );
    }

    public static function export()
    {
        $user = AuthMiddleware::handle();

        RoleMiddleware::check($user, [
            '11111111-1111-1111-1111-111111111111',
        ]);

        $logs = AuditRepository::export();

        $csv = ExportService::auditLogsToCSV($logs);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="audit_logs.csv"');

        echo $csv;
    }
}

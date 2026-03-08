<?php
namespace App\Services;

use League\Csv\Writer;

class ExportService
{
    public static function auditLogsToCSV($logs)
    {
        $csv = Writer::createFromString('');

        $csv->insertOne([
            'actor_id',
            'actor_role',
            'action',
            'entity_type',
            'entity_id',
            'branch_id',
            'metadata',
            'created_at',
        ]);

        foreach ($logs as $log) {
            $csv->insertOne($log);
        }

        return $csv->toString();
    }
}

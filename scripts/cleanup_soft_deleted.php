<?php

require __DIR__.'/../vendor/autoload.php';

use App\Config\Database;

$db = Database::connect();

$stmt = $db->query("
DELETE FROM slots
WHERE deleted_at IS NOT NULL
AND deleted_at < NOW() - INTERVAL '30 days'
");

echo "Cleanup completed\n";
<?php

require __DIR__.'/../vendor/autoload.php';

use App\Services\CleanupService;

$deleted = CleanupService::cleanupSlots();

echo "Deleted $deleted expired slots\n";
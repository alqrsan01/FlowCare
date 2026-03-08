<?php

use App\Controllers\AdminController;
use App\Controllers\AppointmentController;
use App\Controllers\AuditController;
use App\Controllers\BranchController;
use App\Controllers\CustomerController;
use App\Controllers\ServiceController;
use App\Controllers\SlotController;
use App\Middleware\AuthMiddleware;

$r->addRoute('GET', '/health', function () {

    $user = AuthMiddleware::handle();

    echo json_encode([
        "message" => "Authenticated",
        "user"    => $user['email'],
    ]);
});

$r->addRoute('GET', '/branches', [BranchController::class, 'list']);
$r->addRoute('GET', '/branches/{id}/services', [ServiceController::class, 'byBranch']);

$r->addRoute('GET', '/slots', [SlotController::class, 'list']);

$r->addRoute('POST', '/appointments', [AppointmentController::class, 'book']);

$r->addRoute('GET', '/appointments/my', [AppointmentController::class, 'my']);

$r->addRoute('POST', '/appointments/{id}/cancel', [AppointmentController::class, 'cancel']);

$r->addRoute('DELETE', '/slots/{id}', [SlotController::class, 'delete']);

$r->addRoute('GET', '/customers', [CustomerController::class, 'list']);

$r->addRoute('GET', '/audit-logs', [AuditController::class, 'list']);

$r->addRoute('POST', '/cleanup', [AdminController::class, 'cleanup']);

$r->addRoute('POST', '/register', [CustomerController::class, 'register']);

$r->addRoute(
    'GET',
    '/audit-logs/export',
    [AuditController::class,'export']
);
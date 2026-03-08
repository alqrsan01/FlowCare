<?php

$r->addRoute('GET', '/health', function () {
    echo json_encode([
        "status" => "FlowCare API running"
    ]);
});
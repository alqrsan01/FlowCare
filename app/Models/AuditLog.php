<?php

namespace App\Models;

class AuditLog
{
    public $id;
    public $actor_id;
    public $actor_role;
    public $action;
    public $entity_type;
    public $entity_id;
    public $branch_id;
    public $metadata;
}
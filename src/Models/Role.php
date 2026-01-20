<?php

namespace SeuVendor\PermissionManager\Models;

use Spatie\Permission\Models\Role as Model;

class Role extends Model
{
    public function __toString()
    {
        return $this->name;
    }
}

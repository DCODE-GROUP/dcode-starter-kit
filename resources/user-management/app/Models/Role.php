<?php

namespace App\Models;

use Database\Factories\RoleFactory;
use Dcodegroup\ActivityLog\Support\Traits\LastModifiedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    /** @use HasFactory<RoleFactory> */
    use HasFactory;

    use LastModifiedBy;

    public const string ADMIN = 'Admin';
}

<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use App\Models\Traits\HasUserTracking;

class Role extends SpatieRole
{
    use HasUserTracking;
}
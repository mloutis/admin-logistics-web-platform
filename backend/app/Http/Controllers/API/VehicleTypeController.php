<?php

namespace App\Http\Controllers\API;

use App\Models\VehicleType;

class VehicleTypeController extends BaseResourceController
{
    protected string $modelClass = VehicleType::class;
}

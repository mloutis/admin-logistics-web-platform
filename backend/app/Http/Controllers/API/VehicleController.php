<?php

namespace App\Http\Controllers\API;

use App\Models\Vehicle;

class VehicleController extends BaseResourceController
{
    protected string $modelClass = Vehicle::class;
}

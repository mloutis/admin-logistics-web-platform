<?php

namespace App\Http\Controllers\API;

use App\Models\VehicleRequest;

class VehicleRequestController extends BaseResourceController
{
    protected string $modelClass = VehicleRequest::class;
}

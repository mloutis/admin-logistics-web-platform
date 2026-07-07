<?php

namespace App\Http\Controllers\API;

use App\Models\ServiceRequest;

class ServiceRequestController extends BaseResourceController
{
    protected string $modelClass = ServiceRequest::class;
}

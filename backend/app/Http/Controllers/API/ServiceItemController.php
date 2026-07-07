<?php

namespace App\Http\Controllers\API;

use App\Models\ServiceItem;

class ServiceItemController extends BaseResourceController
{
    protected string $modelClass = ServiceItem::class;
}

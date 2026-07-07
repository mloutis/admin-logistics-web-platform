<?php

namespace App\Http\Controllers\API;

use App\Models\PurchaseOrder;

class PurchaseOrderController extends BaseResourceController
{
    protected string $modelClass = PurchaseOrder::class;
}

<?php

namespace App\Http\Controllers\API;

use App\Models\Supplier;

class SupplierController extends BaseResourceController
{
    protected string $modelClass = Supplier::class;
}

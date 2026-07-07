<?php

namespace App\Http\Controllers\API;

use App\Models\Invoice;

class InvoiceController extends BaseResourceController
{
    protected string $modelClass = Invoice::class;
}

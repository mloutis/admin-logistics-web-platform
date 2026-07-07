<?php

namespace App\Http\Controllers\API;

use App\Models\DeliveryNote;

class DeliveryNoteController extends BaseResourceController
{
    protected string $modelClass = DeliveryNote::class;
}

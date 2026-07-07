<?php

namespace App\Http\Controllers\API;

use App\Models\Reservation;

class ReservationController extends BaseResourceController
{
    protected string $modelClass = Reservation::class;
}

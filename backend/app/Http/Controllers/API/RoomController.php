<?php

namespace App\Http\Controllers\API;

use App\Models\Room;

class RoomController extends BaseResourceController
{
    protected string $modelClass = Room::class;
}

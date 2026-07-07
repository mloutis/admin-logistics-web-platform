<?php

namespace App\Http\Controllers\API;

use App\Models\Agent;

class AgentController extends BaseResourceController
{
    protected string $modelClass = Agent::class;
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleRequest extends Model
{
    protected $table = 'vehicle_requests';
    protected $primaryKey = 'vehicle_request_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['vehicle_request_id', 'vehicle_request_date', 'reservation_id', 'agent_id'];
}

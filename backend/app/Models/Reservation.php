<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'reservation_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['reservation_id', 'reservation_start_date', 'reservation_end_date', 'reservation_start_time', 'reservation_end_time', 'room_id', 'room_request_id'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $table = 'purchase_orders';
    protected $primaryKey = 'purchase_order_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['purchase_order_id', 'purchase_order_date', 'external_room_start_date', 'external_room_end_date', 'vehicle_rental_start_date', 'vehicle_rental_end_date', 'room_request_id', 'service_request_id', 'vehicle_request_id', 'supplier_id'];
}

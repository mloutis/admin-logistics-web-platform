<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table = 'invoices';
    protected $primaryKey = 'invoice_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['invoice_id', 'invoice_date', 'room_rental_price', 'reservation_id', 'supplier_id', 'service_request_id', 'vehicle_request_id'];
}

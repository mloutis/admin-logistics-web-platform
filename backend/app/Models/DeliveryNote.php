<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryNote extends Model
{
    protected $table = 'delivery_notes';
    protected $primaryKey = 'delivery_note_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['delivery_note_id', 'delivery_note_date', 'supplier_id', 'invoice_id', 'service_request_id'];
}

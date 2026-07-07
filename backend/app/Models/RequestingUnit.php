<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestingUnit extends Model
{
    protected $table = 'requesting_units';
    protected $primaryKey = 'unit_code';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['unit_code', 'unit_name'];
}

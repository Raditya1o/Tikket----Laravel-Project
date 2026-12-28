<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tiket extends Model
{
    protected $table = 'ticket_bookings';
    protected $fillable = [
        'id',
        'customer_name',
        'customer_email',
        'category_id',
        'event_date',
        'quantity',
        'unit_price',
        'total_price',
        'status',
    ];
}
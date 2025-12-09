<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'fabric_type',
        'style',
        'start_date',
        'expected_pickup_date',
        'cost_of_sewing',
        'amount_charged',
    ];
}

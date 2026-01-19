<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'furniture_type',
        'quantity',
        'date',
        'time',
        'payment',
        'total_price',
        'user_id',
    ];

    protected $casts = [
        'date' => 'date',
        'quantity' => 'integer',
        'total_price' => 'decimal:2',
    ];


    public static $prices = [
        'табурет' => 500,
        'стул' => 1500,
        'кресло' => 3000,
        'диван' => 10000,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function calculateTotalPrice()
    {
        return self::$prices[$this->furniture_type] * $this->quantity;
    }


    public function getFormattedTotalPriceAttribute()
    {
        return number_format($this->total_price, 0, '', ' ') . ' ₽';
    }
}
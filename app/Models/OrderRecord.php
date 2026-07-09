<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderRecord extends Model
{
    protected $table = 'order_records';

    protected $fillable = [
        'order_no', 'customer_id', 'product_id', 'model', 'price',
        'payment_status', 'delivery_status', 'assigned_to',
        'order_date', 'delivery_date', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'order_date' => 'date',
            'delivery_date' => 'date',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function assignee()
    {
        return $this->belongsTo(Staff::class, 'assigned_to');
    }
}

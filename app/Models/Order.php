<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Order extends Model
{
    use HasFactory;

    // app/Models/Order.php
protected $fillable = ['customer_id', 'product_id', 'order_number', 'total_amount', 'quantity', 'status'];

    // Relationship: Each order belongs to one customer
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    // Relationship: An order has many products (and vice versa)
    // We use belongsToMany for Many-to-Many relationships
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
                    ->withPivot('quantity') // This lets us access the quantity column
                    ->withTimestamps();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;
    // These are the fields we allow to be saved
    protected $fillable = ['name', 'category_code'];

    // Relationship: One Category has Many Products
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}

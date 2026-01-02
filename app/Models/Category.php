<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Add the relationship return type for better code completion
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    // This allows the 'name' field to be saved via Category::create()
    protected $fillable = ['name'];

    /**
     * Get the products for the category.
     * One Category HAS MANY Products
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
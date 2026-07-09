<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'category'];

    public function models()
    {
        return $this->hasMany(ProductModel::class);
    }

    public function inventory()
    {
        return $this->hasMany(Inventory::class);
    }
}

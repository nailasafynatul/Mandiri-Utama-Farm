<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model {
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 
        'price', 'stock', 'weight', 'image_path'
    ];

    protected function weight(): Attribute
    {
        return Attribute::make(
            get: fn (int $value) => $value / 1000,
            set: fn (float $value) => (int) ($value * 1000),
        );
    }

    protected function description(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => $value !== null ? strip_tags($value) : null,
        );
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function orderItems() {
        return $this->hasMany(OrderItem::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'instructor_name', 
        'price',
        'duration',
        'image',
        'is_published',
    ];

    protected $casts = [
        'price' => 'float',
        'is_published' => 'boolean',
    ];

    // Category Relationship
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
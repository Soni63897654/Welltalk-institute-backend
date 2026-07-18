<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransformationStage extends Model
{
    use HasFactory;

    // Table name define karna optional hai agar naming convention standard hai, 
    // par clear rehne ke liye yahan add kar diya hai.
    protected $table = 'transformation_stages';

    // Mass assignment ke liye fields ko fillable array mein zaroor daalein
    protected $fillable = [
        'title',
        'slug',
        'icon_class',
        'video_url',
        'image',
        'description',
        'sort_order',
        'status',
    ];
}
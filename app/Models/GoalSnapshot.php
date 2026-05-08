<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoalSnapshot extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'goal_id',
        'task_id',
        'screen',
        'loop_no',
        'status',
        'snapshot_json'
    ];
}
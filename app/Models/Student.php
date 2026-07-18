<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'city',
        'state',
        'dob',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
<?php

// app/Models/UserLogginData.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLogginData extends Model
{
    use HasFactory;

    protected $table = 'user_loggin_data';
    protected $primaryKey = 'loggin_id';

    protected $fillable = [
        'user_id', 'status', 'time_stamp', 'user_lat', 'user_lng', 'added_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

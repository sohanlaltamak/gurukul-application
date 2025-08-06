<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverLogin extends Model
{
    use HasFactory;

    protected $table = 'driverlogin';
    protected $primaryKey = 'id';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}

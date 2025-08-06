<?php
// app/Models/Admin.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'admin';

    protected $fillable = [
        'username',
        'password',
        'email',
        'last_signin',
        'created_date',
        'ip',
        'verification_key',
        'admin_group',
        'name',
        'address',
        'address2',
        'city',
        'state',
        'zip',
    ];

    protected $hidden = [
        'password',
        'verification_key',
    ];

    public function getAuthIdentifierName()
    {
        return 'username';
    }

    public function usersGroup()
    {
        return $this->belongsTo(UsersGroup::class, 'admin_group');
    }
}

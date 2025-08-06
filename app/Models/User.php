<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
     use HasFactory, HasApiTokens;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'phone',
        'merchant_email',
        'merchant_phone',
        'created_date',
        'admin_group',
        'and_token',
        'user_version',
        'curr_version',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function usersGroup()
    {
        return $this->belongsTo(UsersGroup::class, 'admin_group');
    }

    public function sellerForms()
    {
        return $this->hasMany(SellerForm::class, 'seller_id');
    }

    public function partyDetails()
    {
        return $this->hasMany(PartyDetail::class, 'seller_id');
    }

    public function tadaFunds()
    {
        return $this->hasMany(TadaFund::class, 'seller_id');
    }

    public function trackingData()
    {
        return $this->hasMany(TrackingData::class, 'user_id');
    }

    public function loginData()
    {
        return $this->hasMany(UserLogginData::class, 'user_id');
    }
}

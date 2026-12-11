<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use Notifiable;

    // أضف هذا السطر هنا ليقرأ من الجدول المفرد customer
    protected $table = 'customer'; 

    protected $fillable = ['name', 'email', 'password', 'phone', 'address', 'role'];

    protected $hidden = ['password'];
}
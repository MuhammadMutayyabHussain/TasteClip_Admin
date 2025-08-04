<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin  extends Authenticatable
{
    protected $fillable = [
        'role_id',
        'first_name',
        'last_name',
        'image',
        'username',
        'email',
        'password',
        'status'
      ];
}

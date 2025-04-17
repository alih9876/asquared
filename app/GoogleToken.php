<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class GoogleToken extends Model
{
   

    protected $fillable = [
        'access_token',
        'refresh_token',
        'expires_in',
        'scope',
        'token_type',
        'created',
    ];
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    //
    protected   $guarded=[];


    public function user_name()
    {
        return $this->belongsTo('App\User', 'user_id');
    }
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PushLead extends Model
{
      protected $table = 'push_leads';

     protected $fillable = ['portal', 'header_signature','expected_signature','payload','created_at','updated_at'];
}

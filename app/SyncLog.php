<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
    protected $fillable = ['portal', 'last_synced_at'];
    public $timestamps = false;
}

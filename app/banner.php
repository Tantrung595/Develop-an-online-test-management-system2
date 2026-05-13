<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class banner extends Model
{
    protected $table="slide";
    public function Room()
    {
        return $this->hasMany('App\Room','id_room','id');
    }
}

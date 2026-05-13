<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class so_sanh extends Model
{
    //
    protected $table ='so_sanh';
    public function Room()
    {
    	return $this->hasMany('App\Room','id','id_room');
    }
}

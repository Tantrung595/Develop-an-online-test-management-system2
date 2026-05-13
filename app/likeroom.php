<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class likeroom extends Model
{
	protected $table = 'likeroom';
    //
    public function Room()
    {
    	return $this->hasMany('App\Room','id','id_room');
    }
}

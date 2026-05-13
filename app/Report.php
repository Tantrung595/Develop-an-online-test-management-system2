<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $table ='reports';
    public function Room()
	{
		return $this->hasMany('App\Room','id','id_room');
	}
	public function User()
	{
		return $this->hasMany('App\User','id','id_user');
	}
}

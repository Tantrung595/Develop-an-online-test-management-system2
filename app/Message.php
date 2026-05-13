<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'message';
    public function Room()
    {
    	return $this->hasMany('App\Room','id','id_room');
    }
    public function User()
    {
    	return $this->hasMany('App\User','id','id_user');
    }
    public function Oder()
    {
    	return $this->hasMany('App\oder','id','id_oder');
    }
    public function Booking()
    {
        return $this->hasMany('App\oder','id','id_booking');//ng viet binh luan
    }
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class oder extends Model
{
    //
    protected $with=['User','nguoidang','User1'];
    protected $table = 'oder';
    public function Room()
    {
    	return $this->hasMany('App\Room','id','id_room');
    }
    public function User()
    {
    	return $this->hasMany('App\User','id','id_user');//ng đatw
    }
    public function nguoidang()
    {
        return $this->hasMany('App\User','id','id_nguoidang');//người dăng
    }
    public function User1()
    {
        return $this->hasMany('App\User','id','nguoiviet');//ng viet binh luan
    }

}

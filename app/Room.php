<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    //
    protected $with=['User','comment','like','Loai_hinh'];
    protected $table ='room';
    public function Loai_hinh()
    {
        return $this->hasMany('App\loai_hinh','id','loai_hinh');
    }
    public function User()
    {
        return $this->hasMany('App\User','id','id_user');
    }
    public function Tien_nghi()
    {
        return $this->hasMany('App\tien_nghi','id','id');
    }
    public function oder()
    {
        return $this->hasMany('App\oder','id_room','id');
    }
    public function so_sanh()
    {
        return $this->hasOne('App\so_sanh','id_room','id');
    }
    public function like()
    {
        //return $this->belongstoMany('App\Room','likeroom','id_room','id_user');//ten table
        return $this->hasMany('App\likeroom','id_room','id');
    }
    public function getIdRoom()
    {
        return $this->hasMany('App\likeroom','id_room','id');
    }
    public function comment()
    {
        return $this->hasMany('App\comment','id_room','id');
    }
    public function Rate()
    {
        return $this->hasMany('App\RateModel','id_room','id');
    }

}

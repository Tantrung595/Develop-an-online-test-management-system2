<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class decentralizationModel extends Model
{
    protected $table ='decentralization';
    // public function setdecentralization()
    // {
    //     return $this->hasMany('App\setdecentralization','id','id');
    // }
    public function User()
    {
        return $this->hasMany('App\User','id','id_user');
    }
    public function setdecentralization()
    {
        return $this->hasMany('App\setdecentralization','id','code');
    }
}

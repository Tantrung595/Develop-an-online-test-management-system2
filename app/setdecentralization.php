<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class setdecentralization extends Model
{
	protected $with=['chucvu'];
    protected $table ='setdecentralization';
    public function User()
    {
        return $this->hasMany('App\User','code','id');
    }
    public function chucvu()
    {
        return $this->hasMany('App\decentralizationModel','id','id');
    }
}


<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class tinhthanhpho extends Model
{
    //
    protected $table ='devvn_tinhthanhpho';
    public function QuanHuyen()
    {
    	return $this->hasMany('App\quanhuyen','matp','id');
    }
    
    
}

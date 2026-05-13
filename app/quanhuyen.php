<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class quanhuyen extends Model
{
    //
    protected $table ='devvn_quanhuyen';
    public function XaPhuong()
    {
    	return $this->hasMany('App\xaphuong','maqh','id');
    }
}

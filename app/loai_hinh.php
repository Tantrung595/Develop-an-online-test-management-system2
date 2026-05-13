<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class loai_hinh extends Model
{
    //
    protected $table = 'loai_hinh';
    public function Room()
    {
    	return $this->hasMany('App\Room','loai_hinh','id');
    }
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class kt_comment extends Model
{
    //
    protected $table ='kt_comment';
    public function user()
    {
    	return $this->belongsTo('App\User','id_user','id');
    }
    
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class comment extends Model
{
    //
    protected $table ='comment';
    protected $with=['kt_comment'];
    public function user()
    {
    	return $this->belongsTo('App\User','id_user','id');
    }
    public function room()
    {
    	return $this->belongsTo('App\User','id_room','id');
    }
    public function kt_comment()
    {
        return $this->hasMany('App\kt_comment','id_comment','id');
    }
}

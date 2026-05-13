<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    
    protected $table ='user';
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];
    public function Room()
    {
        return $this->hasMany('App\Room','id_user','id');
    }
    public function oderRoom()
    {
        return $this->belongstoMany('App\Room','oder','id_user','id_room');//ten table
    }
    public function like1()
    {
        return $this->belongstoMany('App\Room','likeroom','id_user','id_room');//ten table
    }
    public function getIduser()
    {
        return $this->hasMany('App\likeroom','id_user','id');//ten table
    }
    public function SS()
    {
        return $this->belongstoMany('App\Room','so_sanh','id_user','id_room');//ten table
    }
    public function Message()
    {
        return $this->hasMany('App\Message','id_user','id');
    }
    public function Message1()
    {
        return $this->hasMany('App\Message','id_user1','id');
    }
    public function decentralization()
    {
        return $this->hasMany('App\decentralizationModel','id','code');
    }
    public function setdecentralization1()
    {
        return $this->hasMany('App\setdecentralization','id','code');
    }
    public function decentralization_user()
    {
        return $this->hasMany('App\decentralization_user','id','id');
    }
    public function Check($id , $truong)//check phân quyền
    {
        $user = User::find($id);
        foreach($user->setdecentralization1 as $get)
        {
            $value = $get->$truong;
            
        }
        return $value;
    }
}

<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\likeroom;
class like extends Controller
{
    public function like($id)
    {
    	if(Auth::check() == Null || Auth::user()->lv == 2)
    	{
    		return response()->json(array('code'=>'-2','mess'=>'Chưa đăng nhập'));
    	}
    	else
    	{
            $id_u = Auth::user()->id;
            $checkLike = likeroom::where('id_room',$id)->where(function($query){
                $query->where('id_user',Auth::user()->id);
            })->count();
            if($checkLike >0)
            {
               return response()->json(array('code'=>'1','mess'=>'Đã like')); 
            }else
            {
            $like1 = 0;
            $like = new likeroom;
            
            $like->id_room = $id;
            $like->id_user = $id_u;
            $like->save();
            $like1 = $this->countlike($id);
            return response()->json(array('code'=>'1','mess'=>'Đã like','like'=>$like->id,'countlike'=>$like1));                
            }

    	}
    }
    public function dislike ($id)
    {
        try {
        $countlike=0;
        $id_room = 0;
        $idnguoilike = Auth::user()->id;
        $like = likeroom::where('id_user',$idnguoilike)->where(function($query)use ($id)
            {
                
                    $query->where('id_room',$id);
                

            })->delete();

        //$id_room1 = $like->id_room;
        //$like->delete();
        $countlike = $this->countlike($id);
        return response()->json(array('code'=>'1','mess'=>'Đã huy like','countlike'=>$countlike));            
        } catch (Exception $e) {
          return response()->json(array('code'=>'-1','mess'=>'Lỗi'));   
        }

    }
    public function GetLikeDetail($id_room)
    {
        try {
            $like = likeroom::where('id_room',$id_room)->get();
            if(Auth::Check())
            {
                $id_userRequest = 0;
                $id_likeRequest = 0;
                
                $like1 = likeroom::where('id_room',$id_room)->where(function($query)
                    {
                        $query->where('id_user',Auth::user()->id);
                    })->get();
                foreach ($like1 as $key) 
                {
                    $id_likeRequest = $key->id;
                    $id_userRequest = $key->id_user;
                }
                if($id_userRequest == Auth::user()->id)
                {
                    return response()->json(array('code'=>'1','mess'=>'Đã like ','like'=>$like,'id_userRequest'=>$id_userRequest,'id_likeRequest'=>$id_likeRequest,'countlike'=>$like->count()));
                }else
                {
                    return response()->json(array('code'=>'0','mess'=>'Chưa like ','countlike'=>$like->count()));
                }
            }else
            {
                return response()->json(array('code'=>'0','mess'=>'Chưa like ','countlike'=>$like->count()));
            }

        } catch (Exception $e) {
            return response()->json(array('code'=>'-1','mess'=>'Lỗi '));
        }


    }
    public function countlike($id_room)
    {
        $like = likeroom::where('id_room',$id_room)->count();
        return $like;
    }

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\so_sanh;
use App\User;
use App\Room;
use Session;
class compressController extends Controller
{
    public function compress($id)
    {
    	
    	if(empty(Auth::user()))
    	{
            return response()->json(array('code'=>'-2','mess'=>'Bạn chưa đăng nhập'));
    		//return view('User/login/sign_in');
    	}
    	else
    	{
            if(Auth::user()->lv == 2)
            {
                return response()->json(array('code'=>'-3','mess'=>'Bạn chưa đăng nhập'));
            }
            $idname = Auth::user()->id;
            $count = so_sanh::where('id_user',$idname)->count();
            $count1 = so_sanh::where('id_user',$idname)->where(function($query)use($id){
                $query->where('id_room',$id);
            })->count();
    		if($count>=2)
    		{
                return response()->json(array('code'=>'2','mess'=>'So sánh tối đa 2 phòng'));
    			//return redirect()->back()->with('thongbao3','So sánh tối đa 2 phòng');
    		}
    		if($count <1 )
    		{	
    			$sosanh = new so_sanh;
	    		$sosanh->id_user = Auth::user()->id;
	    		$sosanh->id_room = $id;
	    		$sosanh->save();
                return response()->json(array('code'=>'0','mess'=>'Đã thêm phòng số '.$id.''));
	    		//return redirect()->back()->with('thongbao1','Đã thêm vào so sánh');
    			
    		}
    		if($count =1 )
    		{
                if($count1 > 0)
                {
                return response()->json(array('code'=>'-4','mess'=>'Căn phòng này đã tồn tại'));
                }else
                {
                $sosanh = new so_sanh;
                $sosanh->id_user = Auth::user()->id;
                $sosanh->id_room = $id;
                $sosanh->save();
                return response()->json(array('code'=>'1','mess'=>'Đã thêm phòng số '.$id.''));
                }

    		}
    		
    	}
    }
    public function GetCompress()
    {	
    	if(empty(Auth::user()))
    	{
    		return view('User/login/sign_in')->with('thongbao','Đăng nhập để so sánh');
    	}else
    	{
            $idname = Auth::user()->id;
            $count1 = so_sanh::where('id_user',$idname)->get();
    		return view('User/compress/compress',['count1'=>$count1]);
    	}
    	
    }
    public function UnCompress($id)
    {
        try {
        $get = so_sanh::find($id);
        $get->delete();
        return response()->json(array('code'=>'1','mess'=>'Đã xóa'));            
        } catch (Exception $e) {
            return response()->json(array('code'=>'-1','mess'=>'Lỗi'));
        }

    }
}

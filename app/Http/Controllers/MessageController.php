<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Message;
use Illuminate\Support\Facades\Auth;
class MessageController extends Controller
{
    //
    public function GetMessage()
    {
    	$id=Auth::user()->id;
    	if(Auth::user()->lv ==1)
    	{
    	$Message = Message::where('id_user',$id)->where(function($query){
    		$query->where('del',0);
    	})->orderBy('created_at', 'desc')->get();
    	
    	return response()->json(array('code'=>'1','mess'=>'Thành công', 'data'=>$Message));
    	}
    	if(Auth::user()->lv ==3)
    	{
    	$Message = Message::where('id_user1',$id)->where(function($query){
    		$query->where('del1',0);
    	})->orderBy('created_at', 'desc')->get();
    	return response()->json(array('code'=>'1','mess'=>'Thành công', 'data'=>$Message));
    	}
    }
    public function viewwwMess($id,$view)
    {
    	try {
    	$mess = Message::find($id);
    	$mess->$view =1;
    	$mess->save();
    	return response()->json(array('code'=>'1','mess'=>'Thành công'));    		
    	} catch (Exception $e) {
		return response()->json(array('code'=>'-1','mess'=>'thất bại'));       		
    	}

    }
    public function DelMess($id,$del)
    {
    	try {
    	$mess = Message::find($id);
    	$mess->$del =1;
    	$mess->save();
    	if($mess->del == 1 && $mess->del1 == 1)
    	{
    		$mess->delete();
    	}
    	return response()->json(array('code'=>'1','mess'=>'Thành công'));    		
    	} catch (Exception $e) {
		return response()->json(array('code'=>'-1','mess'=>'thất bại'));       		
    	}
    }
}

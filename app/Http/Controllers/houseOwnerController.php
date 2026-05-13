<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Room;
use App\oder;
use App\tien_nghi;
use App\loai_hinh;
use App\user;
use App\Message;
use Illuminate\Support\Facades\Auth;
class houseOwnerController extends Controller
{
    public function Index()
    {
    	return view('houseOwner/layout/body');
    }
    public function Char()
    {
    	$room = Room::all();
    	return view('houseOwner/display/Char',['room'=>$room]);
    }
    public function ListRoom()
    {
    	$oder = oder::all();
    	return view('houseOwner/display/ListRoom',['oder'=>$oder]);
    }
    public function GetPost()
    {
        $tien_nghi=tien_nghi::all();
        $loai_hinh=loai_hinh::all();
        return view('houseOwner/display/post',['loai_hinh'=>$loai_hinh],['tien_nghi'=>$tien_nghi]);
    }
    public function GetAccount()
    {
        if(empty(Auth::user()))
        {
            return redirect('User/sign_in');
        }else
        {
            
            return view('houseOwner/display/Account');
        }
    }
    public function GetMessage()
    {
        $tien_nghi=Message::where('id_user',Auth::user()->id)->orwhere('id_user1',Auth::user()->id)->get();
        return response()->json(array('msg'=> $tien_nghi));
    }
}

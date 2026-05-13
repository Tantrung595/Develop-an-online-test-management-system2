<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Room;
class Loai_hinhController extends Controller
{
    public function GetAll($id)
    {
    	$room = Room::where([['status','=',2],['loai_hinh','=',$id]])->paginate(9);
    	return view('User/Layout/product',['room2'=>$room]);	
    }
}

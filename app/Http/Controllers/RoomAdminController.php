<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Room;
use App\User;
use App\Message;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;
class RoomAdminController extends Controller
{
    public function Check($id , $truong)//check phân quyền
    {
        $user = User::find($id);
        foreach($user->setdecentralization1 as $get)
        {
            $value = $get->$truong;
            
        }
        return $value;
    }//end
    public function GetAllRoom($id)
    {
        $check = 0;
        if($id == 0)//get all room
        {
            $check = 0;
            $name = "Danh sách các phòng";
        }
        if($id ==1)//get room chua duyet
        {
            $check = 1;
            $name = "Các phòng chưa duyệt";
        }
        if ($id ==3) //get cac room da khoa
        {
            $check = 3;
            $name = "Các phòng đã khoá";
        }
        return View('admin/Room/GetAllRoom',['check'=>$check ,'name'=>$name]);
    }
    public function get($id ,$skip)
    {
        $end = 0;
        if($id == 0)
        {
            $room= Room::orderBy('id','desc')->skip($skip)->take(5)->get();
            $room1= Room::orderBy('id','desc')->count();
            if($room1 <= $skip)
            {
                $end = 1;
            }
            return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room,'room1'=>$room1,'end'=>$end));
        }else
        {
            $room= Room::where('status',$id)->orderBy('id','desc')->skip($skip)->take(5)->get();
            $room1= Room::where('status',$id)->count();
            if($room1 <= $skip)
            {
                $end = 1;
            }
            return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room,'room1'=>$room1,'end'=>$end));
        }
    	
    	return view('admin/Room/get',['room'=>$room]);
    }
    public function updatestatus($id,$status)
    {
        $room= Room::find($id);
        $room->status=$status;
        $room->save();
        return $room;
    }
    public function edit($id)
    {
        $id1= Auth::user()->id;
        $truong = 'read_post';
        $value = $this->Check($id1,$truong);
        
        if($value == 1)
        {
        return redirect()->back()->with('thongbao1','Bạn không có quyền');
        }else{
        $room1= Room::find($id);
        return view('admin/Room/chitiet',['room1'=>$room1]);
        } 

    }
    public function unlock($id)
    {
        $id1= Auth::user()->id;
        $truong = 'unPost';
        $value = $this->Check($id1,$truong);
        if($value ==1)
        {
        return redirect()->back()->with('thongbao1','Bạn không có quyền');
        }else
        {
        $room = $this->updatestatus($id,2);
        $mess = new Message;
        $mess->id_room5 = $id;
        $mess->id_user1 = $room->id_user;
        $mess->save();
        return redirect()->back()->with('thongbao','đã mở khoá bài');
        }

    }
    public function lock($id)
    {
        $id1= Auth::user()->id;
        $truong = 'post_status';
        $value = $this->Check($id1,$truong);
        if($value ==1)
        {
        return redirect()->back()->with('thongbao1','Bạn không có quyền');
        }else
        {
        $room = $this->updatestatus($id,3);
        $mess = new Message;
        $mess->id_room3 = $id;
        $mess->id_user1 = $room->id_user;
        $mess->save();
        foreach ($room->User as $key) 
        {
            # code...
            $name = $key->FullName;
            $mail = $key->email;
        }

        $value = array(
            'code' => '9',
            'title'=>'Bài viết đã bị khoá',
            'address'=>$room->address,
            'name'=>$name,
            'noidung'=>'Vi phạm điều khoản'
            //'url'=>config('app.url').'\khoaluan\public\detail/'.$room->id,

        );
        Mail::to($mail)->send(new SendMail($value)); 
        return redirect()->back()->with('thongbao1','đã khoá bài');
        }

    }
        public function duyet($id)
    {

    	$room = $this->updatestatus($id,2);
        $mess = new Message;
        $mess->id_room2 = $id;
        $mess->id_user1 = $room->id_user;
        $mess->save();
        foreach ($room->User as $key) 
        {
            # code...
            $name = $key->FullName;
            $mail = $key->email;
        }
        $value = array(
            'code' => '7',
            'title'=>'Phòng đã được duyệt',
            'address'=>$room->address,
            'name'=>$name,
            //'url'=>config('app.url').'\khoaluan\public\detail/'.$room->id,

        );
        Mail::to($mail)->send(new SendMail($value)); 
    	return redirect()->back()->with('thongbao','Đã duyệt');
                                             
    }
    public function xoa($id)
    {
        $room = $this->updatestatus($id,4);
        $mess = new Message;
        $mess->id_room4 = $id;
        $mess->id_user1 = $room->id_user;
        $mess->save();
        return redirect('info/User/Get')->with('thongbao1','Đã Xoá');
    }
    // public function chuaduyet(){
    // 	$room= Room::where('status',1)->orderBy('id','desc')->paginate(5);
    // 	return view('admin/Room/get',['room'=>$room]);
    // }
    // public function huy(){
    // 	$room= Room::where('status',3)->orderBy('id','desc')->paginate(5);
    // 	return view('admin/Room/get',['room'=>$room]);
    // }
    public function hot()
    {
        $room= Room::where('hot',1)->paginate(5);
                return view('admin/Room/hot',['room'=>$room]);
    }
    public function addhot($id)
    {
       $room = Room::find($id);
       $room->hot =2; 
       $room->save();
       return response()->json(array('code'=>'2','mess'=>'Đã thêm hot'));
    }
        public function bohot($id)
    {
       $room = Room::find($id);
       $room->hot =1; 
       $room->save();
       return response()->json(array('code'=>'1','mess'=>'Đã bỏ hot'));
    }
    public function searchRoomAdmin($id)
    {
        $giatri = $request->value;
        $room = Room::where('id',$giatri)->orWhere('title',$giatri)->orWhere('address',$giatri)
        ->orWhere('price',$giatri)->orWhere('info',$giatri);
        //return view('admin/Banner/banner',['Allroom',$room]);
        return $room;
    }
    public function SeachAjaxx($value)
    {
        
            $giatri = $value;
            $data  = Room::where('address','LIKE','%'.$giatri.'%')->get();
            $output = '<ul  class="dropdown-menu" style="display:inline-block; word-break:break-all;margin-left: 30px;  width:500px; word-wrap:break-word; position:relative">';
            foreach ($data as $key) 
            {
                $output .='<li><a style="white-space:inherit; cursor: pointer;">'.$key->address.'</a></li>';
            }
            $output.= '</ul>';
            echo $output;
        
    }
    public function SearchRoom($value)
    {
        $chuoicat = str_replace("@","/",$value);
        $room = Room::where('address','LIKE','%'.$chuoicat.'%')->get();
        return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room ,'value'=>$chuoicat));
    }
    public function SearchRoom2($value)
    {
        $chuoicat = str_replace('@', '/', $value);
        $room = Room::where('address',$chuoicat)->first();
        return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room ,'value'=>$chuoicat,'diachi'=>$chuoicat,'diachi1'=>$value));        
    }
}

<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Room;
use App\loai_hinh;
use App\tien_nghi;
use App\Message;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;

class RoomController extends Controller
{
    //
    public function getAdd()
    {
    	$tien_nghi=tien_nghi::all();
    	$loai_hinh=loai_hinh::all();
    	return view('User/Page/PostAdd',['loai_hinh'=>$loai_hinh],['tien_nghi'=>$tien_nghi]);
    }
    public function PostAdd(Request $request)
    {
    	$this->validate($request,
            [
                //'name'=>'required|min:3|max:50|',//unique:loai_hinh,name (check ten da ton tai )
                'checkbox'=>'required',
                'title'=>'required',
                //'phone'=>'required|min:10',
                'Address1'=>'required',
                'sl'=>'required',
                'arena'=>'required',
                'title'=>'required|max:255',
                //'price'=>'integer',
                //'hinh'=>'required|mimes:jpeg,png,jpg|max248',
            ],
            [
                //'name.required'=>'Bạn Chưa nhập dữ liệu ',
                //'name.min'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.max'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.unique'=>'Tên đã tồn tại',
                'checkbox.required'=>'Bạn chưa chọn tiện nghi',
                'title.required'=>'Bạn chưa nhập Tiêu đề',
                'title.max'=>'Tiêu đề tối đa 255 kí tự',
                //'phone.required'=>'Bạn Chưa nhập Số điện thoại',
                //'hinh.required'=>'Bạn chưa Nhập Liệu',
                //'phone.integer'=>'Bạn Chưa nhập số',
                //'phone.min'=>'Số điện thoại không hợp lệ',
                'Address1.required'=>'Bạn chưa chọn địa chỉ',
                //'price.integer'=>'Thí Chủ hãy nhập số',
                //'file_img.image'=>'không phải định dạng ảnh (png , jpg , jpeg)',
                'sl.required'=>'Chưa Nhập số lượng phòng',
                'arena.required'=>'chưa nhập diện tích phòng',

            ]
        );
        if(Auth::user()->lv == 1 || Auth::user()->lv == 2)
        {
            return redirect()->back()->with('thongbao1','Bạn không phải đối tượng đăng tin');
        }else
        {
            $room = new Room;
            $room->title =$request->title;
            $room->area = $request->arena;
            $room->soluong= $request->sl;
            $room->status = 1;
            $room->id_user= $request->idUser;
            $room->loai_hinh=$request->loai_hinh;
            $room->lat = $request->lat;
            $room->lng=$request->lng;
            $room->address=$request->Address1;
            $room->info = $request->info;
            $room->view = 0;
            $room->hot= 1;
            $tien=$request->price;
            $a=str_replace(".","", $tien);
            $room->price =$a;
            $tien_nghi = $_POST['checkbox'];
            $vl =implode(" ",$tien_nghi);
            $room->tien_nghi=$vl;
            if($request->hinh ==Null)
            {
                $new_name='no.png';
            }else
            {
                $image=$request->file('hinh');
                $new_name = rand(). "." .$image->getClientOriginalExtension();
                $image->move(public_path("room"),$new_name);
                
            }
                
            $room->img=$new_name;
            $room->save();
            //dont mess
            $mess = new Message;
            $mess->id_user1 = Auth::user()->id;
            $mess->id_room1 = $room->id;
            $mess->save();

            //send mail
            $mail = Auth::user()->email;
            $name = Auth::user()->FullName;
            $value = array(
                'code'=>'10',
                'title'=>'Đăng tin',
                'name'=>$name,
                'address'=>$room->address,
            );
            Mail::to($mail)->send(new SendMail($value)); 
            return redirect()->back()->with('thongbao','Thêm thành công . Chờ quản trị duyệt');
        }
            
        
        

    }
    public function detail($id)
    {
        $room1 = Room::find($id);
        $room1->view=$room1->view+1;
        $room1->save();
        if($room1 ==Null)
        {
            return view('User/Layout/er');
        }else

        return view('User/Page/detail',['room1'=>$room1]);

    }
        public function Hot()
    {

        $room = Room::Where('hot',2)->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->paginate(9);
                return view('User/Layout/product',['room2'=>$room]);
    }
    public function new()
    {
        $loai="New";
        $room = Room::orderBy('created_at', 'desc')->where('status',2)
                ->paginate(9);
        return view('User/Layout/product',['room2'=>$room]);
    }
    public function getRoombyTP($value)
    {
$room = Room::Where('address','LIKE','%'.$value.'%')->where(function($query)
                    {

                        $query->where('status','=',2);
                    })->paginate(6);
                return view('User/Layout/product',['room2'=>$room]);
    }
    public function tcPost($id , $noidung)
    {
        $room = Room::find($id);
        $room->status = 5;
        $mess = new Message;
        $mess->id_user1 = $room->id_user;
        $mess->id_room6 = $id;
        $mess->noi_dung = $noidung;
        $mess->save();
        $room->save();
        foreach ($room->User as $key) 
        {
            $name = $key->FullName;
            $mail = $key->email;
        }
        $value = array(
            'code' =>'8' , 
            'title'=>'Từ chối bài đăng',
            'address'=>$room->address,
            'name'=>$name,
            'noidung'=>$noidung

        );
        Mail::to($mail)->send(new SendMail($value)); 
        return response()->json(array('code'=>'1','mess'=>'Đã từ chối'));
    }
    
}

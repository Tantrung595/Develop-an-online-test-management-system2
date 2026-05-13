<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\oder;
use App\Room;
use App\Message;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;
//use App\Mail\SendMail1;
class OderController extends Controller
{
    //
    public function Oder(Request $request ,$id)
    {	
        $timehientai=date('Y-m-d H:i:s');
                $this->validate($request,
            [
                'date'=>'required',
                'soluong'=>'required'               


            ],
            [   
                //'name.required'=>'Bạn Chưa nhập dữ liệu ',
                //'name.min'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.max'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.unique'=>'Tên đã tồn tại',
                'date.required'=>'Bạn chưa chọn ngày nhận phòng',
                'soluong.required'=>'nhập số lượng phòng   ',


            ]);
        if($request->date < $timehientai)
        {
            return redirect('detail/'.$id)->with('thongbao2','Ngày đặt phải là ngày tương lai');
        }else
        {
            $checkRoom = room::find($id);
            $soluongphong = $checkRoom->soluong;
            if($soluongphong<0)
            {
                return redirect('detail/'.$id)->with('thongbao2','Hết phòng !!');
            }else
            {
                if($soluongphong < $request->soluong)
                {
                    return redirect('detail/'.$id)->with('thongbao2','Không đủ phòng');
                }else
                {
                    $room = oder::Where('id_room',$id)->where(function($query)
                    {

                        $query->where('status','=',1);
                        $query->where('id_user','=',Auth::user()->id);
                    })->count();
                    if($room == 0)
                    {
                        if($request->soluong <1)
                        {
                            return redirect('detail/'.$id)->with('thongbao2','Số lượng phòng phải lớn hơn 1');
                        }else
                        {
                            if(Auth::user()->lv == 2 || Auth::user()->lv == 3)
                            {
                                return redirect('detail/'.$id)->with('thongbao2','Bạn không phải đối tượng được đặt phòng');
                            }else
                            {
                                $room = room::find($id);
                                
                                $newoder = $this->Addoder($request ,$id);
                                $mess = new Message;
                                $mess->id_oder1 = $newoder->id;
                                $mess->id_user = Auth::user()->id;
                                $mess->id_user1 = $room->id_user;
                                $mess->save();                        
//thành tiền
                                //thong tin người cho thuê phòng
                                $nguoidangtin = User::find($room->id_user);
                                $thanhtien = $request->soluong * $room->price;
                                //các giá trị được gửi mail người đi thuê

                                $value = array(
                                    'title'=>'Đặt phòng',
                                    'code'=>'1',
                                    'name' => Auth::user()->FullName ,
                                    'address'=>$room->address,
                                    'sl'=>$request->soluong,
                                    'thanhtien'=>$thanhtien,
                                    'oderid'=>$newoder->id,
                                    'date'=>$request->date
                                    

                                );
                                $value1 = array(
                                    'title'=>'New Booking',
                                    'code'=>'2',
                                    'name'=>$nguoidangtin->FullName,
                                    'address'=>$room->address,
                                    'name1'=>Auth::user()->FullName,
                                    'oderid'=>$newoder->id,
                                    'sl'=>$request->soluong,
                                    'thanhtien'=>$thanhtien,
                                    'date'=>$request->date
                                );

                                //các giá trị gửi mail người cho thuê
                                Mail::to(Auth::user()->email)->send(new SendMail($value));
                                Mail::to($nguoidangtin->email)->send(new SendMail($value1));
                                return redirect('detail/'.$id)->with('thongbao1','Đặt phòng thành công. Bạn cần phải xác minh booking tại email');                                 
                            }
                          
                        }

                    }
                    else
                    {
                        return redirect('detail/'.$id)->with('thongbao2','Bạn đã dặt phòng này');
                    }
                    // if($checkOder->id_room == $id && $checkOder->id_user == Auth::user()->id && $checkOder->status !=1)
                    // {
                    //     return redirect('detail/'.$id)->with('thongbao2','Bạn đã dặt phòng này');
                    // }
                    
                }
            }
            
        
        }
    }  
    public function Addoder($request ,$id)
    {
                                $oder = new oder;
                                $room = room::find($id);
                                $oder->id_room = $id;
                                $oder->id_user = Auth::user()->id;
                                $oder->date = $request->date;
                                $oder->id_nguoidang = $room->id_user;
                                $oder->status = 1;// trạng thái đang tiến hành
                                $oder->slRoom = $request->soluong;
                                $tongtien = $room->price * $request->soluong;
                                $oder->SumPrice = $tongtien;
                                // giảm số lượng phòng
                                $soluonghientai = $room->soluong;
                                $room->soluong = $soluonghientai - $request->soluong;
                                $oder->save();
                                $room->save();
                                return $oder;        
    }
    
    public function huyOder(Request $request,$id)
    {
            $this->validate($request,
            [
                'huy'=>'required',
                               


            ],
            [   
                //'name.required'=>'Bạn Chưa nhập dữ liệu ',
                //'name.min'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.max'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.unique'=>'Tên đã tồn tại',
                'huy.required'=>'Bạn chưa nêu lý do huỷ',


            ]);

        $oder = oder::find($id);
        $oder->noi_dung = $request->huy;
        $oder->status =3;
        $oder->nguoiviet = Auth::user()->id;
        $oder->save();
        $room = Room::find($oder->id_room);
        $room->soluong = $room->soluong+1;
                    $message = new Message;
                    //người đăng và người đặt đều chung oder nên không cần truye vấn qua id oder
                    $message->id_user = $oder->id_user;//nguoi dat phong
                    $message->id_user1 = $oder->id_nguoidang;
                    $message->id_oder3=$id;
                    $message->noi_dung =$request->huy;
                    $message->save();
                    $nguoihuy="Error";
                    // foreach ($oder->User1 as $key) //
                    // {
                    //     $nguoihuy = $key->FullName;
                    // }
                    foreach ($oder->User as $key) //người đặt
                    {
                        $nguoidat = $key->FullName;
                        $mail1 = $key->email;
                    }
                    foreach ($oder->nguoidang as $key) //người đăng
                    {
                        $nguoidang = $key->FullName;
                        $mail2 = $key->email;
                    }
                    $value = array(
                            'title'=>'Huỷ booking',
                            'code'=>'3',
                            'id'=>$oder->id,
                            'name'=>Auth::user()->FullName,//tên người huỷ
                            'name1'=>$nguoidang,//tên người đăng tin
                            'name2'=>$nguoidat,//người đặt phòng
                            'lydo'=>$oder->noi_dung,
                            'date'=>$oder->created_at

                    );
                    $value1 = array(
                            'title'=>'Huỷ booking',
                            'code'=>'4',
                            'id'=>$oder->id,
                            'name'=>Auth::user()->FullName,//tên người huỷ
                            'name1'=>$nguoidang,//tên người đăng tin
                            'name2'=>$nguoidat,//người đặt phòng
                            'lydo'=>$oder->noi_dung,
                            'date'=>$oder->created_at

                    );
                    Mail::to($mail1)->send(new SendMail($value)); 
                    Mail::to($mail2)->send(new SendMail($value1)); 
        return redirect()->back()->with('thongbao','Đã huỷ đơn');;
    }
    public function done($id)
    {

        $oder = oder::find($id);
        $oder->status =2;
                    $message = new Message;
                    $message->id_user1 = Auth::user()->id;//chủ nhà
                    $message->id_user = $oder->id_user;
                    $message->id_oder2=$id;
                    $message->save();
        $oder->save();
        foreach ($oder->nguoidang as $key) {
            $mail2 = $key->email;
            $name2  = $key->FullName;
            # code...
        }
        foreach ($oder->User as $key1) {
            $mail1 = $key1->email;
            $name1  = $key1->FullName;
        }
        $value1 = array(//nguoi dat phong

            'idoder' => $oder->id,
            'code'=> '5',
            'name'=>$name1,
            'title'=>'Booking Thành công' 
        );
        $value2 = array(//người đăng tin
            'idoder' => $oder->id,
            'code'=> '6',
            'name'=>$name2,
            'title'=>'Booking Thành công' 
        );
                    Mail::to($mail1)->send(new SendMail($value1)); 
                    Mail::to($mail2)->send(new SendMail($value2)); 
        return redirect()->back()->with('thongbao1','thành công');
    }
    public function testSendmail()
    {
                                // $value = array(
                                //     'title'=>'Test Send mail',
                                //     'code'=>'1',
                                //     'name' => 'Thanh Quốc' ,
                                //     'address'=>'',
                                //     'sl'=>'$request->soluong',
                                //     'thanhtien'=>'$thanhtien',
                                //     'date'=>'$request->date'

                                // );

                                // //các giá trị gửi mail người cho thuê
                                // Mail::to('hocnuahocmaiduoithinghi@gmail.com')->send(new SendMail($value));  
                                // return view('SendMail.SendMail',['value'=>$value]); 
        $oder = oder::find(6);
        foreach ($oder->User1 as $key) 
        {
            echo $key->FullName;
        }
    }
    public function confirmOder($date,$id)
    {
        $oder = Oder::find($id);
        if($oder->date != $date)
        {
            return view('confirmOder',['code'=>'1','message'=>'booking này không tồn tại trên hệ thống!!!']);
        }else
        {
            if($oder->status == 1)
            {
            $oder->status = 4;
            $oder->save();
            return view('confirmOder',['code'=>'2','message'=>'Xác nhận thành công']);
               
            }else
            {
                return view('confirmOder',['code'=>'3','message'=>'booking này đã xác nhận rồi!!!']);
            }

        }
    }
}
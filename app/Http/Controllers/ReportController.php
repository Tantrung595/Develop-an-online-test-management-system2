<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Report;
use App\Message;
use App\Room;
class ReportController extends Controller
{
    public function report(Request $request ,$id)
    {
        if(empty(Auth::user()))
        {
            return view('User/login/sign_in');
        }else
        {
            if($request->rp1 === Null && $request->rp2 === Null && $request->rp3 === Null)
            {
                

                return redirect('detail/'.$id)->with('thongbao3','Bạn chưa chọn nội dung báo cáo');
            }else
            {
                //chẹck đã rp chưa 
                $check= Report::Where('id_room',$id)->where(function($query)
                    {

                        
                        $query->where('id_user',Auth::user()->id);
                    })->count();
                if($check >0)
                {
                    return redirect('detail/'.$id)->with('thongbao3','Bạn Đã báo cáo bài này');
                }
                //check co phai nguoi dang rp bai cua minh hay ko 
                $getRoom = Room::find($id);

                   
                $rp=new Report;
                $rp->id_room = $id;
                $rp->id_user =Auth::user()->id;
                $rp->read_report =1;
                $rp->status = 1;
                $noidung = $request->rp1.",".$request->rp3.",".$request->rp2;
                $rp->noi_dung = $noidung;
                $rp->save();
                    $message = new Message;
                    $message->id_user = Auth::user()->id;// người rp
                    $message->id_user1 = $getRoom->id_user;// người nhận rp
                    $message->id_room=$getRoom->id;
                    $message->noi_dung = $noidung;
                    $message->is_view = 0;
                    $message->save();
                return redirect('detail/'.$id)->with('thongbao','Đã Báo cáo với quản trị viên');
            }
            
        }


    }
}

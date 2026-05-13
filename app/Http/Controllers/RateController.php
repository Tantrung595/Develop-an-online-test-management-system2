<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\RateModel;
use App\oder;
class RateController extends Controller
{
    public function rate(Request $request, $id)//truyen id rooom
    {

    	$a = Auth::user();
        if(Auth::user()->lv ==1)
        {
            $booking = oder::Where('id_room',$id)->where(function($query) use ($id)
            // kiem tra nguoi nay co dat phong hay chua 
                    {

                        
                        $query->where('id_user',Auth::user()->id);
                        $query->where('status',3);
                        $query->orwhere('status',2);
            })->count();
            $check = RateModel::Where('id_room',$id)->where(function($query) use ($id)
            //kiem tra xem da danh gia chua
                         {
                         $query->where('id_user',Auth::user()->id);
            })->count();
            if($booking >0)//kiem tra co dat phong chua
            {
                if($check >0)// kiem tra xem co danh gia chua
                {
                         $rate1 = RateModel::Where('id_room',$id)->where(function($query) use ($id)//kiem tra xem
                         {
                        $query->where('id_user',Auth::user()->id);
                            })->first();
                         $rate1->id_room = $id;
                         $rate1->id_user = Auth::user()->id;
                         $rate1->rate = $request->rate;
                         $rate1->save();
             return redirect()->back()->with('thongbao1','Cảm ơn bạn đã đánh giá lại');
                }else//chua danh gia
                {
                    $rate = new RateModel;
                    $rate->id_room = $id;
                    $rate->id_user = Auth::user()->id;
                    $rate->rate = $request->rate;
                    $rate->save();
                    return redirect()->back()->with('thongbao1','Cảm ơn bạn đã đánh giá');

                }
            }else//chua dat phong
            {
                return redirect()->back()->with('thongbao3','Bạn chưa có trải nghiệm tại căn phòng này nên chưa đánh giá được !! Hãy tiến hành nhận phòng rồi đánh giá');
            }

        }else
        {
            return redirect('User/sign_in');
        }

    	// if(isset($a))// kiểm tra người dùng đăng nhập chưa
    	// {
    	// 	        $booking = oder::Where('id_room',$id)->where(function($query) use ($id)// kiem tra nguoi nay co dat phong hay chua 
     //                {

                        
     //                    $query->where('id_user',Auth::user()->id);
     //                    $query->where('status',3);
     //                    $query->orwhere('status',2);
     //                })->count();


     //                    $check = RateModel::Where('id_room',$id)->where(function($query) use ($id)//kiem tra xem da danh gia chua
     //                    {
     //                    $query->where('id_user',Auth::user()->id);
     //                    })->count();

    	// 	if(Auth::user()->lv !=1)//có đăng nhập nhưng không phải người dùng
    	// 	{
    	// 	return redirect('User/sign_in');
    	// 	}

     //        if($booking > 0)//nếu nguoi dung dat phong
     //        {
     //        	if($check<0)//da dat phong ma chua danh gia
     //        	{
     //        	$rate = new RateModel;
	    // 		$rate->id_room = $id;
	    // 		$rate->id_user = Auth::user()->id;
	    // 		$rate->rate = $request->rate;
	    // 		$rate->save();
	    // 		return redirect()->back()->with('thongbao1','Cảm ơn bạn đã đánh giá');
     //        	}
     //        	if($check > 0)//da dat phong va danh gia roi . cap nhat danh gia 
     //        	{
     //        		    	$rate1 = RateModel::Where('id_room',$id)->where(function($query) use ($id)//kiem tra xem
     //                		{
     //                    $query->where('id_user',Auth::user()->id);
     //                })->first();
     //        	$rate1->id_room = $id;
	    // 		$rate1->id_user = Auth::user()->id;
	    // 		$rate1->rate = $request->rate;
	    // 		$rate1->save();
	    // 		return redirect()->back()->with('thongbao1','Cảm ơn bạn đã đánh giá lại');
     //        	}

     //        }else
     //        {
     //        	return redirect()->back()->with('thongbao3','Bạn chưa có trải nghiệm tại căn phòng này nên chưa đánh giá được !! Hãy tiến hành nhận phòng rồi đánh giá');
     //        }
    		

    	// }else//nêu chưa return về đăng nhập
    	// {
    	// 	return redirect('User/sign_in');
    	// }
    	
/*    		echo "<script> alert('Bạn phải đăng nhập để đánh giá'); </script>";
    		return redirect('User/sign_in');*/
    	
    }
}

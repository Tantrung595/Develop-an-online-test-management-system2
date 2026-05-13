<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\comment;
use App\kt_comment;
class CommentController extends Controller
{
    //
    public function comment(Request $request ,$id)
    {
        $this->validate($request,
            [
                //'name'=>'required|min:3|max:50|',//unique:loai_hinh,name (check ten da ton tai )
                'comment'=>'required',
            ],
            [
                'comment.required'=>'Bạn Chưa nhập chữ để bình luận ',
               
            ]
        );
    	if(empty(Auth::user()))
    	{
    		return view('User/login/sign_in');
    	}
            if(Auth::user()->lv != 1)
                {
                    return view('User/login/sign_in');
                }
    	$comment = new comment;
    	$comment->id_room = $id;
    	$comment->id_user = Auth::user()->id;
    	$comment->noi_dung = $request->comment;
    	$comment->save();
    	return redirect('detail/'.$id);
    }
    public function tlcomment(Request $request ,$id)
    {
        $this->validate($request,
            [
                //'name'=>'required|min:3|max:50|',//unique:loai_hinh,name (check ten da ton tai )
                'comment_tl'=>'required',
            ],
            [
                'comment_tl.required'=>'Bạn Chưa nhập chữ để bình luận ',
               
            ]
        );
        if(empty(Auth::user()))
        {
            return view('User/login/sign_in');
        }
                if(Auth::user()->lv == 2)
                {
                    return view('User/login/sign_in');
                }else
                {
                  $comment = new kt_comment;
                $comment->id_comment = $id;
                $comment->id_user = Auth::user()->id;
                $comment->noi_dung = $request->comment_tl;
                $comment->save();
                return redirect()->back();                  
                }

    }
    public function DelCmt($id , $table)
    {
        if($table == 'comment')
        {
            try {
            $cmt = comment::find($id);
            $kt_cmt = kt_comment::where('id_comment',$id)->delete();
            
            $cmt->delete();
            return response()->json(array('code'=>'1','mess'=>'Thành công'));                
            } catch (Exception $e) {
                return response()->json(array('code'=>'-1','mess'=>'Thất bại'.$e.''));
            }

        }else
        {
            try {
             $kt_cmt = kt_comment::where('id',$id)->delete();

            return response()->json(array('code'=>'1','mess'=>'Thành công'));               
            } catch (Exception $e) {
                return response()->json(array('code'=>'-1','mess'=>'Thất bại'.$e.''));
            }

        }
    }
}

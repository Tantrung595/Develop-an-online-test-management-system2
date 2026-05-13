<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\User;
class QuanliUserController extends Controller
{
    //
    public function get()
    {
    	$user = User::where('lv','!=',2)->orderBy('id','desc') ->paginate(5);
    	return view('admin/User/get',['user'=>$user]);
    }
        public function viewlock()
    {
    	$user = User::where('status',2)->orderBy('id','desc')->paginate(5);
    	return view('admin/User/get',['user'=>$user]);
    }
    public function view($id)
    {
        $idadmin= Auth::user()->id;
        $truong = 'read_account_user';
        $getUser = new User;
        $value = $getUser->Check($idadmin,$truong);
        if($value == 1)
        {
        return redirect()->back()->with('thongbao1','Bạn không có quyền');
        }else
        {
        $user = User::find($id);
        return view('admin/User/chitiet',['user'=>$user]);
        }

    }
    public function updateuser(Request $request, $id)
    {
        $idadmin= Auth::user()->id;
        $truong = 'update_user';
        $getUser = new User;
        $value = $getUser->Check($idadmin,$truong);
        if($value == 1)
        {
            return redirect()->back()->with('thongbao1','Bạn không có quyền');
        }else
        {
    	$this->validate($request,
            [
                'fullname'=>'required',
                'date'=>'required',
                'phone'=>'required',
                'email'=>'required',
                //'price'=>'integer',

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

            ]
        );
        $user = User::find($id);
        $user->FullName=$request->fullname;
        $user->date=$request->date;
        $user->phone=$request->phone;
        $user->email=$request->email;
            
            $user->save();
            return redirect('admin/User/view/'.$id)->with('thongbao','đã cập nhật');
        }
    }
    public function lock($id)
    {
        $idadmin= Auth::user()->id;
        $truong = 'block_account_user';
        $getUser = new User;
        $value = $getUser->Check($idadmin,$truong);
        if($value == 1)
        {
            return redirect()->back()->with('thongbao1','Bạn không có quyền');
        }else
        {
        $user = User::find($id);
        $user->status=2;
        $user->save();
        return redirect()->back()->with('thongbao1','Đã khoá');
        }

    }
    public function unlock($id)
    {
        $idadmin= Auth::user()->id;
        $truong = 'unBlock_account';
        $getUser = new User;
        $value = $getUser->Check($idadmin,$truong);
        if($value == 1)
        {
            return redirect()->back()->with('thongbao1','Bạn không có quyền');
        }else
        {
    	$user = User::find($id);
    	$user->status=1;
    	$user->save();
    	return redirect()->back()->with('thongbao','Đã mở khoá');
        }
    }
    public function profile()
    {
        return view('profile/Admin/content');
    }
    public function Updateprofile(Request $request,$id)
    {
        $this->validate($request,
            [
                'fullname'=>'required',
                'date'=>'required',
                
                'emailaddress'=>'required',
                //'price'=>'integer',

            ],
            [   
                'fullname.required'=>'họ tên không đc để trống',
                'date.required'=>'ngày sinh không đc để trống',
                //'name.required'=>'Bạn Chưa nhập dữ liệu ',
                //'name.min'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.max'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.unique'=>'Tên đã tồn tại',
                //'phone.required'=>'Bạn Chưa nhập Số điện thoại',
                //'hinh.required'=>'Bạn chưa Nhập Liệu',
                //'phone.integer'=>'Bạn Chưa nhập số',
                //'phone.min'=>'Số điện thoại không hợp lệ',

                //'price.integer'=>'Thí Chủ hãy nhập số',
                //'file_img.image'=>'không phải định dạng ảnh (png , jpg , jpeg)',



            ]
        );
        $id = Auth::user()->id;
        $user = User::find($id);
        $user->FullName=$request->fullname;
        $user->date=$request->date;
        $user->phone=$request->phone;
        $user->email=$request->emailaddress;
        if($request->img == Null)
        {
            
        }else
        {
            $image=$request->file('img');
                $new_name = rand(). "." .$image->getClientOriginalExtension();
                $image->move(public_path("User"),$new_name);
            $user->img=$new_name;
        }

            
            $user->save();
            return redirect('admin/profile')->with('thongbao','đã cập nhật');
    }
    public function changepass()
    {
        return view('profile/Admin/changepass');
    }
    public function doimk(Request $request,$id)
    {
        $this->validate($request,
            [
                'pass1'=>'required|min:6|max:50',
                'pass2'=>'required|min:6|max:50',
                //'price'=>'integer',

            ],
            [   
                //'name.required'=>'Bạn Chưa nhập dữ liệu ',
                //'name.min'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.max'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.unique'=>'Tên đã tồn tại',
                'pass1.required'=>'mât khẩu cũ không thể trống',
                'pass1.min'=>'mật khẩu cũ ít nhất 6 kí tự và tối đa 50 kí tự',
                'pass1.max'=>'mật khẩu cũ ít nhất 6 kí tự và tối đa 50 kí tự',
                'pass2.required'=>'mât khẩu mới không thể trống',
                'pass2.min'=>'mật khẩu mới ít nhất 6 kí tự và tối đa 50 kí tự',
                'pass2.max'=>'mật khẩu mới ít nhất 6 kí tự và tối đa 50 kí tự',
                //'price.integer'=>'Thí Chủ hãy nhập số',
                //'file_img.image'=>'không phải định dạng ảnh (png , jpg , jpeg)',

            ]
        );
        $user=User::find($id);
        $mk = $request->pass1;
        $name=Auth::user()->name;
        echo $name;
        $login =['name'=>$name , 'password'=>$request->pass1,'lv'=>2];
        if(Auth::attempt($login))
        {
            $user->password=bcrypt($request->pass2);
            $user->save();
            return redirect('admin/changepass')->with('thongbao','đã cập nhật');
        }
        else
        {
            return redirect('admin/changepass')->with('thongbao1','Sai mật Khẩu');
        }
    }

}

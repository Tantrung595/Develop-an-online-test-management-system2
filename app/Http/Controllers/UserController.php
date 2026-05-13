<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Message;
use App\User;
use App\Room;
use App\tien_nghi;
use App\loai_hinh;
use App\oder;
use App\likeroom;
class UserController extends Controller
{
    //
    //up date chuc up
    public function updateCV($id , $idcv)
    {
        $user = User::find($id);
        $user->code = $idcv;
        $user->save();
        return response()->json(array('code'=>'1','mess'=>'Cập nhật thành công'));
    }
    public function sign_up ()
    {
    	return view('User/login/sign_up');
    }
    public function Postsign_up(Request $request)
    {
    	$this->validate($request,
            [
                'name'=>'required|min:3|max:50|regex:/(^([a-zA-z]+)(\d+)?$)/u|unique:user,name',//unique:loai_hinh,name (check ten da ton tai )
                'fullname'=>'required|min:3|max:50|',
                'password'=>'required|min:6|max:50',
                'email'=>'required|unique:user,email',
                'phone'=>'required|min:10|max:10',
                'date'=>'required',
                'lv'=>'required'
                //'price'=>'integer',
                //'hinh'=>'required|mimes:jpeg,png,jpg|max248',
            ],
            [
                'name.required'=>'Bạn Chưa nhập dữ liệu ',
                'name.min'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                'name.max'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                'name.unique'=>'Tên đăng nhập đã tồn tại',
                'name.regex'=>'Tên đăng nhập không có khoảng trắng và ký tự đặc biệt',
                'fullname.required'=>'Họ tên không được để trống',
                'fullname.min'=>'Ít nhất 3 kí tự',
                'fullname.max'=>'tối đa 50 kí tự',
                'phone.min'=>'số điện thoại 10 số',
                'phone.max'=>'số điện thoại 10 số',
                'phone.required'=>'Bạn Chưa nhập Số điện thoại',
                'email.required'=>'Bạn chưa nhập Mail',
                'email.unique'=>'Email này đã tồn tại',
                'password.required'=>'mật khẩu không được để trống',
                'password.min'=>'mật khẩu ít nhất 6 chữ số và tối đa 50',
                //'password.regex'=>'mật khẩu không chứa các ký tự đặc biệt',
                'date.required'=>'ngày tháng năm không được để trống',
                'lv.required'=>'Bạn là ???'
                //'hinh.required'=>'Bạn chưa Nhập Liệu',
                //'phone.integer'=>'Bạn Chưa nhập số',
                //'phone.min'=>'Số điện thoại không hợp lệ',
                //'price.integer'=>'Thí Chủ hãy nhập số',
                //'file_img.image'=>'không phải định dạng ảnh (png , jpg , jpeg)',
            ]
        );
        if($request->lv == 2)
        {
            return  view('User/login/sign_in')->with('thongbao1','lỗi');
        }
        $user = new User;
        $user->name=$request->name;
        $user->FullName=$request->fullname;
        $user->lv = $request->lv;
        $user->date = $request->date;
        $user->phone= $request->phone;
        $user->email= $request->email;
        $user->password=bcrypt($request->password);
        $user->status= 1;
        //echo $request->lv;
    	$user->save();
    	return redirect()->back()->with('thongbao','Đăng kí  thành công');

    }
    public function sign_in()
    {
    	return  view('User/login/sign_in');
    }
    public function Postsign_in(Request $request)
    {
    	$this->validate($request,
            [
                'name'=>'required|min:3|max:50|regex:/(^([a-zA-z]+)(\d+)?$)/u',//unique:loai_hinh,name (check ten da ton tai )
                
                'password'=>'required|min:6|max:50',
                
                //'price'=>'integer',
                //'hinh'=>'required|mimes:jpeg,png,jpg|max248',
            ],
            [
                'name.required'=>'Bạn Chưa nhập dữ liệu ',
                'name.min'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                'name.max'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                
                'name.regex'=>'Tên đăng nhập không có khoảng trắng và ký tự đặc biệt',
                
                'password.required'=>'mật khẩu không được để trống',
                'password.min'=>'mật khẩu ít nhất 6 chữ số và tối đa 50',
                //'password.regex'=>'mật khẩu không chứa các ký tự đặc biệt',
                
                //'hinh.required'=>'Bạn chưa Nhập Liệu',
                //'phone.integer'=>'Bạn Chưa nhập số',
                //'phone.min'=>'Số điện thoại không hợp lệ',
                //'price.integer'=>'Thí Chủ hãy nhập số',
                //'file_img.image'=>'không phải định dạng ảnh (png , jpg , jpeg)','lv'=>1
            ]
        );
        $login =['name'=>$request->name , 'password'=>$request->password];
        if(Auth::attempt($login))
        {

            if(Auth::attempt(['name'=>$request->name , 'password'=>$request->password,'lv'=>2]))
            {
                return redirect()->back()->with('thongbao','Sai toài khoản hoặc mật khẩu');
                
            }
            if(Auth::attempt(['name'=>$request->name , 'password'=>$request->password,'status'=>2]))
            {
                Auth::logout();
                return redirect()->back()->with('thongbao','Tài khoản của bạn đã bị khoá');
                
            }
            return redirect('Home/Index');
            
        }else
        {
            
            return redirect()->back()->with('thongbao','Sai mật khẩu hoặc tài khoản');
        }
    	
    }
    public function Logout()
    {
        Auth::logout();
            return  redirect()->back();
    }
    // thong tin cho user
    public function getID()
    {
        if(empty(Auth::user()))
        {
            return redirect('User/sign_in');
        }else
        {
            $id = Auth::user()->id;
           $user = User::find($id);
            return view('User/info/layout/info',['user'=>$user]);
        }
        
    }
    public function ShowPost()
    {
        return view('User/info/layout/post');
    }
    public function updateUser(Request $request)
    {
        $this->validate($request,
            [
                'fullname'=>'required',
                'date'=>'required',
            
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
                'sl.required'=>'Chưa Nhập số lượng phòng',
                'arena.required'=>'chưa nhập diện tích phòng',

            ]
        );
        $id = Auth::user()->id;
        $user = User::find($id);
        $user->FullName=$request->fullname;
        $user->date=$request->date;
        $user->phone=$request->phone;
        if($request->img == Null)
        {
            
        }else
        {
            $image=$request->file('img');
                $new_name = rand(). "." .$image->getClientOriginalExtension();
                $image->move(public_path("User"),$new_name);
            $user->img=$new_name;
        }
        if($request->img1 ==Null)
        {
           
        }else
        {
            $image1=$request->file('img1');
                $new_name1 = rand(). "." .$image1->getClientOriginalExtension();
                $image1->move(public_path("User1"),$new_name1);
            $user->img1=$new_name1;
        }

            
            $user->save();
            return redirect('info/User/Get')->with('thongbao','đã cập nhật');
    }
    public function pass(Request $request)
    {
        $id = Auth::user()->id;
        $user=User::find($id);
        $mk = $request->pass1;
        $name=Auth::user()->name;
        $login =['name'=>$name , 'password'=>$request->pass1];
        if(Auth::attempt($login))
        {
            $user->password=bcrypt($request->pass2);
            $user->save();
            return redirect('info/User/Get')->with('thongbao','đã cập nhật');
        }
        else
        {
            return redirect('info/User/Get')->with('thongbao1','Sai mật Khẩu');
        }
    }
    public function baidang()
    {
        $id=Auth::user()->id;
        $room = Room::Where('id_user',$id)->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->orderBy('id', 'desc')->paginate(7);
                return view('User/info/layout/post',['room'=>$room]);
    }
    public function baidang1()
    {
        $id=Auth::user()->id;
        $room = Room::Where('id_user',$id)->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->orderBy('id', 'desc')->paginate(7);
                return view('User/info/layout/post',['room'=>$room]);
    }
    public function baidang2()
    {
        $id=Auth::user()->id;
        $room = Room::Where('id_user',$id)->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->orderBy('id', 'desc')->paginate(7);
                return view('User/info/layout/post',['room'=>$room]);
    }
    public function baidang3()
    {
        $id=Auth::user()->id;
        $room = Room::Where('id_user',$id)->where(function($query)
                    {

                        
                        $query->where('status',5);
                    })->orderBy('id', 'desc')->paginate(7);
                return view('User/info/layout/post',['room'=>$room]);
    }
    public function EditPost($id)
    {
        $room=Room::find($id);
        $tien_nghi=tien_nghi::all();
        $loai_hinh=loai_hinh::all();
        return view('User/info/layout/editpost',['room'=>$room],['tien_nghi'=>$tien_nghi],['loai_hinh',$loai_hinh]);
    }
    public function EditPostPost(Request $request ,$id)
    {   
        $this->validate($request,
            [
                //'name'=>'required|min:3|max:50|',//unique:loai_hinh,name (check ten da ton tai )
                'title'=>'required',
                'checkbox'=>'required',
                //'phone'=>'required|min:10',
                'price'=>'required',
                'sl'=>'required',
                'area'=>'max:11',
                'title'=>'required|max:255',
                //'price'=>'integer',
                //'hinh'=>'required|mimes:jpeg,png,jpg|max248',
            ],
            [
                'price.required'=>'Giá phòng không đc trống',
                //'name.required'=>'Bạn Chưa nhập dữ liệu ',
                //'name.min'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.max'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.unique'=>'Tên đã tồn tại',
                'title.required'=>'Bạn chưa nhập Tiêu đề',
                'title.max'=>'Tiêu đề tối đa 255 kí tự',
                //'phone.required'=>'Bạn Chưa nhập Số điện thoại',
                //'hinh.required'=>'Bạn chưa Nhập Liệu',
                //'phone.integer'=>'Bạn Chưa nhập số',
                //'phone.min'=>'Số điện thoại không hợp lệ',
                //'price.integer'=>'Thí Chủ hãy nhập số',
                //'file_img.image'=>'không phải định dạng ảnh (png , jpg , jpeg)',
                'sl.required'=>'Chưa Nhập số lượng phòng',
                'arena.max'=>'diện tích quá to',
                'checkbox.required'=>'chưa chọn tiện nghi',

            ]
        );
        if(Auth::user()->lv == 1 || Auth::user()->lv ==2)
        {
            return redirect('info/User/Edit/'.$id)->with('thongbao1','Bạn không phải đối tượng người cho thuê');            
        }else
        {

            $room = Room::find($id);
            if(Auth::user()->id != $room->id_user)
            {
                return redirect('info/User/Edit/'.$id)->with('thongbao1','Bài này không phải của bạn'); 
            }
            $room->title =$request->title;//
            $room->area = $request->area;//
            $room->soluong= $request->sl;//
            $room->status = 1;//
            $room->loai_hinh=$request->loai_hinh;//

            $room->info = $request->info;
            $tien=$request->price;
            $a=str_replace(".","", $tien);
            $room->price =$a;
            if($_POST['checkbox']==Null)
            {

            }else{
            $tien_nghi = $_POST['checkbox'];

            $vl =implode(" ",$tien_nghi);
            }
            $room->tien_nghi=$vl;
            if($request->hinh ==Null)
            {
                
            }else
            {
                $image=$request->file('hinh');
                $new_name = rand(). "." .$image->getClientOriginalExtension();
                $image->move(public_path("room"),$new_name);
                $room->img=$new_name;
                
            }
                
            
            
            $room->save();
            // $mess = new Message;
            // $mess->id_room =1 ;
            // $mess->id_user1 = Auth::user()->id;
            // $mess->save();
            return redirect('info/User/Edit/'.$id)->with('thongbao','Sửa Thành Công . Chờ quản trị duyệt');            
        }
            
            
    }
    public function thongke()
    {
        $id=Auth::user()->id;
        $oder=oder::where('id_user',$id)->count();//đêm dơn hàng mình đặt phòng
        $oder1 = oder::Where('id_user',$id)->where(function($query)//kiem tra nguoi dung nay co bao nhieu oder thanh cong
                    {

                        
                        $query->where('status',2);
                    })->count();

        $oder2 = oder::Where('id_user',$id)->where(function($query)// kiem tra nguoi dung co bao nhieu oder bi huy
                    {


                        
                        $query->where('status',3);
                    })->count();
        $oder6 = oder::Where('id_user',$id)->where(function($query)// đang chờ
                    {


                        
                        $query->where('status',Null);
                    })->count();
//người khắc dặt phòng mình
        $oder7 = oder::Where('id_nguoidang',$id)->where(function($query)// dang chờ
                    {

                        
                        $query->where('status',Null);
                    })->count();

        $oder3 = oder::Where('id_nguoidang',$id)->where(function($query)// thanh cong
                    {

                        
                        $query->where('status',2);
                    })->count();
        $oder4 = oder::Where('id_nguoidang',$id)->where(function($query)// huy
                    {

                        
                        $query->where('status',3);
                    })->count();
        $oder5=oder::where('id_nguoidang',$id)->count();
        $like=likeroom::where('id_user',$id)->count();
        $room=Room::where('id_user',$id)->count();

            //đếm phòng chưa được duyệt
                $room1 = Room::Where('id_user',$id)->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->count();
                //đem phòng đã duyệt
                $room2 = Room::Where('id_user',$id)->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->count();
                //đếm phòng đã khoá
                $room3 = Room::Where('id_user',$id)->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->count();
                $mang = array('room' =>$room ,'room1'=>$room1,'room2'=>$room2,'room3'=>$room3,
                                'oder'=>$oder,'oder1'=>$oder1,'oder2'=>$oder2,'oder3'=>$oder3,'oder4'=>$oder4,'oder5'=>$oder5,'oder6'=>$oder6,'oder7'=>$oder7,
                                'like'=>$like
                 );
                    return view('User/info/layout/thongke',['thongke'=>$mang]);
    } 
    public function Likepost()
    {
        $id= Auth::user()->id;
        $likeroom = Likeroom::where('id_user',$id)->paginate(5);
        return view('User/info/layout/likepost',['like'=>$likeroom]);
    }
    public function datphong()
    {
        $id= Auth::user()->id;
        $datphong = oder::where('id_user',$id)->orderBy('id','desc')->paginate(5);
        return view('User/info/layout/datphong',['datphong'=>$datphong]);
    }
    public function chitietdatphong($id)
    {

        $datphong = oder::find($id);
        if($datphong->id_user == Auth::user()->id || $datphong->id_nguoidang == Auth::user()->id)
        {
            return view('User/info/layout/chitietdatphong',['datphong'=>$datphong]);
        }else
        {
            return redirect()->back()->with('thongbao1','không tồn tại booking này!!');
        }
        
    }
    public function quanlioder()
    {
        $id= Auth::user()->id;
        $datphong = oder::where('id_nguoidang',$id)->orderBy('id','desc')->paginate(5);
        return view('User/info/layout/quanlioder',['datphong'=>$datphong]);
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
        
        return redirect()->back()->with('thongbao1','thành công');
    }
    //login admin
    public function Adminlogin()
    {
        return view('admin/login/loginAdmin');
    }
    public function PostAdminlogin(Request $request)
    {
        $this->validate($request,
            [
                'name'=>'required|min:3|max:50|regex:/(^([a-zA-z]+)(\d+)?$)/u',//unique:loai_hinh,name (check ten da ton tai )
                
                'password'=>'required|min:6|max:50',
                
                //'price'=>'integer',
                //'hinh'=>'required|mimes:jpeg,png,jpg|max248',
            ],
            [
                'name.required'=>'Bạn Chưa nhập dữ liệu ',
                'name.min'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                'name.max'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                
                'name.regex'=>'Tên đăng nhập không có khoảng trắng và ký tự đặc biệt',
                
                'password.required'=>'mật khẩu không được để trống',
                'password.min'=>'mật khẩu ít nhất 6 chữ số và tối đa 50',
                //'password.regex'=>'mật khẩu không chứa các ký tự đặc biệt',
                
                //'hinh.required'=>'Bạn chưa Nhập Liệu',
                //'phone.integer'=>'Bạn Chưa nhập số',
                //'phone.min'=>'Số điện thoại không hợp lệ',
                //'price.integer'=>'Thí Chủ hãy nhập số',
                //'file_img.image'=>'không phải định dạng ảnh (png , jpg , jpeg)',
            ]
        );
        $login =['name'=>$request->name , 'password'=>$request->password,'lv'=>2];
        if(Auth::attempt($login))
        {
            
            if(Auth::attempt(['name'=>$request->name , 'password'=>$request->password,'status'=>2]))
            {
                return response()->json(array('code'=>'-1','mess'=>'Tài khoản đã bị khoá'));
                
            }
            return response()->json(array('code'=>'1','mess'=>'Thành công'));
            
        }else
        {
            
            return response()->json(array('code'=>'-2','mess'=>'Sai tài khoản hoặc mật khẩu'));
        }
        return response()->json(array('code'=>'-2','mess'=>'Sai tài khoản hoặc mật khẩu'));
    }
    public function ViewQuyen()
    {
        return view('profile/Admin/quyen');
    }


}

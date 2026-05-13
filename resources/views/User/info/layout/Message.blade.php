@extends('User/info/index')
@section('data')
<style type="text/css">
    a{
        cursor: pointer;
    }
</style>
<h2>Thông báo</h2>
<table class="table">

    <thead>
      <tr>

      </tr>
    </thead>
    <tbody id="bodyMess">
      

      
    </tbody>
</table>
<script type="text/javascript">
    $(document).ready(function(){
        GetMess();
    });
</script>
<script type="text/javascript">
    function GetMess()
    {
        var body = $('#bodyMess');
        body.empty();
        $.get("info/User/Message",function(request){
            request.data.forEach(function(value){
                var dateCover = coverdateTime(value.created_at);
                var test = noidung(value);
                
                    
                
                body.append("<tr><td>"+dateCover+"</td><td>"+noidung(value)+"</td></tr>");
            });
        });
    }
    function coverdateTime(dateCover)
    {
        const dateTime = dateCover;
        const parts = dateTime.split(/[- :]/);
        const wanted = `${parts[2]}/${parts[1]}/${parts[0]} ${parts[3]}:${parts[4]}`;
        return wanted;
    }
    function checkView(data,lv)
    {
        if(lv == 1)
        {
            if(data.is_view == 0)
            {
                kq = "Xem";
                return kq;
            }else
            {
                kq = "Đã Xem";
                return kq;
            }
        }
        if(lv == 2)
        {
            if(data.is_view1 == 0)
            {
                kq = "Xem";
                return kq;
            }else
            {
                kq = "Đã Xem";
                return kq;
            }
        }
    }

    function noidung(data)
    {
        var chucvu = 0;
        if({{Auth::user()->id}} == data.id_user)
        {
            chucvu =1;
        }else
        {
            chucvu=2;
        }
        if(data.id_room6 != null)
        {
            if(chucvu == 2)
            {
            var td = "<td>Bài đăng mã số #"+data.id_room6+" đã từ chối . Nội dung:"+data.noi_dung+"</td>" + '<td><a onclick="View(this)" data-view="is_view" data-id="'+data.id+'" data-href="info/User/Edit/'+data.id_room+'">'+checkView(data,1)+'</a></td>' +'<td><button onclick="del(this)" class="btn btn-danger" data-view="del" data-id="'+data.id+'">Xóa</button></td>';
           
            return td;
            }
        }
        if(data.id_room != null)//báo cáo căn phòng
        {
            if(chucvu == 1)
            {
            var td = "<td>Bạn vừa báo cáo căn phòng số #"+data.id_room+". Nội dung:"+data.noi_dung+"</td>" + '<td><a onclick="View(this)" data-view="is_view" data-id="'+data.id+'" data-href="detail/'+data.id_room+'">'+checkView(data,1)+'</a></td>' +'<td><button onclick="del(this)" class="btn btn-danger" data-view="del" data-id="'+data.id+'">Xóa</button></td>';
           
            return td;
            }else
            {
            var td = "<td>Căn phòng số #"+data.id_room+" vừa được báo cáo với "+"Nội dung:"+data.noi_dung+"</td>"+ '<td><a onclick="View(this)" data-view="is_view1" data-id="'+data.id+'" data-href="detail/'+data.id_room+'">'+checkView(data,2)+'</a></td>'+'<td><button onclick="del(this)" class="btn btn-danger" data-view="del1" data-id="'+data.id+'">Xóa</button></td>';
            
            return td;               
            }

        }
        if(data.id_room1 !=null)//đăng tin
        {
            if(chucvu ==2)
            {
            var td = "<td>Bạn vừa đăng tin cho căn phòng số #"+data.id_room1+"</td>" + '<td><a onclick="View(this)" data-view="is_view1" data-id="'+data.id+'" data-href="info/User/Edit/'+data.id_room1+'">'+checkView(data,2)+'</a></td>'+'<td><button onclick="del(this)" class="btn btn-danger" data-view="del1" data-id="'+data.id+'">Xóa</button></td>';
            return td;               
            }

        }
        if(data.id_room2 !=null)//đã duyệt
        {
            if(chucvu ==2)
            {
            var td = "<td>Căn phòng số #"+data.id_room2+" của bạn đã được duyệt</td>"+ '<td><a onclick="View(this)" data-view="is_view1" data-id="'+data.id+'" data-href="detail/'+data.id_room2+'">'+checkView(data,2)+'</a></td>'+'<td><button onclick="del(this)" class="btn btn-danger" data-view="del1" data-id="'+data.id+'">Xóa</button></td>';
            return td;               
            }
        }
        if(data.id_room3 !=null)//đã khoá
        {
            if(chucvu ==2)
            {
            var td = "<td>Căn phòng số #"+data.id_room3+" đã bị khóa </td>" +'<td><a onclick="View(this)" data-view="is_view1" data-id="'+data.id+'">'+checkView(data,2)+'</a></td>'+'<td><button onclick="del(this)" class="btn btn-danger" data-view="del1" data-id="'+data.id+'">Xóa</button></td>';
            return td;               
            }            
        }
        if(data.id_room4 !=null)//đã xoá
        {
            if(chucvu ==2)
            {
            var td = "<td>Bạn đã xóa bài đăng số #"+data.id_room4+"</td>"+ '<td><a onclick="View(this)" data-view="is_view1" data-id="'+data.id+'">'+checkView(data,2)+'</a></td>' +'<td><button onclick="del(this)" class="btn btn-danger" data-view="del1" data-id="'+data.id+'">Xóa</button></td>';
            return td;               
            }             
        }
        if(data.id_room5 !=null)//mở khoá
        {
            if(chucvu ==2)
            {
            var td = "<td>Bài đăng số #"+data.id_room5+" đã được mở khóa</td>"+ '<td><a onclick="View(this)" data-view="is_view1" data-id="'+data.id+'"  data-href="detail/'+data.id_room5+'">'+checkView(data,2)+'</a></td>' +'<td><button onclick="del(this)" class="btn btn-danger" data-view="del1" data-id="'+data.id+'">Xóa</button></td>';
            return td;               
            }             
        }
        if(data.id_oder1 !=null)//taoj oder
        {
            if(chucvu ==1)
            {
            var td = "<td>Bạn vừa đặt phòng. Mã booking #"+data.id_oder1+"</td>"+ '<td><a onclick="View(this)" data-view="is_view" data-id="'+data.id+'" data-href="info/User/chitietdatphong/'+data.id_oder1+'">'+checkView(data,1)+'</a></td>'+'<td><button onclick="del(this)" class="btn btn-danger" data-view="del" data-id="'+data.id+'">Xóa</button></td>';
            return td;               
            }
            if(chucvu == 2)
            {
            var td = "<td>Bạn có booking mới. Mã booking #"+data.id_oder1+"</td>" +'<td><a onclick="View(this)" data-view="is_view1" data-id="'+data.id+'" data-href="info/User/chitietdatphong/'+data.id_oder1+'">'+checkView(data,2)+'</a></td>'+'<td><button onclick="del(this)" class="btn btn-danger" data-view="del1" data-id="'+data.id+'">Xóa</button></td>';
            return td;
            }              
        }
        if(data.id_oder2 !=null)//oder thành công
        {
            if(chucvu ==1)
            {
            var td = "<td>Mã booking #"+data.id_oder2+" đã thành công bạn có thể đánh giá sao</td>" + '<td><a onclick="View(this)" data-view="is_view" data-id="'+data.id+'" data-href="info/User/chitietdatphong/'+data.id_oder2+'">'+checkView(data,1)+'</a></td>'+'<td><button onclick="del(this)" class="btn btn-danger" data-view="del" data-id="'+data.id+'">Xóa</button></td>';
            return td;               
            }
            if(chucvu == 2)
            {
            var td = "<td> Mã booking #"+data.id_oder2+" đã thành công</td>" + '<td><a onclick="View(this)" data-view="is_view1" data-id="'+data.id+'" data-href="info/User/chitietdatphong/'+data.id_oder2+'">'+checkView(data,2)+'</a></td>'+'<td><button onclick="del(this)" class="btn btn-danger" data-view="del1" data-id="'+data.id+'">Xóa</button></td>';
            return td;
            }              
        }
        if(data.id_oder3 !=null)//huy oder
        {
            if(chucvu ==1)
            {
            var td = "<td>Mã booking #"+data.id_oder3+" đã bị hủy. Lý do: "+data.noi_dung+"</td>" + '<td><a onclick="View(this)" data-view="is_view" data-id="'+data.id+'" data-href="info/User/chitietdatphong/'+data.id_oder3+'">'+checkView(data,1)+'</a></td>'+'<td><button onclick="del(this)" class="btn btn-danger" data-view="del" data-id="'+data.id+'">Xóa</button></td>';
            return td;               
            }
            if(chucvu == 2)
            {
            var td = "<td>Mã booking #"+data.id_oder3+" đã bị hủy. Lý do: "+data.noi_dung+"</td>" + '<td><a onclick="View(this)" data-view="is_view1" data-id="'+data.id+'" data-href="info/User/chitietdatphong/'+data.id_oder3+'">'+checkView(data,2)+'</a></td>'+'<td><button onclick="del(this)" class="btn btn-danger" data-view="del1" data-id="'+data.id+'">Xóa</button></td>';
            return td;
            }              
        }
    }
</script>
<script type="text/javascript">
    function View(value)
    {
        var id =$(value).data('id');
        var view = $(value).data('view');
        var href =$(value).data('href');
        console.log(id);
        console.log(view);
        console.log(href);
        $.get('info/User/ViewMess/'+id+'/'+view+'',function(request){
            console.log(request);
            if(request.code == 1)
            {
                if(href == null)
                {
                    location.reload();
                }else
                {
                    window.location.href = href;
                }
                GetMess();
            }
            else
            {
                alert('Lỗi xin thử lại');
            }
        }); 

    }
    function del(value){
        var id =$(value).data('id');
        var del = $(value).data('view');
        console.log(id);
        console.log(del);
        $.get('info/User/DelMess/'+id+'/'+del+'',function(request){
            if(request.code == 1)
            {
                GetMess();
            }else
            {
                alert('Lỗi');
            }
            
        });

    }
</script>
@endsection
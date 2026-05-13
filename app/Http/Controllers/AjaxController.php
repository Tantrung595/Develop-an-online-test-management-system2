<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\quanhuyen;
use App\tinhthanhpho;
use App\likeroom;
use App\Room;
use App\Oder;
use App\Report;
use App\Message;
class AjaxController extends Controller
{
    public function GetMessage($id)
    {
        $Message = Message::where('id_user',$id)->orWhere('id_user1',$id)->orderBy('created_at', 'desc')->paginate(5);
        echo $Message;
    }
    public function getHuyen($Idcity)
    {
        
    	$qh = quanhuyen::where('matp',$Idcity)->get();
        echo '<option value="Tất cả">Tất cả</option>';
    	foreach ($qh as $quanhuyen) 
    	{
    		echo "<option value='".$quanhuyen->name."'>".$quanhuyen->name."</option>";
    	}

    }
    public function GetTp($Idcity)
    {
    	
    	$tp = tinhthanhpho::where('id',$Idcity)->get();
    	foreach ($tp as $thanhpho) 
    	{
    		echo "<option value='".$thanhpho->name."'>".$thanhpho->name."</option>";
    	}
    	
    }
    public function capnhatbooking()
    {
//Function definition

                function timeAgo($time_ago)
                {
                    $time_ago = strtotime($time_ago);
                    $cur_time   = time();
                    $time_elapsed   = $cur_time - $time_ago;
                    $seconds    = $time_elapsed ;
                    $minutes    = round($time_elapsed / 60 );
                    $hours      = round($time_elapsed / 3600);
                    $days       = round($time_elapsed / 86400 );
                    $weeks      = round($time_elapsed / 604800);
                    $months     = round($time_elapsed / 2600640 );
                    $years      = round($time_elapsed / 31207680 );
                    // Seconds
                    if($seconds <= 60){
                        return "Vừa xong";
                    }
                    //Minutes
                    else if($minutes <=60){
                        if($minutes==1){
                            return "1 phút trước";
                        }
                        else{
                            return "$minutes phút trước";
                        }
                    }
                    //Hours
                    else if($hours <=24){
                        if($hours==1){
                            return "1 giờ trước";
                        }else{
                            return "$hours giờ trước";
                        }
                    }
                    //Days
                    else if($days <= 7){
                        if($days==1){
                            return "hôm qua";
                        }else{
                            return "$days ngày trước";
                        }
                    }
                    //Weeks
                    else if($weeks <= 4.3){
                        if($weeks==1){
                            return "1 tuần trước";
                        }else{
                            return "$weeks tuần trước";
                        }
                    }
                    //Months
                    else if($months <=12){
                        if($months==1){
                            return "1 tháng trước";
                        }else{
                            return "$months tháng trước";
                        }
                    }
                    //Years
                    else{
                        if($years==1){
                            return "1 năm trước";
                        }else{
                            return "$years năm trước";
                        }
                    }
                }
        $room2 = Oder::orderBy('created_at', 'desc')->get()->take(3);
        foreach ($room2 as $key) 
        {
           echo"<div class=\"sl-item sl-warning\">";
           echo "<div class=\"sl-content\">";
           echo "<small class=\"text-muted\">".timeAgo($key->created_at)."</small>";
           echo "<p><a href=\"admin/booking/view/".$key->id."\">Booking số #".$key->id."</a></p>";
           echo "</div>";
           echo "</div>";
        }        
    }
    public function capnhatbaidang()
    {//The argument $time_ago is in timestamp (Y-m-d H:i:s)format.

//Function definition

                function timeAgo($time_ago)
                {
                    $time_ago = strtotime($time_ago);
                    $cur_time   = time();
                    $time_elapsed   = $cur_time - $time_ago;
                    $seconds    = $time_elapsed ;
                    $minutes    = round($time_elapsed / 60 );
                    $hours      = round($time_elapsed / 3600);
                    $days       = round($time_elapsed / 86400 );
                    $weeks      = round($time_elapsed / 604800);
                    $months     = round($time_elapsed / 2600640 );
                    $years      = round($time_elapsed / 31207680 );
                    // Seconds
                    if($seconds <= 60){
                        return "Vừa xong";
                    }
                    //Minutes
                    else if($minutes <=60){
                        if($minutes==1){
                            return "1 phút trước";
                        }
                        else{
                            return "$minutes phút trước";
                        }
                    }
                    //Hours
                    else if($hours <=24){
                        if($hours==1){
                            return "1 giờ trước";
                        }else{
                            return "$hours giờ trước";
                        }
                    }
                    //Days
                    else if($days <= 7){
                        if($days==1){
                            return "hôm qua";
                        }else{
                            return "$days ngày trước";
                        }
                    }
                    //Weeks
                    else if($weeks <= 4.3){
                        if($weeks==1){
                            return "1 tuần trước";
                        }else{
                            return "$weeks tuần trước";
                        }
                    }
                    //Months
                    else if($months <=12){
                        if($months==1){
                            return "1 tháng trước";
                        }else{
                            return "$months tháng trước";
                        }
                    }
                    //Years
                    else{
                        if($years==1){
                            return "1 năm trước";
                        }else{
                            return "$years năm trước";
                        }
                    }
                }
        $room2 = Room::orderBy('created_at', 'desc')->get()->take(5);
        foreach ($room2 as $key) 
        {
           echo"<div class=\"sl-item sl-warning\">";
           echo "<div class=\"sl-content\">";
           echo "<small class=\"text-muted\">".timeAgo($key->created_at)."</small>";
           echo "<p><a href=\"admin/Room/edit/".$key->id."\">".$key->title."</a></p>";
           echo "</div>";
           echo "</div>";
        }
    }
        public function capnhatRP()
    {//The argument $time_ago is in timestamp (Y-m-d H:i:s)format.

//Function definition

                function timeAgo($time_ago)
                {
                    $time_ago = strtotime($time_ago);
                    $cur_time   = time();
                    $time_elapsed   = $cur_time - $time_ago;
                    $seconds    = $time_elapsed ;
                    $minutes    = round($time_elapsed / 60 );
                    $hours      = round($time_elapsed / 3600);
                    $days       = round($time_elapsed / 86400 );
                    $weeks      = round($time_elapsed / 604800);
                    $months     = round($time_elapsed / 2600640 );
                    $years      = round($time_elapsed / 31207680 );
                    // Seconds
                    if($seconds <= 60){
                        return "Vừa xong";
                    }
                    //Minutes
                    else if($minutes <=60){
                        if($minutes==1){
                            return "1 phút trước";
                        }
                        else{
                            return "$minutes phút trước";
                        }
                    }
                    //Hours
                    else if($hours <=24){
                        if($hours==1){
                            return "1 giờ trước";
                        }else{
                            return "$hours giờ trước";
                        }
                    }
                    //Days
                    else if($days <= 7){
                        if($days==1){
                            return "hôm qua";
                        }else{
                            return "$days ngày trước";
                        }
                    }
                    //Weeks
                    else if($weeks <= 4.3){
                        if($weeks==1){
                            return "1 tuần trước";
                        }else{
                            return "$weeks tuần trước";
                        }
                    }
                    //Months
                    else if($months <=12){
                        if($months==1){
                            return "1 tháng trước";
                        }else{
                            return "$months tháng trước";
                        }
                    }
                    //Years
                    else{
                        if($years==1){
                            return "1 năm trước";
                        }else{
                            return "$years năm trước";
                        }
                    }
                }
        $Report = Report::orderBy('created_at', 'desc')->get()->take(4);
        foreach ($Report as $key) 
        {
            foreach ($key->User as $value) 
                
            
           echo"<div class=\"sl-item sl-success\">";
           echo "<div class=\"sl-content\">";
           echo "<small class=\"text-muted\">".timeAgo($key->created_at)."</small>";
           echo "<p>".$value->FullName." đã báo cáo bài viết Số <a href=\"admin/Report/viewRP/".$key->id."\"> #".$key->id."</a> </p>";
           echo "</div>";
           echo "</div>";
        }
    }
/*                                                    <div class="sl-item sl-danger">
                                                    <div class="sl-content">
                                                        <small class="text-muted">25 mins ago</small>
                                                        <p>Jane has sent a request for access</p>
                                                    </div>
                                                </div>*/
    public function getHot()
    {
        $hot1 = Room::Where('hot',2)->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->orderBy('view', 'desc')->get()->take(5);

        foreach ($hot1 as $key) 
        {
            echo "<tr id=\"idhotroom\">";
                echo "<td>";
                    echo $key->id;
                echo "</td>";
                echo "<td>";
                    echo "<a href=\"detail/".$key->id."\">";
                    echo $key->title;
                    echo "</a>";
                echo "</td>";
                foreach($key->User as $user)
                {
                    echo "<td>".$user->FullName."</td>";
                }
                echo "<td id=\"HOT'".$key->id."'\">
                                                            <button id=\"off'".$key->id."'\" type=\"button\" onclick=\"off('$key->id')\" class=\"btn btn-danger\">Tắt</button>
                                                            </td>";
            echo "</tr>";
        }
    }
    
}
?>

                                               
                                                
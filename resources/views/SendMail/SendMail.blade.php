<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8"> <!-- utf-8 works for most cases -->
    <meta name="viewport" content="width=device-width"> <!-- Forcing initial-scale shouldn't be necessary -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge"> <!-- Use the latest (edge) version of IE rendering engine -->
    <meta name="x-apple-disable-message-reformatting">  <!-- Disable auto-scale in iOS 10 Mail entirely -->
    <title></title> <!-- The title tag shows in email notifications, like Android 4.4. -->

    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- CSS Reset : BEGIN -->



</head>

<body width="100%" style="margin: 0; padding: 0 !important; mso-line-height-rule: exactly; background-color: #222222;font-family: 'Nunito Sans', sans-serif;
    font-weight: 400;
    font-size: 15px;
    line-height: 1.8;
    color: rgba(0,0,0,.4);">
  <center style="width: 100%; background-color: #f1f1f1;">
    <div style="display: none; font-size: 1px;max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden; mso-hide: all; font-family: sans-serif;">
      &zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;
    </div>
    <div style="max-width: 600px; margin: 0 auto;" class="email-container">
      <!-- BEGIN BODY -->
      @if($value['code'] == 1)
      <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: auto;">
        <tr>
          <td valign="top" class="bg_white" style="padding: 1em 2.5em;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
              <tr>
                <td width="40%" class="logo" style="text-align: left;">
                  <h1><a style="color: #000" href="#">HomeLand</a></h1>
                </td>
              </tr>
            </table>
          </td>
        </tr><!-- end tr -->
        <tr>

        </tr><!-- end tr -->
        <tr>
          <td class="bg_dark email-section" style="text-align:center; background: rgba(0,0,0,.8);">
            <div style="color:rgba(255,255,255,.8)" class="heading-section heading-section-white">
               <h2 style="color: #fff">{{$value['name']}}</h2>
                <p style="color:rgba(255,255,255,.8)">Bạn vừa đặt căn phòng tại địa chỉ {{$value['address']}}</p>
                <p style="color:rgba(255,255,255,.8)">số lượng phòng: {{$value['sl']}}</p>
                <p style="color:rgba(255,255,255,.8)">Thành tiền: {{$value['thanhtien']}}</p>
                <p style="color:rgba(255,255,255,.8)">Ngày nhận phòng: {{$value['date']}}</p>
                </div>
                <p><a style="border-radius: 5px;background: #f5564e;color: #ffffff;padding: 5px 15px;
    display: inline-block;" href="https://dev.kl.com/khoa_luan/public/confirm/{{$value['date']}}/{{$value['oderid']}}" class="btn btn-success">Xác nhận booking</a></p>
            </td>
            
          </tr>         
          <!-- end tr -->
      <!-- 1 Column Text + Button : END -->
      </table>
       @endif
      @if($value['code'] == 2)
      <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: auto;">
        <tr>
          <td valign="top" class="bg_white" style="padding: 1em 2.5em;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
              <tr>
                <td width="40%" class="logo" style="text-align: left;">
                  <h1><a style="color: #000" href="#">HomeLand</a></h1>
                </td>
              </tr>
            </table>
          </td>
        </tr><!-- end tr -->
        <tr>

        </tr><!-- end tr -->
        <tr>
          <td class="bg_dark email-section" style="text-align:center; background: rgba(0,0,0,.8);">
            <div style="color:rgba(255,255,255,.8)" class="heading-section heading-section-white">
              <h1 style="text-align:center;color:rgba(255,255,255,.8)"><strong>{{$value['name']}} th&acirc;n mến</strong>,</h1>

              <p style="text-align:center">&nbsp;</p>

              <p style="color:rgba(255,255,255,.8)">Bạn c&oacute; một booking mới Mã {{$value['oderid']}}</p>
              <div style="color:rgba(255,255,255,.8)">
                <p style="text-align:center">&nbsp;</p>
              <p style="text-align:center ;color:rgba(255,255,255,.8)">Người đặt : {{$value['name1']}}</p>

              <p style="text-align:center ;color:rgba(255,255,255,.8)">Tại địa chỉ : {{$value['address']}}</p>

              <p style="text-align:center ;color:rgba(255,255,255,.8)">Số lượng ph&ograve;ng :&nbsp; {{$value['sl']}}</p>

              <p style="text-align:center ;color:rgba(255,255,255,.8)">Th&agrave;nh tiền :&nbsp; {{$value['thanhtien']}}</p>

              <p style="text-align:center ;color:rgba(255,255,255,.8)" >Ng&agrave;y nhận ph&ograve;ng :&nbsp; {{$value['date']}}</p> 
              </div>


              <p style="text-align:center ;color:rgba(255,255,255,.8)">Nếu căn ph&ograve;ng n&agrave;y c&oacute; thay đổi&nbsp;bạn c&oacute; thể huỷ</p>

              <p style="text-align:center;color:rgba(255,255,255,.8)"><br />
              &nbsp;&nbsp; &nbsp;<em>Nh&agrave; s&aacute;ng lập: Gi&aacute;p Thanh Quốc &nbsp; &nbsp; </em>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;</p>
            </td>
            
          </tr>         
          <!-- end tr -->
      <!-- 1 Column Text + Button : END -->
      </table>
       @endif
      @if($value['code'] == 3)
      <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: auto;">
        <tr>
          <td valign="top" class="bg_white" style="padding: 1em 2.5em;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
              <tr>
                <td width="40%" class="logo" style="text-align: left;">
                  <h1><a style="color: #000" href="#">HomeLand</a></h1>
                </td>
              </tr>
            </table>
          </td>
        </tr><!-- end tr -->
        <tr>

        </tr><!-- end tr -->
        <tr>
          <td class="bg_dark email-section" style="text-align:center; background: rgba(0,0,0,.8);">
            <div style="color:rgba(255,255,255,.8)" class="heading-section heading-section-white">
              <h1 style="text-align:center;color:rgba(255,255,255,.8)"><strong>{{$value['name1']}} th&acirc;n mến</strong>,</h1>
              <p style="color:rgba(255,255,255,.8)">booking #{{$value['id']}} của bạn đ&atilde; bị huỷ</p>
              <div style="color:rgba(255,255,255,.8)">
                <p style="text-align:center">&nbsp;</p>
              <p style="text-align:center ;color:rgba(255,255,255,.8)">L&yacute; do&nbsp;: {{$value['lydo']}}</p>

              <p style="text-align:center ;color:rgba(255,255,255,.8)">Người huỷ&nbsp;: {{$value['name']}}</p>
 
              </div>
              <p style="text-align:center;color:rgba(255,255,255,.8)"><br />
              &nbsp;&nbsp; &nbsp;<em>Nh&agrave; s&aacute;ng lập: Thanh Nguyên &nbsp; &nbsp; </em>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;</p>
            </td>
            
          </tr>         
          <!-- end tr -->
      <!-- 1 Column Text + Button : END -->
      </table>      
       @endif
      @if($value['code'] == 4)
      <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: auto;">
        <tr>
          <td valign="top" class="bg_white" style="padding: 1em 2.5em;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
              <tr>
                <td width="40%" class="logo" style="text-align: left;">
                  <h1><a style="color: #000" href="#">HomeLand</a></h1>
                </td>
              </tr>
            </table>
          </td>
        </tr><!-- end tr -->
        <tr>

        </tr><!-- end tr -->
        <tr>
          <td class="bg_dark email-section" style="text-align:center; background: rgba(0,0,0,.8);">
            <div style="color:rgba(255,255,255,.8)" class="heading-section heading-section-white">
              <h1 style="text-align:center;color:rgba(255,255,255,.8)"><strong>{{$value['name1']}} th&acirc;n mến</strong>,</h1>
              <p style="color:rgba(255,255,255,.8)">booking #{{$value['id']}} của bạn đ&atilde; bị huỷ</p>
              <p style="color:rgba(255,255,255,.8)">Người huỷ {{$value['name']}}</p>
              <p style="color:rgba(255,255,255,.8)">Lý do:{{$value['lydo']}} </p>
            </td>
            
          </tr>         
          <!-- end tr -->
      <!-- 1 Column Text + Button : END -->
      </table>

       @endif
      @if($value['code'] == 5 || $value['code'] == 6)
      <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: auto;">
        <tr>
          <td valign="top" class="bg_white" style="padding: 1em 2.5em;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
              <tr>
                <td width="40%" class="logo" style="text-align: left;">
                  <h1><a style="color: #000" href="#">HomeLand</a></h1>
                </td>
              </tr>
            </table>
          </td>
        </tr><!-- end tr -->
        <tr>

        </tr><!-- end tr -->
        <tr>
          <td class="bg_dark email-section" style="text-align:center; background: rgba(0,0,0,.8);">
            <div style="color:rgba(255,255,255,.8)" class="heading-section heading-section-white">
              <h1 style="text-align:center;color:rgba(255,255,255,.8)"><strong>{{$value['name']}} th&acirc;n mến</strong>,</h1>
              <p style="color:rgba(255,255,255,.8)">booking #{{$value['idoder']}} Đã hoàn thành</p>
            </td>
            
          </tr>         
          <!-- end tr -->
      <!-- 1 Column Text + Button : END -->
      </table>

       @endif
      @if($value['code'] == 7)
      <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: auto;">
        <tr>
          <td valign="top" class="bg_white" style="padding: 1em 2.5em;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
              <tr>
                <td width="40%" class="logo" style="text-align: left;">
                  <h1><a style="color: #000" href="#">HomeLand</a></h1>
                </td>
              </tr>
            </table>
          </td>
        </tr><!-- end tr -->
        <tr>

        </tr><!-- end tr -->
        <tr>
          <td class="bg_dark email-section" style="text-align:center; background: rgba(0,0,0,.8);">
            <div style="color:rgba(255,255,255,.8)" class="heading-section heading-section-white">
              <h1 style="text-align:center;color:rgba(255,255,255,.8)"><strong>{{$value['name']}} th&acirc;n mến</strong>,</h1>
              <p style="color:rgba(255,255,255,.8)">Căn phòng tại địa chỉ #{{$value['address']}} của bạn đã được duyệt</p>
            </td>
            
          </tr>         
          <!-- end tr -->
      <!-- 1 Column Text + Button : END -->
      </table>      
       @endif
      @if($value['code'] == 8)
      <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: auto;">
        <tr>
          <td valign="top" class="bg_white" style="padding: 1em 2.5em;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
              <tr>
                <td width="40%" class="logo" style="text-align: left;">
                  <h1><a style="color: #000" href="#">HomeLand</a></h1>
                </td>
              </tr>
            </table>
          </td>
        </tr><!-- end tr -->
        <tr>

        </tr><!-- end tr -->
        <tr>
          <td class="bg_dark email-section" style="text-align:center; background: rgba(0,0,0,.8);">
            <div style="color:rgba(255,255,255,.8)" class="heading-section heading-section-white">
              <h1 style="text-align:center;color:rgba(255,255,255,.8)"><strong>{{$value['name']}} th&acirc;n mến</strong>,</h1>
              <p style="color:rgba(255,255,255,.8)">Căn phòng tại địa chỉ #{{$value['address']}} của bạn đã được từ chối duyệt</p>
       <p style="color:rgba(255,255,255,.8)">Nội dung: {{$value['noidung']}}</p>
            </td>
            
          </tr>         
          <!-- end tr -->
      <!-- 1 Column Text + Button : END -->
      </table>       
       @endif
      @if($value['code'] == 9)
      <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: auto;">
        <tr>
          <td valign="top" class="bg_white" style="padding: 1em 2.5em;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
              <tr>
                <td width="40%" class="logo" style="text-align: left;">
                  <h1><a style="color: #000" href="#">HomeLand</a></h1>
                </td>
              </tr>
            </table>
          </td>
        </tr><!-- end tr -->
        <tr>

        </tr><!-- end tr -->
        <tr>
          <td class="bg_dark email-section" style="text-align:center; background: rgba(0,0,0,.8);">
            <div style="color:rgba(255,255,255,.8)" class="heading-section heading-section-white">
              <h1 style="text-align:center;color:rgba(255,255,255,.8)"><strong>{{$value['name']}} th&acirc;n mến</strong>,</h1>
              <p style="color:rgba(255,255,255,.8)">Căn phòng tại địa chỉ #{{$value['address']}} của bạn đã bị khoá</p>
       <p style="color:rgba(255,255,255,.8)">Bạn đã vi phạm nội quy</p>
            </td>
            
          </tr>         
          <!-- end tr -->
      <!-- 1 Column Text + Button : END -->
      </table>       
      @endif
      @if($value['code'] == 10)
      <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: auto;">
        <tr>
          <td valign="top" class="bg_white" style="padding: 1em 2.5em;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
              <tr>
                <td width="40%" class="logo" style="text-align: left;">
                  <h1><a style="color: #000" href="#">HomeLand</a></h1>
                </td>
              </tr>
            </table>
          </td>
        </tr><!-- end tr -->
        <tr>

        </tr><!-- end tr -->
        <tr>
          <td class="bg_dark email-section" style="text-align:center; background: rgba(0,0,0,.8);">
            <div style="color:rgba(255,255,255,.8)" class="heading-section heading-section-white">
              <h1 style="text-align:center;color:rgba(255,255,255,.8)"><strong>{{$value['name']}} th&acirc;n mến</strong>,</h1>
              <p style="color:rgba(255,255,255,.8)">Căn phòng tại địa chỉ #{{$value['address']}} của bạn đã gửi lên cho quản trị viên xem sét</p>
       <p style="color:rgba(255,255,255,.8)">Chúng tối sẽ trả lời sớm nhất cho bạn</p>
            </td>
            
          </tr>         
          <!-- end tr -->
      <!-- 1 Column Text + Button : END -->
      </table>      
      @endif
      <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: auto;">
        <tr>
          <td valign="middle" class="bg_black footer email-section">
            <table>
              <tr>
                <td valign="top" width="60%" style="padding-top: 20px;">
                  <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                    <tr>
                      <td style="text-align: left; padding-right: 10px;">
                        <h3 style="" class="heading">About</h3>
                        <p>HomeLand</p>
                        <ul class="social">
                          <li><img src="images/002-play-button.png" alt="" style="width: 30px; max-width: 600px; height: auto; display: block;"></li>
                          <li><img src="images/002-play-button.png" alt="" style="width: 30px; max-width: 600px; height: auto; display: block;"></li>
                          <li><img src="images/002-play-button.png" alt="" style="width: 30px; max-width: 600px; height: auto; display: block;"></li>
                        </ul>
                      </td>
                    </tr>
                  </table>
                </td>
                <td valign="top" width="40%" style="padding-top: 20px;">
                  <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                    <tr>
                      <td style="text-align: left; padding-left: 5px; padding-right: 5px;">
                        <h3 class="heading">Contact Info</h3>
                        <ul>
                          <li><span class="text">613 Âu Cơ, Phú Trung, Tân Bình, Hồ Chí Minh, Vietnam</span></li>
                          <li><span class="text">+84 862125524</span></a></li>
                        </ul>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </td>
        </tr><!-- end: tr -->
        <tr>
          <td valign="middle" class="bg_black footer email-section">
            <table>
              <tr>
                <td valign="top" width="100%">
                  <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                    <tr>
                      <td style="text-align: left; padding-right: 10px;">
                        <p>&copy;Home Land |Nguyễn Thanh Nguyên | Power by Laravel</p>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>

    </div>
  </center>
</body>
</html>

{{-- 


@if($value['code'] == 8)
<h1 style="text-align:center">{{$value['name']}} th&acirc;n mến !</h1>

<p style="text-align:center">Căn phòng tại địa chỉ #{{$value['address']}} đ&atilde; <b>Từ chố duyệt</b></p>
<p style="text-align:center">Lý do :<span style="color: red;">{{$value['noidung']}}</span> </p>
<p style="text-align:center">Bạn nên đọc quy định trước khi đăng bài</p>
<p style="text-align:center">&nbsp;</p>

<pre style="text-align:center">
                          
                          </pre>
 @endif
@if($value['code'] == 9)
<h1 style="text-align:center">{{$value['name']}} th&acirc;n mến !</h1>

<p style="text-align:center">Căn phòng tại địa chỉ #{{$value['address']}} đ&atilde; <b>Bị khoá</b></p>
<p style="text-align:center">Lý do :<span style="color: red;">{{$value['noidung']}}</span> </p>

<p style="text-align:center">&nbsp;</p>

<pre style="text-align:center">
  
                          
                          </pre>
 @endif
@if($value['code'] == 10)
<h1 style="text-align:center">{{$value['name']}} th&acirc;n mến !</h1>

<p style="text-align:center">Căn phòng tại địa chỉ{{$value['address']}} đ&atilde; <b>đã được tiếp nhận</b></p>
<p style="text-align:center"><span>Chúng tối sẽ xem xét cho bạn trong thời gian sớm nhất</span> </p>
<p style="text-align: center;">Thanks</p>

<p style="text-align:center">&nbsp;</p>

<pre style="text-align:center">
   
                          
                          </pre>
 @endif --}}
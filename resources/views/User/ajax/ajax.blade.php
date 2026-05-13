<div id="" class="site-section site-section-sm pb-0">
      <div class="container">
        <div class="row">
          <div class="col-md-12">

            <div class="view-options bg-white py-3 px-3 d-md-flex align-items-center">
              
              <div class="ml-auto d-flex align-items-center">
                <div>
                  <a href="#" id="getAll" class="view-list px-3 border-right active">All</a>
                  <a href="#" id="hot" class="view-list px-3 border-right">Hot</a>
                  <a href="new" id="new" class="view-list px-3">New</a>
                </div>


              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
   <div class="site-section site-section-sm bg-light">
      <div class="container">
      @if(session('thongbao1'))
                      <div class="alert alert-success">
                        {{session('thongbao1')}}
                      </div>
          @endif
      @if(session('thongbao3'))
                      <div class="alert alert-danger">
                        {{session('thongbao3')}}
                      </div>
      @endif
        <div class="row mb-5">
          
          <?php
                  $a = Auth::user();
                  $thich = Null;
          ?>
                    @if(isset($a))
                      @foreach($a->getIduser as $value)
                        
                      @endforeach
                      
                    @endif
          @foreach($room as $r)

          <div class="col-md-6 col-lg-4 mb-4">
            <div class="property-entry h-100">
              <a href="detail/{{$r->id}}" class="property-thumbnail">
                <div class="offer-type-wrap">
                  @if($r->soluong == 0)
                  <span class="offer-type bg-danger">Hết Phòng</span>
                  @endif
                  @if($r->hot ==2)
                  <span class="offer-type bg-warning">Hot</span>
                  @endif
                </div>
                <input type="hidden" id="id_room" value="{{$r->id}}" name="">
                <img style="width: 100%; height: 168px;" src="room/{{$r->img}}" alt="Image" class="img-fluid">
              </a>
              {{-- <a style="background-color: pink;" href="dislike/{{$r->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a> --}}

              <div class="p-4 property-body">
              
              @if(isset($a))
              <a  href="like/{{$r->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a>
                @foreach($r->getIdRoom as $giatri)
                        @if(($giatri->id_user == $a->id) && ($giatri->id_room == $r->id ))
                          
                          <a style="background-color: #7cbd1e;" href="dislike/{{$giatri->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a>
                          
                        @else
                        <a  href="like/{{$r->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a>
                        @if($giatri->id_room <0)
                        <a  href="like/{{$r->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a>
                        @endif
                        @endif

                @endforeach
              @else
              <a  href="like/{{$r->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a>
              @endif
              

                
                
                <h2 class="property-title"><a href="detail/{{$r->id}}">{{$r->title}}</a></h2>
                <span class="property-location d-block mb-3"><span class="property-icon icon-room"></span> {{$r->address}}</span>
                <strong class="property-price text-primary mb-3 d-block text-success">{{$r->price}} VNĐ &nbsp; &nbsp; <a style="font-size: 15px;" href="compress/{{$r->id}}">So Sánh</a></strong>

                <ul class="property-specs-wrap mb-3 mb-lg-0">
                  <li>
                    <span class="property-specs">Phòng</span>
                    <span class="property-specs-number">{{$r->soluong}}<sup>+</sup></span>
                    
                  </li>
                  <li>
                    <span class="property-specs">View</span>
                    <span class="property-specs-number">7,000</span>
                    
                  </li>
                  <li>
                    <span style="font-size: 10px; float: right;">Date:{{date_format($r->created_at,"d/m/Y")}}</span>
                    
                    
                  </li>
                </ul>

              </div>
            </div>
          </div>
          
          @endforeach
        </div>
        @endif 
        <div style="float: right;" >
          {{$room->links()}}
        </div>
                
      </div>
    </div>
@extends('frontend.layouts.CommonApp')
@section('title', 'Survey')
@section('content')
<!-- Page Content -->
@php
$camp_id_ano=0;
@endphp

@if(Session::get('user_role')=='surveyer')
<div class="container text-center ourFeatures secMarginBottom">
    <div class="historyTabContent">
        <div class="userTabInfo">
            <br>
            <h1 style="color: #CE367F;">Choose a Survey Category</h1>
            <br>
            <h5 style="color: #666666;">We value your own area of choice. Explore the various categories of survey and choose the survey that matches with your interest.</h5>
            <br><br><br>
            <div class="infoTab">
               <h4 style="color: #CE367F;">Task Assign Info</h4>
                <!-- <ul class="nav nav-pills" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pillshome" role="tab" aria-controls="pills-home" aria-selected="true">
                            <div class="item">
                                <div style="margin: 10px; border:1px solid #ffffff;background-color: #ffffff;" class="icon">
                                    <p class="">Task Assign Info</p>
                                </div>
                            </div>
                        </a>
                    </li>
                    
                </ul> -->
            </div>
            <div class="historyInfoContent">
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                        <!-- <div class="row"> -->
                                                                              
                      <div class="container text-left surveyCatagory secMarginBottom">
                        <div class="row">
                        
                        @if($result_toDo)
                        @foreach($result_toDo as $data)

                          <div class="col-sm-4">
                            
                            @if(Session::get('hasLogin')== 'Yes')
                            <a style="text-decoration: none;" href="/ParticipateAdd_Assign/{{$data->campaign_category}}">
                            

                            @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                            
                            @php
                            $campaign_category=$data->campaign_category;

                            @endphp
                            <a style="text-decoration: none;" href='{{url("visitor/$campaign_category")}}'>
                            @endif
                              <div class="sliderItem">
                                <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText">
                                  <h5><span style="color: #CE367F;text-transform: capitalize; ">{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->surveyer_prize_amount }} </span> </h5>
                                  <h4 style="color: #000000;">{{ $data->campaign_title }}</h4>
                                  <p style="color: #666666;"> Date: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }} <br>Duration: {{ $data->campaign_num_of_days}}<br>Task's Pending: 
                                  
                                  @foreach($result_campaign_participate as $datad)
                                      @if($data->id==$datad->id)
                                      {{ $datad->total_participate}}
                                      @endif
                                  @endforeach
                                  /&nbsp;{{ $data->assign_target}}</p>
                                </div>
                              </div>
                            </a>
                          </div>

                        @endforeach
                        @endif

                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

 @endif



<!-- Page Content -->
<div class="container text-center ourFeatures secMarginBottom">
    <div class="historyTabContent">
        <div class="userTabInfo">
            @if(Session::get('user_role')!='surveyer')
            <br>
            <h1 style="color: #CE367F;">Choose a Survey Category</h1>
            <br>
            <h5 style="color: #666666;">We value your own area of choice. Explore the various categories of survey and choose the survey that matches with your interest.</h5>
            <br><br><br>
            @endif
            <div class="infoTab">
                <ul class="nav nav-pills" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pillshome" role="tab" aria-controls="pills-home" aria-selected="true">
                            <div class="item">
                                <div style="margin: 10px; border:1px solid #ffffff;background-color: #ffffff;" class="icon">
                                    <p class="">Telecom<br>({{$get_category[0]->total_active_campaign}})</p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pillsrofile" role="tab" aria-controls="pills-profile" aria-selected="false">
                            <div class="item">
                                <div style="margin: 10px; border:1px solid #ffffff;background-color: #ffffff;" class="icon">
                                    <p class="">Food<br>({{$get_category[1]->total_active_campaign}})</p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pillsontact" role="tab" aria-controls="pills-contact" aria-selected="false">
                            <div class="item">
                                <div style="margin: 10px; border:1px solid #ffffff;background-color: #ffffff;" class="icon">
                                    <p class="">Sports<br>({{$get_category[2]->total_active_campaign}})</p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="pills-work-tab" data-toggle="pill" href="#pillswork" role="tab" aria-controls="pills-contact" aria-selected="false">
                            <div class="item">
                                <div style="margin: 10px; border:1px solid #ffffff;background-color: #ffffff;" class="icon">
                                    <p class="">Lifestyle<br>({{$get_category[3]->total_active_campaign}})</p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="pills-family-tab" data-toggle="pill" href="#pillsfun" role="tab" aria-controls="pills-contact" aria-selected="false">
                            <div class="item">
                                <div style="margin: 10px; border:1px solid #ffffff;background-color: #ffffff;" class="icon">
                                    <p class="">Fun<br>({{$get_category[4]->total_active_campaign}})</p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="pills-family-tab" data-toggle="pill" href="#pillsEntertainment" role="tab" aria-controls="pills-contact" aria-selected="false">
                            <div class="item">
                                <div style="margin: 10px; border:1px solid #ffffff;background-color: #ffffff;" class="icon">
                                    <p class="">Entertainment<br>({{$get_category[5]->total_active_campaign}})</p>
                                </div>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="historyInfoContent">
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                        <!-- <div class="row"> -->
                            @php             
                             $mbl=Session::get('user_mobile');
                             $roule=Session::get('user_role');
                             @endphp                          
                      <div class="container text-left surveyCatagory secMarginBottom">
                        <div class="row">
                        
                        @if($data_Telecom)
                        @foreach($data_Telecom as $data)

                            @php
                            $camp_id=$data->campaign_id;
                            $is_disclose=$data->is_disclose;
                            @endphp



@php
//if (!in_array($data->campaign_id, $is_visited))
//  {
@endphp

                          <div class="col-sm-4">

                            @if(Session::get('hasLogin')== 'Yes')
                            
                            <a style="text-decoration: none;" href='{{url("question/$camp_id/0/$mbl")}}'>

                            @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                                @php
                                $campaign_id=$data->campaign_id;

                                @endphp
                            <a style="text-decoration: none;" href='{{url("visitor/$campaign_id")}}'>
                            @endif
                              <div class="sliderItem">
                                <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText">
                                  <h5 style="margin-top: 8px;"><span style="color: #CE367F;text-transform: capitalize; ">{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->campaign_target_user }} </span> </h5>
                                  <h4 style="color: #000000;">{{ $data->campaign_title }}</h4>
                                  <p style="color: #666666;">Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                                  
                            </a>
                                  @if($data->is_disclose==1)
                                    @php
                                        $camp_id_ano=$data->campaign_id;
                                    @endphp
                                    
                                      <input type="checkbox" id="vehicle1" class="mobile_verify">
                                      <!-- <label for="vehicle1">Survey As Anonymous</label> -->
                                      <label>Survey As Anonymous</label>
                                  @endif
                                </div>
                              </div>
                            </a>
                          </div>
                            
@php
//}
@endphp

                        @endforeach
                        @endif

                        </div>
                      </div>


                    </div>
                    <!-- </div> -->
                    <div class="tab-pane fade" id="pillsrofile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                                                                                      
                      <div class="container text-left surveyCatagory secMarginBottom">
                        <div class="row">
                        
                        @if($data_Food)
                        @foreach($data_Food as $data)

                          @php
                            $camp_id=$data->campaign_id;
                            $is_disclose=$data->is_disclose;
                            @endphp


@php
//if (!in_array($data->campaign_id, $is_visited))
//  {
@endphp
                 <div class="col-sm-4">
                            <!-- <br> {{Session::get('user_mobile')}} {{Session::get('user_role')}}</p> -->

                            @if(Session::get('hasLogin')== 'Yes')
                            
                            <a style="text-decoration: none;" href='{{url("question/$camp_id/0/$mbl")}}'>

                            @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                            
                            @php
                            $campaign_id=$data->campaign_id;

                            @endphp
                            <a style="text-decoration: none;" href='{{url("visitor/$campaign_id")}}'>
                            @endif
                              <div class="sliderItem">
                                <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText">
                                  <h5><span style="color: #CE367F;text-transform: capitalize; ">{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->campaign_target_user }} </span> </h5>
                                  <h4 style="color: #000000;">{{ $data->campaign_title }}</h4>
                                  <p style="color: #666666;">Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                                  
                            </a>
                                  @if($data->is_disclose==1)
                                    @php
                                        $camp_id_ano=$data->campaign_id;
                                    @endphp
                                    
                                      <input type="checkbox" id="vehicle1" class="mobile_verify">
                                      <!-- <label for="vehicle1">Survey As Anonymous</label> -->
                                      <label>Survey As Anonymous</label>
                                  @endif
                                </div>
                              </div>
                            </a>
                          </div>

                       @php
                      // }
                       @endphp 

                        @endforeach

                        @endif
                        </div>
                      </div>


                    </div>
                    <div class="tab-pane fade" id="pillsontact" role="tabpanel" aria-labelledby="pills-contact-tab">
                        <div class="container text-left surveyCatagory secMarginBottom">
                        <div class="row">
                        
                        @if($data_Sports)
                        @foreach($data_Sports as $data)

                          @php
                            $camp_id=$data->campaign_id;
                            $is_disclose=$data->is_disclose;
                            @endphp

@php
//if (!in_array($data->campaign_id, $is_visited))
 // {
@endphp

                          <div class="col-sm-4">

                            @if(Session::get('hasLogin')== 'Yes')
                            
                            <a style="text-decoration: none;" href='{{url("question/$camp_id/0/$mbl")}}'>
                            

                            @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                            
                            @php
                            $campaign_id=$data->campaign_id;

                            @endphp
                            <a style="text-decoration: none;" href='{{url("visitor/$campaign_id")}}'>
                            @endif
                              <div class="sliderItem">
                                <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText">
                                  <h5><span style="color: #CE367F;text-transform: capitalize; ">{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->campaign_target_user }} </span> </h5>
                                  <h4 style="color: #000000;">{{ $data->campaign_title }}</h4>
                                  <p style="color: #666666;">Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                                  
                            </a>
                                  @if($data->is_disclose==1)
                                    @php
                                        $camp_id_ano=$data->campaign_id;
                                    @endphp
                                    
                                      <input type="checkbox" id="vehicle1" class="mobile_verify">
                                      <!-- <label for="vehicle1">Survey As Anonymous</label> -->
                                      <label>Survey As Anonymous</label>
                                  @endif
                                </div>
                              </div>
                            </a>
                          </div>

                       @php
                      // }
                       @endphp

                        @endforeach
                        @endif

                        </div>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="pillswork" role="tabpanel" aria-labelledby="pills-work-tab">
                        <div class="container text-left surveyCatagory secMarginBottom">
                        <div class="row">
                        
                        @if($data_LifeStyle)
                        @foreach($data_LifeStyle as $data)

                          @php
                            $camp_id=$data->campaign_id;
                            $is_disclose=$data->is_disclose;
                            @endphp


@php
//if (!in_array($data->campaign_id, $is_visited))
 // {
@endphp

                          <div class="col-sm-4">

                            @if(Session::get('hasLogin')== 'Yes')
                            
                            <a style="text-decoration: none;" href='{{url("question/$camp_id/0/$mbl")}}'>

                            @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                            
                            @php
                            $campaign_id=$data->campaign_id;

                            @endphp
                            <a style="text-decoration: none;" href='{{url("visitor/$campaign_id")}}'>
                            @endif
                              <div class="sliderItem">
                                <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText">
                                  <h5><span style="color: #CE367F;text-transform: capitalize; ">{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->campaign_target_user }} </span> </h5>
                                  <h4 style="color: #000000;">{{ $data->campaign_title }}</h4>
                                  <p style="color: #666666;">Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                                  
                            </a>
                                  @if($data->is_disclose==1)
                                    @php
                                        $camp_id_ano=$data->campaign_id;
                                    @endphp
                                    
                                      <input type="checkbox" id="vehicle1" class="mobile_verify">
                                      <!-- <label for="vehicle1">Survey As Anonymous</label> -->
                                      <label>Survey As Anonymous</label>
                                  @endif
                                </div>
                              </div>
                            </a>
                          </div>

                       @php
                      // }
                       @endphp

                        @endforeach
                        @endif

                        </div>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="pillsfun" role="tabpanel" aria-labelledby="pills-family-tab">
                        <div class="container text-left surveyCatagory secMarginBottom">
                        <div class="row">
                        
                        @if($data_Fun)
                        @foreach($data_Fun as $data)

                          @php
                            $camp_id=$data->campaign_id;
                            $is_disclose=$data->is_disclose;
                            @endphp


@php
//if (!in_array($data->campaign_id, $is_visited))
//  {
@endphp

                          <div class="col-sm-4">

                            @if(Session::get('hasLogin')== 'Yes')
                            
                            <a style="text-decoration: none;" href='{{url("question/$camp_id/0/$mbl")}}'>

                            @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                            
                            @php
                            $campaign_id=$data->campaign_id;

                            @endphp
                            <a style="text-decoration: none;" href='{{url("visitor/$campaign_id")}}'>
                            @endif
                              <div class="sliderItem">
                                <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText">
                                  <h5><span style="color: #CE367F;text-transform: capitalize; ">{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->campaign_target_user }} </span> </h5>
                                  <h4 style="color: #000000;">{{ $data->campaign_title }}</h4>
                                  <p style="color: #666666;">Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                                  
                            </a>
                              @if((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                                <a style="text-decoration: none;color: #555555;" href='{{url("visitor/$campaign_id")}}'>
                                  <input type="checkbox">
                                <label>Survey As Anonymous</label>
                              </a>
                              @endif
                              @if(Session::get('hasLogin')== 'Yes')

                                  @if($data->is_disclose==1)
                                    @php
                                        $camp_id_ano=$data->campaign_id;
                                    @endphp

                                      <input type="checkbox" id="vehicle1" class="mobile_verify">
                                      <!-- <label for="vehicle1">Survey As Anonymous</label> -->
                                      <label>Survey As Anonymous</label>
                                  @endif
                              @endif
                                </div>
                              </div>
                          </div>

                       @php
                      // }
                       @endphp

                        @endforeach
                        @endif

                        </div>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="pillsEntertainment" role="tabpanel" aria-labelledby="pills-family-tab">
                        <div class="container text-left surveyCatagory secMarginBottom">
                        <div class="row">
                        
                        @if($data_Entertainment)
                        @foreach($data_Entertainment as $data)

                          @php
                            $camp_id=$data->campaign_id;
                            $is_disclose=$data->is_disclose;
                            @endphp
                            
@php
//if (!in_array($data->campaign_id, $is_visited))
//  {
@endphp
                          <div class="col-sm-4">

                            @if(Session::get('hasLogin')== 'Yes')
                            
                            <a style="text-decoration: none;" href='{{url("question/$camp_id/0/$mbl")}}'>

                            @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                            
                            @php
                            $campaign_id=$data->campaign_id;

                            @endphp
                            <a style="text-decoration: none;" href='{{url("visitor/$campaign_id")}}'>
                            @endif
                              <div class="sliderItem">
                                <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText">
                                  <h5><span style="color: #CE367F;text-transform: capitalize; ">{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->campaign_target_user }} </span> </h5>
                                  <h4 style="color: #000000;">{{ $data->campaign_title }}</h4>
                                  <p style="color: #666666;">Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                                  
                            </a>
                                  @if($data->is_disclose==1)
                                    @php
                                        $camp_id_ano=$data->campaign_id;
                                    @endphp
                                    
                                      <input type="checkbox" id="vehicle1" class="mobile_verify">
                                      <!-- <label for="vehicle1">Survey As Anonymous</label> -->
                                      <label>Survey As Anonymous</label>
                                  @endif
                                </div>
                              </div>
                            </a>
                          </div>

                       @php
                      // }
                       @endphp

                        @endforeach
                        @endif

                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.6/js/bootstrap.min.js"></script>
<!-- <script src="hide-show-fields-form.js"></script> -->


<script>
  $(document).ready(function () {
       $('.mobile_verify').on('click',function(){
          window.location.href = '<?php echo e( url( "anonymous/$camp_id_ano/1/$mbl" ) ); ?>'; //  j route e pathaba
       });
    });
</script>
@endsection
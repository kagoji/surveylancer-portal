@extends('frontend.layouts.CommonApp')
@section('title', 'Survey')
@section('content')
<!-- Page Content -->
<div class="container text-center ourFeatures secMarginBottom">
    <div class="historyTabContent">
        <div class="userTabInfo">
            <br>
            <h1 style="color: #CE367F;">Choose a Survey Category</h1>
            <br>
            <h5 style="color: #666666;">We value your own area of choice. Explore the various categories of survey and choose the survey that matches with your interest.</h5>
            <br><br><br>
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
                                                                              
                      <div class="container text-left surveyCatagory secMarginBottom">
                        <div class="row">
                        
                        @if($data_Telecom)
                        @foreach($data_Telecom as $data)

                          <div class="col-sm-4">
                            @if(Session::get('hasLogin')== 'Yes')
                            <a style="text-decoration: none;" href="/ParticipateAdd_Assign/{{$data->campaign_id}}">
                            

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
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
                                </div>
                              </div>
                            </a>
                          </div>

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

                          <div class="col-sm-4">
                            
                            @if(Session::get('hasLogin')== 'Yes')
                            <a style="text-decoration: none;" href="/ParticipateAdd_Assign/{{$data->campaign_id}}">
                            

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                            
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
                                </div>
                              </div>
                            </a>
                          </div>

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

                          <div class="col-sm-4">
                            
                            @if(Session::get('hasLogin')== 'Yes')
                            <a style="text-decoration: none;" href="/ParticipateAdd_Assign/{{$data->campaign_id}}">
                            

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                            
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
                                </div>
                              </div>
                            </a>
                          </div>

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

                          <div class="col-sm-4">
                            
                            @if(Session::get('hasLogin')== 'Yes')
                            <a style="text-decoration: none;" href="/ParticipateAdd_Assign/{{$data->campaign_id}}">
                            

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                            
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
                                </div>
                              </div>
                            </a>
                          </div>

                        @endforeach
                        @endif

                        </div>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="pillsfun" role="tabpanel" aria-labelledby="pills-family-tab">
                        <h1>Fun</h1> No Data available!
                    </div>
                    <div class="tab-pane fade" id="pillsEntertainment" role="tabpanel" aria-labelledby="pills-family-tab">
                        <div class="container text-left surveyCatagory secMarginBottom">
                        <div class="row">
                        
                        @if($data_Entertainment)
                        @foreach($data_Entertainment as $data)

                          <div class="col-sm-4">
                            
                            @if(Session::get('hasLogin')== 'Yes')
                            <a style="text-decoration: none;" href="/ParticipateAdd_Assign/{{$data->campaign_id}}">
                            

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                            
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





@endsection
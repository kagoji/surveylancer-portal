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
                                    <p class="">Telecom</p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pillsrofile" role="tab" aria-controls="pills-profile" aria-selected="false">
                            <div class="item">
                                <div style="margin: 10px; border:1px solid #ffffff;background-color: #ffffff;" class="icon">
                                    <p class="">Food</p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pillsontact" role="tab" aria-controls="pills-contact" aria-selected="false">
                            <div class="item">
                                <div style="margin: 10px; border:1px solid #ffffff;background-color: #ffffff;" class="icon">
                                    <p class="">Sports</p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="pills-work-tab" data-toggle="pill" href="#pillswork" role="tab" aria-controls="pills-contact" aria-selected="false">
                            <div class="item">
                                <div style="margin: 10px; border:1px solid #ffffff;background-color: #ffffff;" class="icon">
                                    <p class="">Lifestyle</p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="pills-family-tab" data-toggle="pill" href="#pillsfun" role="tab" aria-controls="pills-contact" aria-selected="false">
                            <div class="item">
                                <div style="margin: 10px; border:1px solid #ffffff;background-color: #ffffff;" class="icon">
                                    <p class="">Fun</p>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="pills-family-tab" data-toggle="pill" href="#pillsEntertainment" role="tab" aria-controls="pills-contact" aria-selected="false">
                            <div class="item">
                                <div style="margin: 10px; border:1px solid #ffffff;background-color: #ffffff;" class="icon">
                                    <p class="">Entertainment</p>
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


<div class="container-fluid teamWrap">
  <div class="row">

    <div class="col-sm-6 float-left" style="">
      <img class="" src="{{asset('frontend/image/Group-936.png')}}" class="img-responsive" style="width: 129%;height: auto;margin-left: -27%;" alt="Image">
    </div>

    <div class="col-sm-6" style="margin-left: -16px;">
      <br>
      <div style="height: 750px;background-color: #332D5E;border-bottom-left-radius: 20px;margin-right: -28px;">

        <table style="height: 450px;" class="table borderless float-right" align="center">
          <tr>
            <td style="text-align: left;color: #ffffff;" colspan="2">
              <br><br>
              <h6>Our Team</h6>
              <h4>We have a large team of dedicated<br>members for done your survey!</h4>
            </td>
          </tr>
          <tr style="height: 2px;">
            <td></td>
          </tr>
          <tr>
            <td style="text-align: center;">
              <h2><strong style="color: #CE367F;">500<sup style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span style="color: #737373;">SURVEY</span></h2>
            </td>
            <td style="border-left: 1px solid #737373; text-align: left;color: #ffffff;">More than 500 surveyes from different<br>categories. You can participate all</td>
          </tr>
          <tr style="height: 2px;">
            <td></td>
          </tr>
          <tr>
            <td style="text-align: center;">
              <h2><strong style="color: #CE367F;">900<sup style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span style="color: #737373;">USER</span></h2>
            </td>
            <td style="border-left: 1px solid #737373; text-align: left;color: #ffffff;">More than 500 surveyes from different<br>categories. You can participate all</td>
          </tr>
          <tr style="height: 2px;">
            <td></td>
          </tr>
          <tr>
            <td style="text-align: center;">
              <h2><strong style="color: #CE367F;">110<sup style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span style="color: #737373;">CLIENT</span></h2>
            </td>
            <td style="border-left: 1px solid #737373; text-align: left;color: #ffffff;">More than 500 surveyes from different<br>categories. You can participate all</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>



<div class="container-fluid mostTrending">
  <h6 class=" text-center">Survey List</h6>
  <h3 class=" text-center" style="color: #CE367F;"><strong>Most Trending Survey</strong></h3>
  <br>
  <div class="SurveyResultSliderWrap">
    <div class="SurveyResultSlider row">

      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveynewsdetails')}}">
          <div class="sliderItem">
            <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText">
              <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span>  </h5>
              <h4>Messi vs Rondado?</h4>
              <p>Duration: 24 - 30 February<span class="float-right rightText"> 500 </span></p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveydetails')}}">
          <div class="sliderItem">
            <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText">
              <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span>  </h5>
              <h4>Messi vs Rondado?</h4>
              <p>Duration: 24 - 30 February<span class="float-right rightText"> 500 </span></p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveydetails')}}">
          <div class="sliderItem">
            <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText">
              <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span>  </h5>
              <h4>Messi vs Rondado?</h4>
              <p>Duration: 24 - 30 February<span class="float-right rightText"> 500 </span></p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveydetails')}}">
          <div class="sliderItem">
            <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText">
              <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span>  </h5>
              <h4>Messi vs Rondado?</h4>
              <p>Duration: 24 - 30 February<span class="float-right rightText"> 500 </span></p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveydetails')}}">
          <div class="sliderItem">
            <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText">
              <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span>  </h5>
              <h4>Messi vs Rondado?</h4>
              <p>Duration: 24 - 30 February<span class="float-right rightText"> 500 </span></p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveydetails')}}">
          <div class="sliderItem">
            <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText">
              <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span>  </h5>
              <h4>Messi vs Rondado?</h4>
              <p>Duration: 24 - 30 February<span class="float-right rightText"> 500 </span></p>
            </div>
          </div>
        </a>
      </div>

    </div>
  </div>
</div>




@endsection
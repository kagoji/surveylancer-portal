@extends('frontend.layouts.CommonApp')
@section('title', 'News')
@section('content')
<!-- Page Content -->
<div class="container text-center ourFeatures secMarginBottom">
    <div class="historyTabContent">
        <div class="userTabInfo">
            <br>
            <h1 style="color: #CE367F;">Recent Survey News</h1>
            <br>
            <h5 style="color: #666666;">The trends of the market are moving so fast and we are up to date with the market data. We are always ready with our young energetic and highly efficient research team to collect the real current market data so that we can share it with you and keep you up to date with the market.</h5>
            <br><br><br>
            <!-- <div class="infoTab">
                <ul class="nav nav-pills" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pillshome" role="tab" aria-controls="pills-home" aria-selected="true">
                            <div class="item">
                                <div style="margin: 10px; border:1px solid #ffffff;background-color: #ffffff;" class="icon">
                                    <p class="">General</p>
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
            </div> -->
            <div class="historyInfoContent">
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                        <!-- <div class="row"> -->
                                                                              
                      <div class="container text-left surveyCatagory secMarginBottom">
                        <div class="row">
                          @foreach($result_news as $data)
                            <div class="col-sm-4" style="margin-bottom: 30px;">
                              <a style="text-decoration: none;" href="{{route('surveynewsdetails')}}">
                              
                                <div class="sliderItem" style="box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.3);">
                                  <img style="" src="http://cms.surveylancer.com/{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">

                                  <div class="sliderText" style="padding: 0 0px;">
                                    <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;margin-top: 0px;">{{isset($data->news_date)? date('d M Y',strtotime($data->news_date)) : ''}}</h6>
                                    <h4 style="font-family: Helvetica Neue,Helvetica,Arial,sans-serif;color: #000000;"><b>{{$data->news_title}}</b></h4>
                                    <p style="color: #000000;">{{str_limit($data->news_details, 80)}}</p>
                                  </div>
                                </div>
                              </a>
                            </div>
                          @endforeach
                        </div>
                      </div>

                    </div>
                    <!-- </div> -->
                    <div class="tab-pane fade" id="pillsrofile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                                                                                      
                      <div class="container text-left surveyCatagory secMarginBottom">
                        
                        <div class="row">

@php
for($i=0;$i<5;$i++){
@endphp
                          <div class="col-sm-4" style="margin-bottom: 30px;">
                            <a style="text-decoration: none;" href="{{route('surveynewsdetails')}}">
                            
                              <div class="sliderItem" style="box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.3);">
                                <img style="" src="{{asset('frontend/image/cha.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText" style="padding: 0 0px;">
                                  <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;margin-top: 0px;">JUNE 16, 2020</h6>
                                  <h4 style="font-family: Helvetica Neue,Helvetica,Arial,sans-serif;color: #000000;"><b>Gender in Recruitment Messaging</b></h4>
                                  <p style="color: #000000;">Amidst declining response rates, low-cost methods to decrease reduce …</p>
                                </div>
                              </div>
                            </a>
                          </div>
@php
}
@endphp

                        </div>
                      </div>


                    </div>
                    <div class="tab-pane fade" id="pillsontact" role="tabpanel" aria-labelledby="pills-contact-tab">
                        <div class="container text-left surveyCatagory secMarginBottom">
                        
                        <div class="row">

@php
for($i=0;$i<2;$i++){
@endphp
                          <div class="col-sm-4" style="margin-bottom: 30px;">
                            <a style="text-decoration: none;" href="{{route('surveynewsdetails')}}">
                            
                              <div class="sliderItem" style="box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.3);">
                                <img style="" src="{{asset('frontend/image/cha.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText" style="padding: 0 0px;">
                                  <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;margin-top: 0px;">JUNE 16, 2020</h6>
                                  <h4 style="font-family: Helvetica Neue,Helvetica,Arial,sans-serif;color: #000000;"><b>Gender in Recruitment Messaging</b></h4>
                                  <p style="color: #000000;">Amidst declining response rates, low-cost methods to decrease reduce …</p>
                                </div>
                              </div>
                            </a>
                          </div>
@php
}
@endphp

                        </div>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="pillswork" role="tabpanel" aria-labelledby="pills-work-tab">
                        <div class="container text-left surveyCatagory secMarginBottom">
                        
                        <div class="row">

@php
for($i=0;$i<4;$i++){
@endphp
                          <div class="col-sm-4" style="margin-bottom: 30px;">
                            <a style="text-decoration: none;" href="{{route('surveynewsdetails')}}">
                            
                              <div class="sliderItem" style="box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.3);">
                                <img style="" src="{{asset('frontend/image/cha.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText" style="padding: 0 0px;">
                                  <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;margin-top: 0px;">JUNE 16, 2020</h6>
                                  <h4 style="font-family: Helvetica Neue,Helvetica,Arial,sans-serif;color: #000000;"><b>Gender in Recruitment Messaging</b></h4>
                                  <p style="color: #000000;">Amidst declining response rates, low-cost methods to decrease reduce …</p>
                                </div>
                              </div>
                            </a>
                          </div>
@php
}
@endphp

                        </div>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="pillsfun" role="tabpanel" aria-labelledby="pills-family-tab">
                        <h1>Fun</h1> No Data available!
                    </div>
                    <div class="tab-pane fade" id="pillsEntertainment" role="tabpanel" aria-labelledby="pills-family-tab">
                        <h1>Entertainment</h1> No Data available!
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
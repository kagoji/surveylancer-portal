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
            <div class="infoTab">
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
            </div>
            <div class="historyInfoContent">
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                        <!-- <div class="row"> -->
                                                                              
                      <div class="container text-left surveyCatagory secMarginBottom">
                        <div class="row">
    @foreach($result_news as $data)
                          <div class="col-sm-4" style="margin-bottom: 30px;">
                      <a style="text-decoration: none;" href='{{url("surveynewsdetails/$data->id")}}'>
                            
                              <div class="sliderItem" style="box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.3);">
                                <img style="" src="http://cms.surveylancer.com/{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText" style="padding: 0 0px;">
                                  <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;margin-top: 0px;">{{$data->news_date}}</h6>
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


    @foreach($result_news as $data)
                          <div class="col-sm-4" style="margin-bottom: 30px;">
                      <a style="text-decoration: none;" href='{{url("surveynewsdetails/$data->id")}}'>
                            
                              <div class="sliderItem" style="box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.3);">
                                <img style="" src="http://cms.surveylancer.com/{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText" style="padding: 0 0px;">
                                  <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;margin-top: 0px;">{{$data->news_date}}</h6>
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
                    <div class="tab-pane fade" id="pillsontact" role="tabpanel" aria-labelledby="pills-contact-tab">
                        <div class="container text-left surveyCatagory secMarginBottom">
                        
                        <div class="row">


    @foreach($result_news as $data)
                          <div class="col-sm-4" style="margin-bottom: 30px;">
                      <a style="text-decoration: none;" href='{{url("surveynewsdetails/$data->id")}}'>
                            
                              <div class="sliderItem" style="box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.3);">
                                <img style="" src="http://cms.surveylancer.com/{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText" style="padding: 0 0px;">
                                  <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;margin-top: 0px;">{{$data->news_date}}</h6>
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
                    <div class="tab-pane fade" id="pillswork" role="tabpanel" aria-labelledby="pills-work-tab">
                        <div class="container text-left surveyCatagory secMarginBottom">
                        
                        <div class="row">

    @foreach($result_news as $data)
                          <div class="col-sm-4" style="margin-bottom: 30px;">
                      <a style="text-decoration: none;" href='{{url("surveynewsdetails/$data->id")}}'>
                            
                              <div class="sliderItem" style="box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.3);">
                                <img style="" src="http://cms.surveylancer.com/{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText" style="padding: 0 0px;">
                                  <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;margin-top: 0px;">{{$data->news_date}}</h6>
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
                    <div class="tab-pane fade" id="pillsfun" role="tabpanel" aria-labelledby="pills-family-tab">
                      <div class="container text-left surveyCatagory secMarginBottom">
                        
                        <div class="row">

    @foreach($result_news as $data)
                          <div class="col-sm-4" style="margin-bottom: 30px;">
                      <a style="text-decoration: none;" href='{{url("surveynewsdetails/$data->id")}}'>
                            
                              <div class="sliderItem" style="box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.3);">
                                <img style="" src="http://cms.surveylancer.com/{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText" style="padding: 0 0px;">
                                  <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;margin-top: 0px;">{{$data->news_date}}</h6>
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
                    <div class="tab-pane fade" id="pillsEntertainment" role="tabpanel" aria-labelledby="pills-family-tab">
                                                <div class="container text-left surveyCatagory secMarginBottom">
                        
                        <div class="row">

    @foreach($result_news as $data)
                          <div class="col-sm-4" style="margin-bottom: 30px;">
                      <a style="text-decoration: none;" href='{{url("surveynewsdetails/$data->id")}}'>
                            
                              <div class="sliderItem" style="box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.3);">
                                <img style="" src="http://cms.surveylancer.com/{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText" style="padding: 0 0px;">
                                  <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;margin-top: 0px;">{{$data->news_date}}</h6>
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
                </div>
            </div>
        </div>
    </div>
</div>



@endsection
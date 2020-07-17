@extends('frontend.layouts.app')
@section('title', 'Home')
@section('content')
<!-- Page Content -->




<div class="container text-center" style="margin-top: -40px;color: #ffffff;">
  <div class="row">

    <div class="col-sm-6" style="background-color: #332D5E;height: 100px;border-top-left-radius: 13px;">
      <br>
      <h3>Register as a Corporate Client<img style="width: 15%;" class="float-right" src="{{asset('frontend/image/Group 900.png')}}"></h3>
    </div>

    <div class="col-sm-6" style="background-color: #CE367F;border-top-right-radius: 13px;">
      <br>
      <a style="text-decoration: none;color: #ffffff;" href="{{route('surveyer_login')}}">
        <h3>Register as a Freelancer<img style="width: 15%;" class="float-right" src="{{asset('frontend/image/Group 900.png')}}"></h3>
      </a>
    </div>
  </div>
</div>
<div style="box-shadow: 5px 5px 5px #cccccc;" class="container shadow p-3 mb-5 bg-white rounded">
  <div class="row">

    <div class="col-sm-6">

      <div style="">
        <br><br><br>

        <p style="text-align: left;color: #FFB925;">WELCOME TO</p>
        <h3 style="color: #CE367F;text-align: left;"><strong>Best Survey<br>Site in Bangladesh</strong></h3>

        <p style="text-align: left;color: #CE367F;">Get to know your customers through <b>SurveyLancer</b>, the largest survey platform of Bangladesh. Your ultimate <b>NPS</b> (Net Promoters Score) solution.</p>

        <span>Survey Accuricy</span><span class="float-right">92%</span>
        <div class="progress" style="margin-bottom: 12px;">
          <div class="progress-bar bg-warning" style="width:92%"></div>
        </div>

        <span>Team Work</span><span class="float-right">90%</span>
        <div class="progress" style="margin-bottom: 12px;">
          <div class="progress-bar bg-warning" style="width:90%"></div>
        </div>

        <span>Realistic Data</span><span class="float-right">86%</span>
        <div class="progress">
          <div class="progress-bar bg-warning" style="width:86%"></div>
        </div>

      </div>

    </div>

    <div class="col-sm-6">
      <div class="">
        <img style="float:right;width: 90%;" src="{{asset('frontend/image/Group 877.png')}}">
      </div>
    </div>
  </div>
</div>

<!--   @if(isset($datas2))
@foreach($datas2 as $data)
<p>ID:
    {{ $data->id }}
    <br>Category Name:
  {{ $data->category_name }}
    <br>Category Image:
  {{ $data->category_image }}
    <br>Category Campain:
  {{ $data->total_campaign }}
    <br>Category Count:
    <a href="{{route('survey')}}">{{ $data->total_active_campaign }}</a>
</p>
  <br><br>
@endforeach
@endif
<br><br> -->
<div class="container ourFeatures secMarginBottom">
  <h6 class="text-center ">OUR FEATURES</h6>
  <h3 style="color: #CE367F;" class="text-center "><strong>Earn Free Money<br>Boost Your Business</strong></h3>
  <br>
  <div class="row">
    <div class="col-md-3 col-sm-6 col-12">
      <div class="ourFeatureItem">
        <h5>SIGN UP</h5>
        <div class="icon">
          <img src="{{asset('frontend/image/3.What is survey lancer-01-01.png')}}" class="img-responsive" alt="Image">
        </div>
        <p>Sign up with your active email/phone number to get latest paid survey updates & tips to maximize your survey earnings.</p>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
      <div class="ourFeatureItem">
        <h5>TAKE SURVEYS</h5>
        <div class="icon">
          <img src="{{asset('frontend/image/4.How it works-01.png')}}" class="img-responsive" alt="Image">
        </div>
        <p>Match you to surveys, receive survey invitation and take participate in open survey as soon as you can.</p>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
      <div class="ourFeatureItem">
        <h5>EARN POINTS</h5>
        <div class="icon">
          <img src="{{asset('frontend/image/5.Latest News-01.png')}}" class="img-responsive" alt="Image">
        </div>
        <p>Complete your paid survey and earn your points.</p>
        <p>&nbsp;</p><p>&nbsp;</p>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
      <div class="ourFeatureItem">
        <h5>GET REWARDS</h5>
        <div class="icon">
          <img src="{{asset('frontend/image/6.Use Surveylancer-01.png')}}" class="img-responsive" alt="Image">
        </div>
        <p>Collect your rewards with your points. Rewards like Data Pack up to 8 GB, T-Shirts, Mugs and many more.</p>
      </div>
    </div>
  </div>
</div>


<!-- <div class="container">
  <div class="row">
    <div class="col-lg-6 float-left">
      <img class="float-left" src="{{asset('frontend/image/Group 936.png')}}" class="img-responsive" style="" alt="Image">
    </div>
    <div class="col-lg-6 float-right">
      <img src="{{asset('frontend/image/Group 936.png')}}" class="img-responsive" style="" alt="Image">
    </div>
  </div>
</div> -->

<!-- <div class="container-fluid teamWrap">
  <div class="row">

    <div class="col-sm-6 float-left" style="">
      <img class="" src="{{asset('frontend/image/Group-936.png')}}" class="img-responsive" style="width: 130%;height: auto;margin-left: -28%;" alt="Image">
    </div>

    <div class="col-sm-6" style="margin-left: -16px;">
      <br>
      <div style="height: 750px;background-color: #332D5E;border-bottom-left-radius: 20px;margin-right: -30px;">

        <table style="height: 450px;" class="table borderless float-right" align="center">
          <tr>
            <td style="text-align: left;color: #ffffff;" colspan="2">
              <br><br>
              <h6>Our Team</h6>
              <h4>We have a large number of effective and <br>dedicated members to have your survey done</h4>
            </td>
          </tr>
          <tr style="height: 2px;">
            <td></td>
          </tr>
          <tr>
            <td style="text-align: center;">
              <h2><strong style="color: #CE367F;">500<sup style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span style="color: #737373;">SURVEY</span></h2>
            </td>
            <td style="border-left: 1px solid #737373; text-align: left;color: #ffffff;">We have conducted more than 500 Surveys so far <br>about various categories of products and services.</td>
          </tr>
          <tr style="height: 2px;">
            <td></td>
          </tr>
          <tr>
            <td style="text-align: center;">
              <h2><strong style="color: #CE367F;">900<sup style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span style="color: #737373;">USER</span></h2>
            </td>
            <td style="border-left: 1px solid #737373; text-align: left;color: #ffffff;">More than 900 active surveyors are participating in<br>various categories of surveys everyday.</td>
          </tr>
          <tr style="height: 2px;">
            <td></td>
          </tr>
          <tr>
            <td style="text-align: center;">
              <h2><strong style="color: #CE367F;">110<sup style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span style="color: #737373;">CLIENT</span></h2>
            </td>
            <td style="border-left: 1px solid #737373; text-align: left;color: #ffffff;text-align: justify;text-justify: inter-word;">We are serving more than 110 valuable clients in<br>receiving their customer feedback, employee satisfaction <br>and customer loyalty.</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div> -->



<div class="container ourFeatures secMarginBottom">
  <h6 class="text-center ">Our Team</h6>
  <h3 style="color: #CE367F;" class="text-center "><strong>We have a large number of effective and dedicated members to have your survey done</strong></h3>
  <br>
  <div class="row">
    <div class="col-md-4 col-sm-6 col-12">
      <div class="ourFeatureItem">
        <h5>SIGN UP</h5>
        <div class="icon">
          <img src="{{asset('frontend/image/3.What is survey lancer-01-01.png')}}" class="img-responsive" alt="Image">
        </div>
        <p>Sign up with your active email/phone number to get latest paid survey updates & tips to maximize your survey earnings.</p>
      </div>
    </div>
    <div class="col-md-4 col-sm-6 col-12">
      <div class="ourFeatureItem">
        <h5>TAKE SURVEYS</h5>
        <div class="icon">
          <img src="{{asset('frontend/image/4.How it works-01.png')}}" class="img-responsive" alt="Image">
        </div>
        <p>Match you to surveys, receive survey invitation and take participate in open survey as soon as you can.</p>
      </div>
    </div>
    <div class="col-md-4 col-sm-6 col-12">
      <div class="ourFeatureItem">
        <h5>EARN POINTS</h5>
        <div class="icon">
          <img src="{{asset('frontend/image/5.Latest News-01.png')}}" class="img-responsive" alt="Image">
        </div>
        <p>Complete your paid survey and earn your points.</p>
        <p>&nbsp;</p><p>&nbsp;</p>
      </div>
    </div>
  </div>
</div>

<div class="surveyCatagory secMarginBottom">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="survayTop text-center">
          <h6>SURVEY CATEGORIES</h6>
          <h3 style="color: #CE367F;"><strong>ALL CATEGORIES</strong></h3>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4 col-sm-6 col-12 surveyCatagoryItem">
        <a href="{{route('survey')}}" class="itemInner">
          <div class="surveyCatIcon">
            <div class="icon">
              <img src="{{asset('frontend/image/16.Social-01.png')}}" alt="img" class="img-fluid">
            </div>
            <h3 class="surveyCatTitle">TELECOM</h3>
          </div>
          <div class="surveyCatCount">
            <h4>{{$datas2[0]->total_active_campaign}}</h4>
          </div>
        </a>
      </div>
      <div class="col-md-4 col-sm-6 col-12 surveyCatagoryItem">
        <a href="{{route('survey')}}" class="itemInner">
          <div class="surveyCatIcon">
            <div class="icon">
              <img src="{{asset('frontend/image/11.Food-01.png')}}" alt="img" class="img-fluid">
            </div>
            <h3 class="surveyCatTitle">FOOD</h3>
          </div>
          <div class="surveyCatCount">
            <h4>{{$datas2[1]->total_active_campaign}}</h4>
          </div>
        </a>
      </div>
      <div class="col-md-4 col-sm-6 col-12 surveyCatagoryItem">
        <a href="{{route('survey')}}" class="itemInner">
          <div class="surveyCatIcon">
            <div class="icon">
              <img src="{{asset('frontend/image/12Sports.png')}}" alt="img" class="img-fluid">
            </div>
            <h3 class="surveyCatTitle">SPORTS</h3>
          </div>
          <div class="surveyCatCount">
            <h4>{{$datas2[2]->total_active_campaign}}</h4>
          </div>
        </a>
      </div>
      <div class="col-md-4 col-sm-6 col-12 surveyCatagoryItem">
        <a href="{{route('survey')}}" class="itemInner">
          <div class="surveyCatIcon">
            <div class="icon">
              <img src="{{asset('frontend/image/13.Lifestyle-01.png')}}" alt="img" class="img-fluid">
            </div>
            <h3 class="surveyCatTitle">LIFESTYLE</h3>
          </div>
          <div class="surveyCatCount">
            <h4>{{$datas2[3]->total_active_campaign}}</h4>
          </div>
        </a>
      </div>
      <div class="col-md-4 col-sm-6 col-12 surveyCatagoryItem">
        <a href="{{route('survey')}}" class="itemInner">
          <div class="surveyCatIcon">
            <div class="icon">
              <img src="{{asset('frontend/image/15.Health care-01.png')}}" alt="img" class="img-fluid">
            </div>
            <h3 class="surveyCatTitle">HEALTHCARE</h3>
          </div>
          <div class="surveyCatCount">
            <h4>0</h4>
          </div>
        </a>
      </div>
      <div class="col-md-4 col-sm-6 col-12 surveyCatagoryItem">
        <a href="{{route('survey')}}" class="itemInner">
          <div class="surveyCatIcon">
            <div class="icon">
              <img src="{{asset('frontend/image/18.Game-01.png')}}" alt="img" class="img-fluid">
            </div>
            <h3 class="surveyCatTitle">Entertainment</h3>
          </div>
          <div class="surveyCatCount">
            <h4>{{$datas2[5]->total_active_campaign}}</h4>
          </div>
        </a>
      </div>
    </div>
  </div>
</div>

<div class="container-fluid text-center surveyCatagory secMarginBottom">
  <button style="background-color: #CE367F;color: #ffffff;margin-top: -100px;" type="button" class="btn">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>More</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</button>
</div>



<div class="container-fluid mostTrending">
  <h6 class=" text-center">Survey List</h6>
  <h3 class=" text-center" style="color: #CE367F;"><strong>Most Trending Survey</strong></h3>
  <br>
  <div class="SurveyResultSliderWrap">
    <div class="SurveyResultSlider row">


                        @foreach($result_slider as $data)
      <div class="col-12">
            @if(Session::get('hasLogin')== 'Yes')
            <a style="text-decoration: none;" href="/ParticipateAdd_Assign/{{$data->campaign_id}}">

            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
            @php
            $campaign_id=$data->campaign_id;

            @endphp
            <a style="text-decoration: none;" href='{{url("visitor/$campaign_id")}}'>
            @endif

          <div class="sliderItem">
            <img src="http://cms.surveylancer.com/{{$data->campaign_image}}" class="img-fluid tendingSliderImg" alt="Image">

            <div style="color: #000000;" class="sliderText">
              <!-- <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span> </h5> -->
              <h4>{{$data->campaign_title}}</h4>
              <p>Start: {{$data->campaign_start_date}}<br>End: {{$data->campaign_end_date}}<span class="float-right rightText"> {{$data->campaign_target_user}} </span></p>
            </div>
          </div>
        </a>
      </div>
      @endforeach


    </div>
  </div>
</div>

<br><br>
<div class="container text-center">
  <div class="row">

    <div class="col-sm-6">
      <div class="">
        <img style="float:left;width: 100%;" src="{{asset('frontend/image/8.Freelancer Illustration-01.png')}}">
      </div>
    </div>

    <div class="col-sm-6">
      <div>
        <div style="">
          <br><br><br><br><br><br>
          <p style="text-align: left;">OPEN FREELNCER ACCOUNT</p>
          <h4 style="color: #CE367F;text-align: left;"><strong>Want to make money<br>while staying at home?</strong></h4>

          <p style="text-align: left;">You can work from your home or office computer. You can do it in your pajamas. You can take your portable computer with you and do it anywhere, at home, at a restaurant, anywhere. Anyone can earn Talk Time, Data Pack etc and it’s fun!<br><br>Want to earn today?</p>

          <a style="text-decoration: none;color: #ffffff;" href="{{route('surveyer_signUp')}}">
            <button type="button" class="btn" style="float:left;border:2px solid #CE367F;">FREELANCER REGISTER</button>
          </a>
        </div>

      </div>
    </div>
  </div>
</div>



<br>
<div class="container text-center">
  <div class="row">

    <div class="col-sm-6">

      <div style="">
        <br><br><br><br><br>

        <p style="text-align: left;">OPEN CLIENT ACCOUNT</p>
        <h4 style="color: #CE367F;text-align: left;"><strong>Know your customer<br>Boost your business!</strong></h4>

        <p style="text-align: left;">Grow your business with a Customer  Satisfaction Survey. Understand your target market with a Market Research Survey. With our large number of surveyors you can have actual data of what your customers really want from your product.<br><br>Know where to focus!</p>

        <button type="button" class="btn" style="float:left;border:2px solid #CE367F;">CLIENT REGISTER</button>

      </div>

    </div>

    <div class="col-sm-6">
      <div class="">
        <img style="float:right;width: 100%;" src="{{asset('frontend/image/9.Client Illustration-01.png')}}">
      </div>
    </div>
  </div>
</div>


<br><br>
<div class="container text-center ourClientWrap">
  <h6>TESTEMONIALS</h6>
  <h3 style="color: #CE367F;"><strong>What Our's Users Say!</strong></h3>
  <br>

  <div class="row ourClientSliderWrap">
    <div class="col-12">
      <div class="clientImgSlider">
        <div class="sliderItem">
          <div class="imgBox"><img src="{{asset('frontend/image/me.jpg')}}" alt=""></div>
        </div>
        <div class="sliderItem">
          <div class="imgBox"><img src="{{asset('frontend/image/me01.jpg')}}" alt=""></div>
        </div>
        <div class="sliderItem">
          <div class="imgBox"><img src="{{asset('frontend/image/me02.jpg')}}" alt=""></div>
        </div>
        <div class="sliderItem">
          <div class="imgBox"><img src="{{asset('frontend/image/me01.jpg')}}" alt=""></div>
        </div>
      </div>
      <div class="clientTextSlider">
        <div class="sliderItem">
          <div class="sliderText">
            <p class="testimonial">&nbsp;In marketing, things are moving so fast that we need a tool to be up to date with the market. And I found Survey Lancer is the best platform to analyze market data and turn the data into important information so that we can understand the market and satisfy our customers. Thank you Survey Lancer.</p>
            <h5 class="name">Rifat Hasan</h5>
            <p class="type">Freelancer</p>
          </div>
        </div>
        <div class="sliderItem">
          <div class="sliderText">
            <p class="testimonial">Phasellus vitae suscipit justo. Mauris pharetra feugiat ante id lacinia. Etiam faucibus mauris id tempor egestas. Duis luctus turpis at accumsan tincidunt. Phasellus risus risus, volutpat vel tellus ac, tincidunt fringilla massa. Etiam hendrerit dolor eget rutrum.</p>
            <h5 class="name">Michael Holz</h5>
            <p class="type">Freelancer</p>
          </div>
        </div>
        <div class="sliderItem">
          <div class="sliderText">
            <p class="testimonial">Phasellus vitae suscipit justo. Mauris pharetra feugiat ante id lacinia. Etiam faucibus mauris id tempor egestas. Duis luctus turpis at accumsan tincidunt. Phasellus risus risus, volutpat vel tellus ac, tincidunt fringilla massa. Etiam hendrerit dolor eget rutrum.</p>
            <h5 class="name">Michael Holz</h5>
            <p class="type">Freelancer</p>
          </div>
        </div>
        <div class="sliderItem">
          <div class="sliderText">
            <p class="testimonial">Phasellus vitae suscipit justo. Mauris pharetra feugiat ante id lacinia. Etiam faucibus mauris id tempor egestas. Duis luctus turpis at accumsan tincidunt. Phasellus risus risus, volutpat vel tellus ac, tincidunt fringilla massa. Etiam hendrerit dolor eget rutrum.</p>
            <h5 class="name">Michael Holz</h5>
            <p class="type">Freelancer</p>
          </div>
        </div>
      </div>
    </div>
  </div>


</div>


<div class="container text-center">
  <div class="row">
    <div class="col-sm-3">
      <img src="{{asset('frontend/image/bata.png')}}" class="img-responsive" style="width:100%;" alt="Image">
    </div>
    <div class="col-sm-3">
      <img src="{{asset('frontend/image/brac.png')}}" class="img-responsive" style="width:100%;" alt="Image">
    </div>
    <div class="col-sm-3">
      <img src="{{asset('frontend/image/nescafe.png')}}" class="img-responsive" style="width:100%" alt="Image">
    </div>
    <div class="col-sm-3">
      <img src="{{asset('frontend/image/samsung.png')}}" class="img-responsive" style="width:100%" alt="Image">
    </div>
  </div>
</div>


<br><br><br><br>
<div class="container-fluid seeTrending">
  <h6 class=" text-center">NEWS</h6>
  <h3 class=" text-center" style="color: #CE367F;"><strong>See Trending Survey News!</strong></h3>
  <br>
  <div class="SurveyResultSliderWrap">
    <div class="SurveyResultSlider row">

    @foreach($result_news as $data)
      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveynewsdetails')}}">
          <div class="sliderItem" style="box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.3);">
            <h5 style="color: #CE367F;">{{$data->author}}</h5>
            <img src="http://cms.surveylancer.com/{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText" style="padding: 0 0px;">
              <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;margin-top: -10px;">{{$data->news_date}}</h6>
              <h4 style="font-family: Helvetica Neue,Helvetica,Arial,sans-serif;"><b>{{$data->news_title}}</b></h4>
              <p>{{str_limit($data->news_details, 80)}}</p>
            </div>
          </div>
        </a>
      </div>
    @endforeach
                              

    </div>
  </div>
</div>


@endsection
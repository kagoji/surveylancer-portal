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
        <h3 style="color: #CE367F;text-align: left;"><strong>Best Survey<br>Site of Bangladesh</strong></h3>

        <p style="text-align: left;color: #CE367F;">A field of applied statistics of human research surveys, survey methodology studies the sampling of individual units from a population.</p>

        <span>Survey Accuricy</span><span class="float-right">40%</span>
        <div class="progress" style="margin-bottom: 12px;">
          <div class="progress-bar bg-warning" style="width:40%"></div>
        </div>

        <span>Team Work</span><span class="float-right">90%</span>
        <div class="progress" style="margin-bottom: 12px;">
          <div class="progress-bar bg-warning" style="width:90%"></div>
        </div>

        <span>Realistic Data</span><span class="float-right">80%</span>
        <div class="progress">
          <div class="progress-bar bg-warning" style="width:80%"></div>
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
        <h5>What is <br> Survey Lancer?</h5>
        <div class="icon">
          <img src="{{asset('frontend/image/3.What is survey lancer-01-01.png')}}" class="img-responsive" alt="Image">
        </div>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
      <div class="ourFeatureItem">
        <h5>What is <br> Survey Lancer?</h5>
        <div class="icon">
          <img src="{{asset('frontend/image/3.What is survey lancer-01-01.png')}}" class="img-responsive" alt="Image">
        </div>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
      <div class="ourFeatureItem">
        <h5>What is <br> Survey Lancer?</h5>
        <div class="icon">
          <img src="{{asset('frontend/image/3.What is survey lancer-01-01.png')}}" class="img-responsive" alt="Image">
        </div>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
      </div>
    </div>
    <div class="col-md-3 col-sm-6 col-12">
      <div class="ourFeatureItem">
        <h5>What is <br> Survey Lancer?</h5>
        <div class="icon">
          <img src="{{asset('frontend/image/3.What is survey lancer-01-01.png')}}" class="img-responsive" alt="Image">
        </div>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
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

<div class="container-fluid teamWrap">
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
              <img src="{{asset('frontend/image/11.Food-01.png')}}" alt="img" class="img-fluid">
            </div>
            <h3 class="surveyCatTitle">FOOD</h3>
          </div>
          <div class="surveyCatCount">
            <h4>2</h4>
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
            <h4>0</h4>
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
            <h4>0</h4>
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
              <img src="{{asset('frontend/image/16.Social-01.png')}}" alt="img" class="img-fluid">
            </div>
            <h3 class="surveyCatTitle">TELECOM</h3>
          </div>
          <div class="surveyCatCount">
            <h4>1</h4>
          </div>
        </a>
      </div>
      <div class="col-md-4 col-sm-6 col-12 surveyCatagoryItem">
        <a href="{{route('survey')}}" class="itemInner">
          <div class="surveyCatIcon">
            <div class="icon">
              <img src="{{asset('frontend/image/18.Game-01.png')}}" alt="img" class="img-fluid">
            </div>
            <h3 class="surveyCatTitle">GAMES</h3>
          </div>
          <div class="surveyCatCount">
            <h4>0</h4>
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

      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveynewsdetails')}}">
          <div class="sliderItem">
            <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText">
              <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span> </h5>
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
              <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span> </h5>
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
              <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span> </h5>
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
              <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span> </h5>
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
              <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span> </h5>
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
              <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span> </h5>
              <h4>Messi vs Rondado?</h4>
              <p>Duration: 24 - 30 February<span class="float-right rightText"> 500 </span></p>
            </div>
          </div>
        </a>
      </div>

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
          <h4 style="color: #CE367F;text-align: left;"><strong>Do You Want To Make Free Money<br>Become a Freelancer!</strong></h4>

          <p style="text-align: left;">A field of applied statistics of human research surveys, survey methodology studies the sampling of individual units from a population and associated techniques of survey data collection, such as questionnaire construction and methods for improving the number and accuracy of responses to surveys.</p>
          <h6>&nbsp;</h6>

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
        <h4 style="color: #CE367F;text-align: left;"><strong>Are You Want To Boost Your<br>Business By Actual Data!</strong></h4>

        <p style="text-align: left;">A field of applied statistics of human research surveys, survey methodology studies the sampling of individual units from a population and associated techniques of survey data collection, such as questionnaire construction and methods for improving the number and accuracy of responses to surveys.</p>
        <h6>&nbsp;</h6>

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
  <h3 class=" text-center" style="color: #CE367F;"><strong>See Trending Survey Result!</strong></h3>
  <br>
  <div class="SurveyResultSliderWrap">
    <div class="SurveyResultSlider row">

      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveynewsdetails')}}">
          <div class="sliderItem">
            <img src="{{asset('frontend/image/cha.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText">
              <h5><span style="color: #CE367F;text-transform: capitalize; ">FOOD</span> <span class="float-right rightText"> 400 </span> </h5>
              <h4>Best in Tea or Coffee?</h4>
              <p>Tea - <sapn style="color: #FFB925;">45%</sapn> and Coffee - <span style="color: #FFB925;">55%</span></p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveynewsdetails')}}">
          <div class="sliderItem">
            <img src="{{asset('frontend/image/cha.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText">
              <h5><span style="color: #CE367F;text-transform: capitalize; ">FOOD</span> <span class="float-right rightText"> 500 </span> </h5>
              <h4>Best in Tea or Coffee?</h4>
              <p>Tea - <sapn style="color: #FFB925;">45%</sapn> and Coffee - <span style="color: #FFB925;">55%</span></p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveynewsdetails')}}">
          <div class="sliderItem">
            <img src="{{asset('frontend/image/cha.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText">
              <h5><span style="color: #CE367F;text-transform: capitalize; ">FOOD</span> <span class="float-right rightText"> 500 </span> </h5>
              <h4>Best in Tea or Coffee?</h4>
              <p>Tea - <sapn style="color: #FFB925;">45%</sapn> and Coffee - <span style="color: #FFB925;">55%</span></p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveynewsdetails')}}">
          <div class="sliderItem">
            <img src="{{asset('frontend/image/cha.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText">
              <h5><span style="color: #CE367F;text-transform: capitalize; ">FOOD</span> <span class="float-right rightText"> 500 </span> </h5>
              <h4>Best in Tea or Coffee?</h4>
              <p>Tea - <sapn style="color: #FFB925;">45%</sapn> and Coffee - <span style="color: #FFB925;">55%</span></p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveynewsdetails')}}">
          <div class="sliderItem">
            <img src="{{asset('frontend/image/cha.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText">
              <h5><span style="color: #CE367F;text-transform: capitalize; ">FOOD</span> <span class="float-right rightText"> 500 </span> </h5>
              <h4>Best in Tea or Coffee?</h4>
              <p>Tea - <sapn style="color: #FFB925;">45%</sapn> and Coffee - <span style="color: #FFB925;">55%</span></p>
            </div>
          </div>
        </a>
      </div>

      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href="{{route('surveynewsdetails')}}">
          <div class="sliderItem">
            <img src="{{asset('frontend/image/cha.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText">
              <h5><span style="color: #CE367F;text-transform: capitalize; ">FOOD</span> <span class="float-right rightText"> 500 </span> </h5>
              <h4>Best in Tea or Coffee?</h4>
              <p>Tea - <sapn style="color: #FFB925;">45%</sapn> and Coffee - <span style="color: #FFB925;">55%</span></p>
            </div>
          </div>
        </a>
      </div>

    </div>
  </div>
</div>


@endsection
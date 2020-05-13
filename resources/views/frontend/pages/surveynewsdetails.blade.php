@extends('frontend.layouts.SurveyApp')
@section('title', 'News Details')
@section('content')
<!-- Page Content -->


<div style="margin-top: -50px;position: relative;border-radius: 8px;" class="container text-left ourFeatures secMarginBottom bg-white">
  <div class="row">
      <div class="col-sm-8">
        <br>
        <h5 style="margin-left: 20px;">SPORTS</h5>
        <h1 style="color: #CE367F;margin-left: 20px;">Who is the best players?</h1>
        <br><br>
      </div>
      <div class="col-sm-4">
        <div class="text-right">
          <br><br>
          <h4><span>Survey Points&nbsp;&nbsp;</span> <span style="color: #CE367F;" class="float-right surveydetails_coin"> 600&nbsp;&nbsp;</span> </h4>
        </div>
      </div>
  </div>
</div>



<div style="margin-top: -50px;" class="container text-right">
  <div class="row">
      <div class="col-sm-12">
      <i style="color: #666666" class="fa fa-calendar" aria-hidden="true"></i>&nbsp;Start Date: Sat, 12 May 2020&nbsp;&nbsp;&nbsp;<i style="color: #666666" class="fa fa-calendar" aria-hidden="true"></i>&nbsp;End Date: Mon, 22 May 2020
      </div>
  </div>
</div>

<br>
<div style="" class="container text-left ourFeatures secMarginBottom">
  <div class="row">
      <div class="col-sm-12">
        <br>
        <h2 style="">People's Vote</h2>
      </div>
  </div>
  <br>
  <div class="row">
      <div class="col-sm-3">
        <div style="width: 99%;height: 135px;border-radius: 10px;" class="bg-white text-center">
          <br><br>
        <h2 style="">Messi: <strong style="color: #FFB925;">40%</strong></h2>
        </div>
      </div>
      <div class="col-sm-3">
        <div style="width: 99%;height: 135px;border-radius: 10px;" class="bg-white text-center">
          <br><br>
        <h2 style="">Ronaldo: <strong style="color: #FFB925;">10%</strong></h2>
        </div>
      </div>
      <div class="col-sm-3">
        <div style="width: 99%;height: 135px;border-radius: 10px;" class="bg-white text-center">
          <br><br>
        <h2 style="">Pale: <strong style="color: #FFB925;">30%</strong></h2>
        </div>
      </div>
      <div class="col-sm-3">
        <div style="width: 99%;height: 135px;border-radius: 10px;" class="bg-white text-center">
          <br><br>
        <h2 style="">Maradona: <strong style="color: #FFB925;">20%</strong></h2>
        </div>
      </div>
  </div>
</div>
<div style="" class="container text-left ourFeatures secMarginBottom">
  <div class="row">
      <div class="col-sm-12">
        <br>
        <h4 style="">About The Survey</h4>
        <p style="color: #666666;">Surveying your customers provides you with a wealth of information about how your diners feel about your menu, food, customer service and overall restaurant vibe. You can use survey information to fine tune and to market your restaurant to new customers.Surveying your customers provides you with a wealth of information about how your diners feel about your menu, food, customer service and overall restaurant vibe. You can use survey information to fine tune and to market your restaurant to new customers.</p>
        <br>
        <p style="color: #666666;">
          Health Survey. Public health surveillance is defined as the ongoing systematic collection, analysis, and interpretation of health data, necessary for the design, implementation, and evaluation of public health prevention programs (German et al., 2001)
        </p>
      </div>
      <div class="col-sm-12 text-center">
        <br>
        <a href="{{route('surveyquestion')}}" style="border:2px solid #FFB925;color: #000000;padding: 20px;width: 300px;" type="button" class="btn btn-lg">Want&nbsp;To&nbsp;Share&nbsp;Your&nbsp;Opinion!</a>
        <br><br><br>
        <a href="{{route('surveyquestion')}}" style="background-color: #CE367F;color: #ffffff;padding: 20px;width: 300px;" type="button" class="btn btn-lg">Take&nbsp;The&nbsp;Survey</a>
      </div>
      
  </div>
</div>

<br>
<div class="container-fluid seeTrending">
  <h6 class=" text-center">SURVEY LIST</h6>
  <h3 class=" text-center" style="color: #CE367F;"><strong>Most Tendering Surveys</strong></h3>
  <br>
  <div class="SurveyResultSliderWrap">
    <div class="SurveyResultSlider row">

      <div class="col-12">
        <div class="sliderItem">
          <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

          <div class="sliderText">
            <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span> <span class="float-right rightText"> 500 </span> </h5>
            <h4>Messi vs Rondado?</h4>
            <p>Messi - <sapn style="color: #FFB925;">45%</sapn> and ronaldo - <span style="color: #FFB925;">55%</span></p>
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="sliderItem">
          <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

          <div class="sliderText">
            <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span> <span class="float-right rightText"> 500 </span> </h5>
            <h4>Messi vs Rondado?</h4>
            <p>Messi - <sapn style="color: #FFB925;">45%</sapn> and ronaldo - <span style="color: #FFB925;">55%</span></p>
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="sliderItem">
          <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

          <div class="sliderText">
            <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span> <span class="float-right rightText"> 500 </span> </h5>
            <h4>Messi vs Rondado?</h4>
            <p>Messi - <sapn style="color: #FFB925;">45%</sapn> and ronaldo - <span style="color: #FFB925;">55%</span></p>
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="sliderItem">
          <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

          <div class="sliderText">
            <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span> <span class="float-right rightText"> 500 </span> </h5>
            <h4>Messi vs Rondado?</h4>
            <p>Messi - <sapn style="color: #FFB925;">45%</sapn> and ronaldo - <span style="color: #FFB925;">55%</span></p>
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="sliderItem">
          <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

          <div class="sliderText">
            <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span> <span class="float-right rightText"> 500 </span> </h5>
            <h4>Messi vs Rondado?</h4>
            <p>Messi - <sapn style="color: #FFB925;">45%</sapn> and ronaldo - <span style="color: #FFB925;">55%</span></p>
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="sliderItem">
          <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

          <div class="sliderText">
            <h5><span style="color: #CE367F;text-transform: capitalize; ">SPORTS</span> <span class="float-right rightText"> 500 </span> </h5>
            <h4>Messi vs Rondado?</h4>
            <p>Messi - <sapn style="color: #FFB925;">45%</sapn> and ronaldo - <span style="color: #FFB925;">55%</span></p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>




@endsection
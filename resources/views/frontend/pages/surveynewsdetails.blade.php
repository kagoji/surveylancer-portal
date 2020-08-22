@extends('frontend.layouts.CommonApp')
@section('title', 'News Details')
@section('content')
<!-- Page Content -->
@php
$ids=$id;
@endphp

@foreach($result_news as $newses)

@if($newses->id==$ids)
<div style="margin-top: -50px;position: relative;border-radius: 8px;" class="container text-left ourFeatures secMarginBottom bg-white">
  <div class="row">
      <div class="col-sm-8">
        <br>
        <h5 style="margin-left: 20px;">{{$newses->news_type}}</h5>
        <h1 style="color: #CE367F;margin-left: 20px;">{{$newses->news_title}}</h1>
        <br><br>
      </div>
      <div class="col-sm-4">
        <div class="text-right">
          <br><br>
          <!-- <h4><span>Survey Points&nbsp;&nbsp;</span> <span style="color: #CE367F;" class="float-right surveydetails_coin"> 400&nbsp;&nbsp;</span> </h4> -->
        </div>
      </div>
  </div>
</div>



<div style="margin-top: -60px;" class="container text-right">

  <div class="row">
      <div class="col-12">
          @if($errors->count() > 0 )
              <div class="alert alert-danger">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                  <h6>The following errors have occurred:</h6>
                  <ul>
                      @foreach( $errors->all() as $message )
                          <li>{{ $message }}</li>
                      @endforeach
                  </ul>
              </div>
          @endif

          @if(Session::has('message'))
              <div class="alert alert-success" role="alert">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                  {{ Session::get('message') }}
              </div>
          @endif
          
          @if(Session::has('success'))
              <div class="alert alert-success" role="alert">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                  {{ Session::get('success') }}
              </div>
          @endif

          @if(Session::has('errormessage'))
              <div class="alert alert-danger" role="alert">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                  {{ Session::get('errormessage') }}
              </div>
          @endif

      </div>
  </div>
        
  <div class="row">
      <div class="col-sm-12">
      <i style="color: #666666" class="fa fa-calendar" aria-hidden="true"></i>&nbsp;News Date: {{$newses->news_date}}</i>
      </div>
  </div>
</div>

<!-- <br>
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
        <h2 style="">Tea: <strong style="color: #FFB925;">40%</strong></h2>
        </div>
      </div>
      <div class="col-sm-3">
        <div style="width: 99%;height: 135px;border-radius: 10px;" class="bg-white text-center">
          <br><br>
        <h2 style="">Coffee: <strong style="color: #FFB925;">10%</strong></h2>
        </div>
      </div>
      <div class="col-sm-3">
        <div style="width: 99%;height: 135px;border-radius: 10px;" class="bg-white text-center">
          <br><br>
        <h2 style="">Coke: <strong style="color: #FFB925;">30%</strong></h2>
        </div>
      </div>
      <div class="col-sm-3">
        <div style="width: 99%;height: 135px;border-radius: 10px;" class="bg-white text-center">
          <br><br>
        <h2 style="">Sour: <strong style="color: #FFB925;">20%</strong></h2>
        </div>
      </div>
  </div>
</div> -->

<br>
<div style="" class="container text-left ourFeatures secMarginBottom">
  <div class="row">
      <div class="col-sm-12">
        <br>
        <h4 style="">About The Survey</h4>
        <p style="color: #666666;">{{$newses->news_details}}</p>
        <br>
        
      </div>
      <div class="col-sm-12 text-center">
        <br>
        <a href="{{route('survey')}}" style="background-color: #ffae00; border:2px solid #FFB925;color: #000000;padding: 20px;width: 300px;" type="button" class="btn btn-lg">Want&nbsp;To&nbsp;Share&nbsp;Your&nbsp;Opinion!</a>
        <br>
      </div>
      
  </div>
</div>

<br>
<!-- <div class="container-fluid seeTrending">
  <h6 class=" text-center">SURVEY NEWS</h6>
  <h3 class=" text-center" style="color: #CE367F;"><strong>Most Tendering Survey News</strong></h3>
  <br>
  <div class="SurveyResultSliderWrap">
    <div class="SurveyResultSlider row">
@php
for($i=0;$i<4;$i++){
@endphp
      <div class="col-12">
        <div class="sliderItem" style="box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.3);">
          <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">

          <div class="sliderText" style="padding: 0 0px;">
            <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;margin-top: 0px;">JUNE 16, 2020</h6>
            <h4 style="font-family: Helvetica Neue,Helvetica,Arial,sans-serif;color: #000000;">Gender in Recruitment Messaging</h4>
            <p style="color: #000000;">Amidst declining response rates, low-cost methods to decrease reduce …</p>
          </div>
        </div>
      </div>
@php
}
@endphp

    </div>
  </div> -->
@endif
@endforeach

<div class="container-fluid seeTrending">
  <h6 class=" text-center">NEWS</h6>
  <h3 class=" text-center" style="color: #CE367F;"><strong>See Trending Survey News!</strong></h3>
  <br>
  <div class="SurveyResultSliderWrap">
    <div class="SurveyResultSlider row">

    @foreach($result_news as $data)
      @if($data->id != $ids)
      <div class="col-12">
        <a style="text-decoration: none;color: #000000;" href='{{url("surveynewsdetails/$data->id")}}'>
          <div class="sliderItem" style="box-shadow: 0px 0px 0px 0px rgba(0, 0, 0, 0.3);">
            <h5 style="color: #CE367F;"><b>{{$data->author}}</b></h5>
            <img src="http://cms.surveylancer.com/{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">

            <div class="sliderText" style="padding: 0 0px;">
              <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;margin-top: -10px;">{{$data->news_date}}</h6>
              <h2 style="font-family: Helvetica Neue,Helvetica,Arial,sans-serif;margin-top: 25px;"><b>{{$data->news_title}}</b></h2>
              <p style="margin-top: -3px;">{{str_limit($data->news_details, 80)}}</p>
            </div>
          </div>
        </a>
      </div>
      @endif
    @endforeach
                              

    </div>
  </div>
</div>



@endsection
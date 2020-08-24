@extends('frontend.layouts.CommonApp')
@section('title', 'News Details')
@section('content')
<!-- Page Content -->
@php
$ids=$id;
@endphp

@foreach($result_news as $newses)

@if($newses->id==$ids)

<div class="newwssPageTop">

  <div style="margin-top: -50px;position: relative;border-radius: 8px;" class="container text-left ourFeatures secMarginBottom bg-white">
    <div class="row">
      <div class="col-sm-12">
        <div class="nTopBody">
        <h5>{{$newses->news_type}}</h5>
        <h1>{{$newses->news_title}}</h1>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="newsDetailsMainConten">

  <div class="container text-left ourFeatures secMarginBottom">
    <div class="row">
      <div class="col-sm-12">
        <h4 class="newsDetailsTitle">About The Survey <span class="float-right newsDate"><i class="fas fa-calendar-alt"></i> News Date: {{$newses->news_date}}</span> </h4>
        <p class="newsDetailsPara">{!! $newses->news_details !!}</p>
        <br>

      </div>
      <div class="col-sm-12 text-center">
        <br>
        <a href="{{route('survey')}}"  class="btn btn-lg WantToShareYourOpinion">Want To Share Your Opinion!</a>
        <br>
      </div>
    </div>
  </div>

</div>

<br>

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
              <h2 style="font-family: Helvetica Neue,Helvetica,Arial,sans-serif;margin-top: 25px;"><b>{{str_limit($data->news_title, 20)}}</b></h2>
              <!-- <p style="margin-top: -3px;">{{str_limit($data->news_details, 80)}}</p> -->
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
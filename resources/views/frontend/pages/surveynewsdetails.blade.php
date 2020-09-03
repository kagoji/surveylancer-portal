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




<div class="surveyNwesSliderWrap">
  <div class="container-fluid seeTrending">
    <h6 class="text-center mstt">NEWS</h6>
    <h3 class="text-center mst"><strong>See Trending Survey Result</strong></h3>
    <br>
    <div class="SurveyResultSliderWrap">
      <div class="SurveyResultSlider row">
        @foreach($result_news as $data)
          @if($data->id != $ids)
            <div class="col-12 sliderSingleItem">
              <a class="sliderSingleItemInner" href='{{url("surveynewsdetails/$data->id")}}'>
                <div class="sliderItem">
                  <div class="sliderImg">
                    <img src="http://cms.surveylancer.com/{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">
                  </div>
                  <div class="sliderText">
                    <h6 class="catName"><span>{{ucfirst($data->news_type)}}</span><span class="float-right date">{{$data->news_date}}</span></h6>
                    <h4 class="catMainTitle">{{($data->news_title)}}</h4>
                  </div>
                </div>
              </a>
            </div>
          @endif
        @endforeach
      </div>
    </div>
  </div>
</div>


@endsection
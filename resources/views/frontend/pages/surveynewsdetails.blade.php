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
        <!-- <a href="{{route('survey')}}"  class="btn btn-lg WantToShareYourOpinion">Want To Share Your Opinion!</a> -->







        <style type="text/css">
          
          #share-buttons img {
            width: 35px;
            padding: 5px;
            border: 0;
            box-shadow: 0;
            display: inline;
          }


         
        </style>

<!-- I got these buttons from simplesharebuttons.com -->
<div id="share-buttons">
    
    <!-- Buffer -->
    <!-- <a href="https://bufferapp.com/add?url=http://surveylancer.com&amp;text=Simple Share Buttons" target="_blank">
        <img src="https://simplesharebuttons.com/images/somacro/buffer.png" alt="Buffer" />
    </a>
 -->    
    <!-- Digg -->
    <!-- <a href="http://www.digg.com/submit?url=http://surveylancer.com" target="_blank">
        <img src="https://simplesharebuttons.com/images/somacro/diggit.png" alt="Digg" />
    </a>
 -->
 Share on <img src="{{asset('frontend/image/shaIcon.png')}}" style="width: 3%;">&nbsp;    
    
 
    <!-- Facebook -->
    <a href="http://www.facebook.com/sharer.php?u=https://surveylancer.com" target="_blank">
        <img src="https://simplesharebuttons.com/images/somacro/facebook.png" alt="Facebook" />
    </a>

    <!-- Twitter -->
    <a href="https://twitter.com/share?url=https://surveylancer.com&amp;text=Simple%20Share%20Buttons&amp;hashtags=surveylancer" target="_blank">
        <img src="https://simplesharebuttons.com/images/somacro/twitter.png" alt="Twitter" />
    </a>

    <!-- LinkedIn -->
    <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url=https://surveylancer.com" target="_blank">
        <img src="https://simplesharebuttons.com/images/somacro/linkedin.png" alt="LinkedIn" />
    </a>

    <!-- Email -->
    <a href="mailto:?Subject=Simple Share Buttons&amp;Body=I%20saw%20this%20and%20thought%20of%20you!%20 https://surveylancer.com">
        <img src="https://simplesharebuttons.com/images/somacro/email.png" alt="Email" />
    </a>

    

    
    <!-- Google+ -->
    <!-- <a href="https://plus.google.com/share?url=http://surveylancer.com" target="_blank">
        <img src="https://simplesharebuttons.com/images/somacro/google.png" alt="Google" />
    </a> -->
    
        
    <!-- Pinterest -->
    <!-- <a href="javascript:void((function()%7Bvar%20e=document.createElement('script');e.setAttribute('type','text/javascript');e.setAttribute('charset','UTF-8');e.setAttribute('src','http://assets.pinterest.com/js/pinmarklet.js?r='+Math.random()*99999999);document.body.appendChild(e)%7D)());">
        <img src="https://simplesharebuttons.com/images/somacro/pinterest.png" alt="Pinterest" />
    </a>
 -->    
    <!-- Print -->
    <!-- <a href="javascript:;" onclick="window.print()">
        <img src="https://simplesharebuttons.com/images/somacro/print.png" alt="Print" />
    </a> -->
    
    <!-- Reddit -->
    <!-- <a href="http://reddit.com/submit?url=http://surveylancer.com&amp;title=Simple Share Buttons" target="_blank">
        <img src="https://simplesharebuttons.com/images/somacro/reddit.png" alt="Reddit" />
    </a> -->
    
    <!-- StumbleUpon-->
    <!-- <a href="http://www.stumbleupon.com/submit?url=http://surveylancer.com&amp;title=Simple Share Buttons" target="_blank">
        <img src="https://simplesharebuttons.com/images/somacro/stumbleupon.png" alt="StumbleUpon" />
    </a> -->
    
    <!-- Tumblr-->
    <!-- <a href="http://www.tumblr.com/share/link?url=http://surveylancer.com&amp;title=Simple Share Buttons" target="_blank">
        <img src="https://simplesharebuttons.com/images/somacro/tumblr.png" alt="Tumblr" />
    </a> -->
     

    
    <!-- VK -->
    <!-- <a href="http://vkontakte.ru/share.php?url=https://surveylancer.com" target="_blank">
        <img src="https://simplesharebuttons.com/images/somacro/vk.png" alt="VK" />
    </a> -->
    
    <!-- Yummly -->
    <!-- <a href="http://www.yummly.com/urb/verify?url=https://surveylancer.com&amp;title=Simple Share Buttons" target="_blank">
        <img src="https://simplesharebuttons.com/images/somacro/yummly.png" alt="Yummly" />
    </a> -->

</div>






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
                    <img src="https://cms.surveylancer.com/{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">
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
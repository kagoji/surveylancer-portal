@extends('frontend.layouts.CommonApp')
@section('title', 'News Details')
@section('content')
<!-- Page Content -->


<div class="newwssPageTop">

  <div style="margin-top: -50px;position: relative;border-radius: 8px;" class="container text-left ourFeatures secMarginBottom bg-white">
    <div class="row">
      <div class="col-sm-12">
        <div class="nTopBody">
        <h5>{{$news_info->news_type}}</h5>
        <h1>{{$news_info->news_title}}</h1>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="newsDetailsMainConten">

  <div class="container text-left ourFeatures secMarginBottom">
    <div class="row">
      <div class="col-sm-12">
        <h4 class="newsDetailsTitle">About The Survey <span class="float-right newsDate"><i class="fas fa-calendar-alt"></i> News Date: {{$news_info->news_date}}</span> </h4>
        <p class="newsDetailsPara">{!! $news_info->news_details !!}</p>
        <br>

      </div>
      <div class="col-sm-12 text-center">
        <br>

        <style type="text/css">
          .thumbnail__wrap a {
              display: inline-block;
              vertical-align: baseline;
              text-decoration: none;
          }
          .thumbnail__wrap a img{
              width: 100%;
          }
          #share-buttons img {
            width: 35px;
            padding: 5px;
            border: 0;
            box-shadow: 0;
            display: inline;
          }
          .newwssPageTop {
              padding: 0 15px;
          }
          @media(max-width:575px){
            .newwssPageTop .secMarginBottom .nTopBody h1 {
                font-size: 26px;
            }
          }
         
        </style>

<!-- I got these buttons from simplesharebuttons.com -->
{{-- <div id="share-buttons">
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

</div> --}}






        <br>
      </div>
    </div>
  </div>

</div>
<br>





<div class="surveyNwesSliderWrap">
  <div class="container-fluid seeTrending">
    <h6 class="text-center mstt">NEWS</h6>
    <h3 class="text-center mst"><strong>See Trending Survey Result</strong></h3>
    <br>
    <div class="SurveyResultSliderWrap">
      <div class="SurveyResultSlider row">
        @if(isset($result_news['news_info'])&& count($result_news['news_info']))
              @foreach($result_news['news_info'] as $data)
                  @if(isset($data->id)&&($data->id != $news_info->id))
                      <div class="col-12 sliderSingleItem">
                          <a class="sliderSingleItemInner" href='{{url("/survey-news-details/$data->id")}}'>
                              <div class="sliderItem">
                                  <div class="sliderImg">
                                      <img src="{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">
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
        @endif
      </div>
    </div>
  </div>
</div>


@endsection
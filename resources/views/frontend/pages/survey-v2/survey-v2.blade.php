@extends('frontend.layouts.SurveyApp1')
@section('title', 'Survey')


@section('content')
<!-- Page Content -->

@php
$camp_id_ano=0;
$campaign_id_maz=1;
@endphp


@section('css')

<!-- custom style -->
<link rel="stylesheet" href="{{asset('frontend/css/responsive.css')}}">

<style>
  /*===========================
  *** PROTFOLIO AREA START ***
  =============================*/
  #protfolio {
    padding: 80px 0 0;
  }
  .secMarginBottom {
    margin-bottom: 20px;
  }
  /* #portfolio {
    padding: 50px 0 80px;
    width: 100%;
  } */

  .port-item {
    position: relative;
    overflow: hidden;
    -webkit-transition: all linear .1s;
    -o-transition: all linear .1s;
    transition: all linear .1s;
    border: 1px solid #ddd;
  }

  .port-item img {
    -webkit-transition: all linear .3s;
    -o-transition: all linear .3s;
    transition: all linear .3s;
    height: 260px;
    width: 100%;
    object-fit: cover;
  }

  .port-item:hover img {
    -webkit-transform: scale(1.2)rotate(10deg);
    -ms-transform: scale(1.2)rotate(10deg);
    transform: scale(1.2)rotate(10deg);

  }

  .overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background-color: rgba(0, 0, 0, 0.80);
    overflow: hidden;
    width: 100%;
    height: auto;
    transform: scale(1);
    transition: all 0.5s ease-in-out;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    padding: 10px;
  }
  .port-item:hover .overlay {
    transform: scale(1);
    height:100%;
    transition: all 0.5s;
  }
  .comIconInner{
    position: static !important;
    transform: none !important;
  }
  .comIconInner p,
  .comIconInner i {
    color: #CE367F;
    font-size: 18px !important;
    line-height: 1.2 !important;
    margin-bottom: 0 !important;
}
  .portfolioFilter {
    padding-bottom: 20px;
  }

  .portfolioFilter a {
    margin-right: 25px;
    color: #444;
    font-weight: 600;
    text-transform: capitalize;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    border: 1px solid #CE367F;
    padding: 6px 15px;
    -webkit-transition: all linear .3s;
    -o-transition: all linear .3s;
    transition: all linear .3s;
    border-radius: 5px;
    margin-bottom: 10px;
  }

  .portfolioFilter a:hover {
    background: #CE367F;
    color: #fff;
  }

  .portfolioFilter a.current {
    background: #CE367F;
    color: #fff;
  }

  .isotope-item {
    z-index: 2;
  }

  .isotope-hidden.isotope-item {
    pointer-events: none;
    z-index: 1;
  }

  .isotope,
  .isotope .isotope-item {
    /* change duration value to whatever you like */
    -webkit-transition-duration: 0.8s;
    -o-transition-duration: 0.8s;
    transition-duration: 0.8s;
  }

  .isotope {
    -webkit-transition-property: height, width;
    -o-transition-property: height, width;
    transition-property: height, width;
  }

  .isotope .isotope-item {
    -webkit-transition-property: -webkit-transform, opacity;
    -webkit-transition-property: opacity, -webkit-transform;
    transition-property: opacity, -webkit-transform;
    -o-transition-property: transform, opacity;
    transition-property: transform, opacity;
    transition-property: transform, opacity, -webkit-transform;
  }

  .port-item {
    margin-bottom: 30px;
    border-radius: 10px;
  }

  .port-item-dsc h5 {
    font-size: 16px;
    text-transform: uppercase;
    font-weight: 400;
    color: #CE367F;
    margin-bottom: 10px;
  }

  .port-item-dsc h4 {
    margin-bottom: 5px;
    font-size: 18px;
    line-height:1.2;
    color: #fff;
    font-weight: 400;
  }

  .port-item-dsc p {
    font-size: 16px;
    color: #CE367F;
    font-weight: 400;
    margin-bottom: 0;
  }

  .comIconInner{
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%,-50%);
    text-align: center;
    color: #fff;
    z-index: 99999;
  }
  .comIconInner p,
  .comIconInner i{
    color: #CE367F;
    font-size: 20px;
    line-height: 1.2;
  }
  .port-item-dsc{
    text-align: center;
  }
  @media(max-width:767px){
    .port-item-dsc h4 {
        font-size: 15px;
        margin-bottom: 0;
    }
    .port-item-dsc h5 {
      font-size: 14px;
      margin-bottom: 5px;
  }
}
  @media(max-width:575px){
    .portfolioFilter a {
        margin-right: 10px;
        font-size: 14px;
        padding: 5px 10px;
    }
    #portfolio {
        padding: 0 !important;
    }
    .overlay{
      height: auto;
      transform: scale(1);
      padding:10px;
    }
    .port-item:hover .overlay {
      transform: scale(1);
      height: 100%;
    }
    .port-item-dsc p {
        margin-bottom: 0;
    }
  }
</style>

@endsection






<!-- Survey Category  -->
<!-- <div class="" id="SurveyCategoryWrap"> &nbsp; </div> -->
<div class="SurveyCategoryWrap">

  <!-- Page Content -->
  <div class="container text-center ourFeatures secMarginBottom">
    <div class="historyTabContent">
      <div class="userTabInfo">
        <h1 class="SurVsecTitle" style="color: #CE367F;">Choose a Survey Category</h1>
        <h5 class="SurOPRA" style="color: #666666;">We value your own area of choice. Explore the various categories of
          survey and choose the survey that matches with your interest.</h5>
      </div>
    </div>
  </div>
  <div class="SurveyCategoryItems">
    <div class="container">

      <div id="portfolio">
        <div class="container">
          <div id="mydivs" class="row">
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
              <div class="alert alert-info" role="alert">
                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                {{ Session::get('errormessage') }}
              </div>
              @endif
    
            </div>
        </div>
          <div class="row">
            @php
              $category = isset($_REQUEST['category']) && !empty($_REQUEST['category'])?trim($_REQUEST['category']):'';
            @endphp
            <div class="portfolioFilter clearfix col-lg-12">
              <a href="#" data-filter="*" class="{{empty($category)? 'current':''}}">All</a>

              @if(isset($all_category) && count($all_category)>0)
                @foreach($all_category as $key => $data)
                  <a href="" class="{{($category==$data->category_name)? 'current':''}}" data-filter=".{{$data->category_name}}">{{$data->category_name}}&nbsp;({{$data->total_active_campaign}})</a>
                @endforeach
              @endif
            </div>
          </div>
          <div class="row portfolioContainer">

            @if(isset($categoryContents) && count($categoryContents)>0)
              @foreach($categoryContents as $data)
                @php
                  $camp_id=$data->campaign_id;
                  $is_disclose=$data->is_disclose;

                  $campaign_id=$data->campaign_id;
                  $campaign_id=base64_encode('maz_'.$campaign_id);

                  $campaign_id_maz=$campaign_id;

                @endphp

                @if(\Auth::check())
                  @if(\App\Model\System::MultiArraySearchForValue($data->campaign_id, $is_visited))
                    <div class="objects complete {{ $data->category_name }}  col-lg-4 col-md-4 col-sm-6 col-xs-4">
                      <div class="port-item">
                        <img src="{{ !empty($data->campaign_image) ?$data->campaign_image:asset('frontend/image/survey-image-holder.png') }}" alt="image" class="img-fluid w-100">
                        <a class="overlay" href="#">
                          <!-- <div class="port-item-dsc">
                            <h5>{{ $data->category_name }}</h5>
                            <h4>{{ $data->campaign_title }}</h4>
                            <p>Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                          </div> -->
                          <div class="comIconInner">
                            <h4 style="font-size: 16px;">{{ $data->campaign_title }}</h4>
                            <i class="fas fa-award"></i>
                            <p>Completed</p>
                          </div>
                        </a>
                      </div>
                    </div>
                  @else
                    <div class="objects {{ $data->category_name }}  col-lg-4 col-md-4 col-sm-6 col-xs-4">
                      <div class="port-item">
                        <img src="{{ !empty($data->campaign_image) ?$data->campaign_image:asset('frontend/image/survey-image-holder.png') }}" alt="image" class="img-fluid w-100">
                        
                        <a class="overlay" href="{{route('surveyCampaignQuestion',$campaign_id)}}">
                          <div class="port-item-dsc">
                            <h5>{{ $data->category_name }}</h5>
                            <h4>{{ $data->campaign_title }}</h4>
                            <p>Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                          </div>
                        </a>
                      </div>
                    </div>
                  @endif

                @else
                  <div class="objects {{ $data->category_name }}  col-lg-4 col-md-4 col-sm-6 col-xs-4">
                    <div class="port-item">
                      <img src="{{ !empty($data->campaign_image) ?$data->campaign_image:asset('frontend/image/survey-image-holder.png') }}" alt="image" class="img-fluid w-100">
                    

                      <a class="overlay" href="{{route('surveyCampaignQuestion',$campaign_id)}}">
                        <div class="port-item-dsc">
                          <h5>{{ $data->category_name }}</h5>
                          <h4>{{ $data->campaign_title }}</h4>
                          <p>Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                        </div>
                      </a>
                    </div>
                  </div>
                @endif
              @endforeach
            @else
              <div class="social objects telecom food col-lg-4 col-md-4 col-sm-6 col-xs-4">
                <div class="port-item">
                  <img src="{{asset('frontend/image/survey-image-holder.png')}}" alt="image" class="img-fluid w-100">
                  <div class="overlay">
                    <div class="port-item-dsc">
                      <h5>No campaign</h5>
                      <h4>Campaign Not available !!</h4>
                    </div>
                  </div>
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
  
</div>
<!-- Survey Category  -->
</div>

<script src="{{asset('/frontend/js/jquery-3.3.1.min.js')}}"></script>
<script src="{{asset('/frontend/js/jquery.isotope.min.js')}}"></script>
<script src="{{asset('/frontend/js/slick.min.js')}}"></script>
<script>
  (function ($) {

    "use strict";

    // Portfolio
    $(window).on('load', function () {
      var $container = $('.portfolioContainer');
      $container.isotope({
        filter: '*',
        animationOptions: {
          duration: 750,
          easing: 'linear',
          queue: false
        }
      });

      $('.portfolioFilter a').on('click', function () {
        $('.portfolioFilter .current').removeClass('current');
        $(this).addClass('current');

        var selector = $(this).attr('data-filter');
        $container.isotope({
          filter: selector,
          animationOptions: {
            duration: 750,
            easing: 'linear',
            queue: false
          }
        });
        return false;
      });
    });


    //scorllspy js
    $('body').scrollspy({
      target: ".navbar",
      offset: 50,
    });
  }(jQuery));
</script>

@endsection
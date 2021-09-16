@extends('frontend.layouts.SurveyApp1')
@section('title', 'News')
@section('content')
<!-- Page Content -->


<!-- Survey Category  -->
<div class="SurveyCategoryWrap" id="SurveyCategoryWrap">

  <!-- Page Content -->
  <div class="container text-center ourFeatures secMarginBottom">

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

    <div class="historyTabContent">
      <div class="userTabInfo">
        <br>
        <h1 class="SurVsecTitle" style="color: #CE367F;">Recent Survey News</h1>
        <h5 class="SurOPRA" style="color: #666666;">We are specialist in both economics and information technology and we apply our full range of talent to creating the perfect solution for each client's needs.</h5>
      </div>
    </div>
  </div>

  <div class="SurveyCategoryItemsContent">
    <div class="SurveyCategoryItemContentSlider">
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">

            @if(isset($result_news['news_info'])&& count($result_news['news_info'])>0)
                @foreach($result_news['news_info'] as $data)

                <div class="col-md-4 col-sm-6 col-12 catItem">

                  <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("/survey-news-details/$data->id")}}'>

                      <!-- <a class="surCatSingleItem" href='#'> -->
                      <div class="sliderItem">
                        <img style="border-radius: 10px;" src="https://cms.surveylancer.com/{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">
                        <div class="sliderText">
                          <h5><span>{{ucfirst($data->news_type)}}</span> <span class="float-right "> {{$data->news_date}} </span> </h5>
                          <h4>{{str_limit(($data->news_title), 20)}}</h4>
                        </div>
                      </div>
                    </a>
                </div>

                @endforeach
            @endif
          </div>
        </div>
      </div>




    </div>
  </div>
</div>
<!-- Survey Category  -->


<script src="{{asset('/frontend/js/jquery-3.2.1.slim.min.js')}}"></script>
<!-- <script src="hide-show-fields-form.js"></script> -->



@endsection

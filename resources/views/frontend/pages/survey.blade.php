@extends('frontend.layouts.SurveyApp1')
@section('title', 'Survey')
@section('content')
<!-- Page Content -->

@php
  $camp_id_ano=0;
  $campaign_id_maz=1;

  $mbl=Session::get('user_mobile');
  $user_role=Session::get('user_role');
@endphp



<style>
  .secMarginBottom.ourFeatures {
    margin-bottom: 0;
  }

  .SurveyApp .secMarginBottom.ourFeatures+.SurveyCategoryWrap {
    padding-top: 100px;
  }
</style>


  @if(Session::get('user_role')=='surveyer')
    <div class="container text-center ourFeatures secMarginBottom">
      <div class="historyTabContent">
        <div class="userTabInfo">
          <br><br><br>
          <div class="infoTab">
            <h4 style="color: #CE367F;">Task Assign Info</h4>
          </div>
          <div class="historyInfoContent">
            <div class="tab-content" id="pills-tabContent">
              <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                <!-- <div class="row"> -->

                <div class="container text-left surveyCatagory secMarginBottom">
                  <div class="row">

                  @if(is_object($task_assign))
                    @if(count($task_assign->all_content)>0)

                      @foreach($task_assign->all_content as $data)

                        <div class="col-sm-4">

                          @if(Session::get('hasLogin')== 'Yes')
                          <a style="text-decoration: none;" href="/ParticipateAdd_Assign/{{$data->id}}">


                            @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))

                            @php
                            $campaign_category=$data->campaign_category;

                            @endphp
                            <a style="text-decoration: none;" href='{{url("Surveylancer_wants_to_know_your_opinion/$campaign_category")}}'>
                              @endif
                              <div class="sliderItem">
                                <img style="border-radius: 10px;" src="https://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">

                                <div class="sliderText">
                                  <h5><span style="color: #CE367F;text-transform: capitalize; ">{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->surveyer_prize_amount }} </span> </h5>
                                  <h4 style="color: #000000;">{{ $data->campaign_title }}</h4>
                                  <p style="color: #666666;"> Date: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }} <br>Duration: {{ $data->campaign_num_of_days}}<br>Task's Pending:

                                    @if(count($task_assign->campaign_participate)>0)

                                      @foreach($task_assign->campaign_participate as $pending_data)
                                        @if($data->id==$pending_data->id)
                                            {{ $pending_data->total_participate}}
                                        @endif
                                      @endforeach

                                    @endif

                                    /&nbsp;{{ $data->assign_target}}</p>
                                </div>
                              </div>
                            </a>
                        </div>

                      @endforeach
                    @else
                    <div class="alert alert-danger">No task assigned.</div>
                    @endif
                  @endif

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endif


<!-- Survey Category  -->
<div class="" id="SurveyCategoryWrap"> &nbsp; </div>
<div class="SurveyCategoryWrap">

  <!-- Page Content -->
  <div class="container text-center ourFeatures secMarginBottom">
    <div class="historyTabContent">
      <div class="userTabInfo">
        <h1 class="SurVsecTitle" style="color: #CE367F;">Choose a Survey Category</h1>
        <h5 class="SurOPRA" style="color: #666666;">We value your own area of choice. Explore the various categories of survey and choose the survey that matches with your interest.</h5>
      </div>
    </div>
  </div>
  <div class="SurveyCategoryItems">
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
          <div class="alert alert-danger" role="alert">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            {{ Session::get('errormessage') }}
          </div>
          @endif

        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="SurveyCategoryItemSlider">
              @if(is_object($category_content))
                @if(isset($category_content->categoryinfo)? $category_content->categoryinfo : '')
                  @if(count($category_content->categoryinfo)>0)
                      @foreach($category_content->categoryinfo as $data)
                        <a href='{{url("/survey/".$data->category_name."#SurveyCategoryWrap")}}'>
                          <div class="{{($categoryName == $data->category_name) ?'SurveyCategoryItemSliderItem categaryTabActive':'SurveyCategoryItemSliderItem'}}">
                            <p>{{$data->category_name}}&nbsp;({{$data->total_active_campaign}})</p>
                          </div>
                        </a>
                      @endforeach
                  @else
                      @foreach($category_content->categoryinfo as $data)
                        <a href='{{url("/survey/".$data->category_name."#SurveyCategoryWrap")}}'>
                          <div class="SurveyCategoryItemSliderItem">
                            <p>{{$data->category_name}}&nbsp;({{$data->total_active_campaign}})</p>
                          </div>
                        </a>
                      @endforeach
                  @endif            
                @endif          
              @endif

          </div>
        </div>
    </div>
  </div>
  </div>
  <div class="SurveyCategoryItemsContent">
    <div class="SurveyCategoryItemContentSlider">
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">

        @if(is_object($category_content))
        @if(isset($category_content->categoryinfo)? $category_content->categoryinfo : '')
          @if(count($categoryContents->campaign_info)>0)
            @foreach($categoryContents->campaign_info as $data)

                @php

                  $camp_id=$data->campaign_id;
                  $is_disclose=$data->is_disclose;

                  $campaign_id=$data->campaign_id;
                  $campaign_id=base64_encode('maz_'.$campaign_id);

                  $campaign_id_maz=$campaign_id;

                @endphp
              
              <div class="col-md-4 col-sm-6 col-12 catItem">

              @if(Session::get('hasLogin')== 'Yes')

                  @if(in_array($data->campaign_id, $is_visited))
                      <a class="surCatSingleItem complete" style="text-decoration: none;" href="#">
                  @else
                      <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("question/$campaign_id/0")}}'>
                  @endif

              @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))

                  <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("Surveylancer_wants_to_know_your_opinion/$campaign_id")}}'>

              @endif

                    <!-- <a class="surCatSingleItem" href='#'> -->
                    <div class="sliderItem">
                      <div class="surImg">
                        <img style="border-radius: 10px;" src="https://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid" alt="Image">
                        <div class="comIcon">
                          <div class="comIconInner">
                            <i class="fas fa-award"></i>
                            <p>Completed</p>
                          </div>
                        </div>
                      </div>
                      <div class="sliderText">
                        <h5><span>{{ $data->category_name }}</span>
                          <!-- <span class="float-right rightText"> {{ $data->campaign_target_user }} </span>  -->
                        </h5>
                        <h4>{{ $data->campaign_title }}</h4>
                        <p>Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                      </div>
                    </div>
                  </a>
                  @if($data->is_disclose==1)
                      @php
                          $camp_id_ano=$data->campaign_id;
                      @endphp

                      @if(Session::get('hasLogin')== 'Yes')
                          @if(in_array($data->campaign_id, $is_visited))
                              <input type="checkbox" id="vehicle1" class="">
                          @else
                            <input type="checkbox" id="vehicle1" class="mobile_verify">
                          @endif
                      @else
                          <input type="checkbox" id="vehicle1" class="mobile_verify">
                      @endif
                          <label>Survey As Anonymous</label>

                  @endif
              </div>

            @endforeach
          @else
              <div class="col-md-4 col-sm-6 col-12 catItem alert alert-danger">
                  No campain available.
              </div>
          @endif
        @endif
        @endif
          </div>
        </div>
      </div>




    </div>
  </div>
</div>
<!-- Survey Category  -->




</div>
{{--
<div class="mostTrendingWrap">
  <div class="container-fluid mostTrending">
    <h6 class=" text-center mstt">Survey List</h6>
    <h3 class=" text-center mst" style="color: #CE367F;"><strong>Most Trending Survey</strong></h3>
    <br>
    <div class="SurveyResultSliderWrap">
      <div class="SurveyResultSlider row">

        @if(result_slider)

            @foreach($result_slider as $data)
            <div class="col-12  mostTrendingSingleItem">
              
              @php
                  $campaign_id=$data->campaign_id;
              @endphp

              @if(Session::get('hasLogin')== 'Yes' && $user_role=='participate')

                <a style="text-decoration: none;" href='{{url("question/$campaign_id/0")}}'>

              @elseif(Session::get('hasLogin')== 'Yes' && $user_role=='surveyer')

                <a style="text-decoration: none;" href="/ParticipateAdd_Assign/$campaign_id">

              @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)

              <a class="mostTrendingSingleItemInner" href='{{url("Surveylancer_wants_to_know_your_opinion/$campaign_id")}}'>
                @endif

                <div class="sliderItem">
                  <div class="slideImgIn">
                    <img src="https://cms.surveylancer.com/{{$data->campaign_image}}" class="img-fluid tendingSliderImg" alt="Image">
                  </div>

                  <div class="sliderText">
                    <h4>{{$data->campaign_title}} <span class="float-right rightText"> {{$data->campaign_target_user}} </span></h4>
                    <p> <span class="start">Start: {{$data->campaign_start_date}} </span> <span class="end">End: {{$data->campaign_end_date}}</span></p>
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
 --}}
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.6/js/bootstrap.min.js"></script>
<!-- <script src="hide-show-fields-form.js"></script> -->

@if(Session::get('hasLogin')== 'Yes' && $categoryContents)
<script>
  $(document).ready(function() {
    $('.mobile_verify').on('click', function() {
      window.location.href = '<?php echo e(url("question/$campaign_id_maz/1")); ?>'; //  j route e pathaba
    });
  });
</script>


@elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL) && $categoryContents)
<script>
  $(document).ready(function() {
    $('.mobile_verify').on('click', function() {
      window.location.href = '<?php echo e(url("Surveylancer_wants_to_know_your_opinion/$campaign_id_maz")); ?>'; //  j route e pathaba
    });
  });
</script>

@endif


@endsection
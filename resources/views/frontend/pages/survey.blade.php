@extends('frontend.layouts.CommonApp')
@section('title', 'Survey')
@section('content')
<!-- Page Content -->
  @php
      $camp_id_ano=0;

      $mbl=Session::get('user_mobile');
      $roule=Session::get('user_role');
  @endphp
 

@if(Session::get('user_role')=='surveyer')
<div class="container text-center ourFeatures secMarginBottom">
  <div class="historyTabContent">
    <div class="userTabInfo">
      <br>
      <h1 style="color: #CE367F;">Choose a Survey Category</h1>
      <br>
      <h5 style="color: #666666;">We value your own area of choice. Explore the various categories of survey and choose the survey that matches with your interest.</h5>
      <br><br><br>
      <div class="infoTab">
        <h4 style="color: #CE367F;">Task Assign Info</h4>
        <!-- <ul class="nav nav-pills" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pillshome" role="tab" aria-controls="pills-home" aria-selected="true">
                            <div class="item">
                                <div class="icon">
                                    <p class="">Task Assign Info</p>
                                </div>
                            </div>
                        </a>
                    </li>
                    
                </ul> -->
      </div>
      <div class="historyInfoContent">
        <div class="tab-content" id="pills-tabContent">
          <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
            <!-- <div class="row"> -->

            <div class="container text-left surveyCatagory secMarginBottom">
              <div class="row">

                @if($result_toDo)
                @foreach($result_toDo as $data)

                <div class="col-sm-4">

                  @if(Session::get('hasLogin')== 'Yes')
                  <a style="text-decoration: none;" href="/ParticipateAdd_Assign/{{$data->campaign_category}}">


                    @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))

                    @php
                    $campaign_category=$data->campaign_category;

                    @endphp
                    <a style="text-decoration: none;" href='{{url("visitor/$campaign_category")}}'>
                      @endif
                      <div class="sliderItem">
                        <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">

                        <div class="sliderText">
                          <h5><span style="color: #CE367F;text-transform: capitalize; ">{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->surveyer_prize_amount }} </span> </h5>
                          <h4 style="color: #000000;">{{ $data->campaign_title }}</h4>
                          <p style="color: #666666;"> Date: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }} <br>Duration: {{ $data->campaign_num_of_days}}<br>Task's Pending:

                            @foreach($result_campaign_participate as $datad)
                            @if($data->id==$datad->id)
                            {{ $datad->total_participate}}
                            @endif
                            @endforeach
                            /&nbsp;{{ $data->assign_target}}</p>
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
  </div>
</div>

@endif


<!-- Survey Category  -->
<div class="SurveyCategoryWrap">

  <!-- Page Content -->
  <div class="container text-center ourFeatures secMarginBottom">
    <div class="historyTabContent">
      <div class="userTabInfo">
        @if(Session::get('user_role')!='surveyer')
        <br>
        <h1 class="SurVsecTitle" style="color: #CE367F;">Choose a Survey Category</h1>
        <br>
        <h5 class="SurOPRA" style="color: #666666;">We value your own area of choice. Explore the various categories of survey and choose the survey that matches with your interest.</h5>
        @endif
      </div>
    </div>
  </div>
  <div class="SurveyCategoryItems">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="SurveyCategoryItemSlider">
            <div class="SurveyCategoryItemSliderItem">
              <p>Telecom&nbsp;({{$get_category[0]->total_active_campaign}})</p>
            </div>
            <div class="SurveyCategoryItemSliderItem">
              <p>Food&nbsp;({{$get_category[1]->total_active_campaign}})</p>
            </div>
            <div class="SurveyCategoryItemSliderItem">
              <p>Sports&nbsp;({{$get_category[2]->total_active_campaign}})</p>
            </div>
            <div class="SurveyCategoryItemSliderItem">
              <p>Lifestyle&nbsp;({{$get_category[3]->total_active_campaign}})</p>
            </div>
            <div class="SurveyCategoryItemSliderItem">
              <p>Fun&nbsp;({{$get_category[4]->total_active_campaign}})</p>
            </div>
            <div class="SurveyCategoryItemSliderItem">
              <p>Entertainment&nbsp;({{$get_category[5]->total_active_campaign}})</p>
            </div>
            <div class="SurveyCategoryItemSliderItem">
              <p>Social&nbsp;({{$get_category[6]->total_active_campaign}})</p>
            </div>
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


          @if($data_Telecom)
          @foreach($data_Telecom as $data)

              @php
              $camp_id=$data->campaign_id;
              $is_disclose=$data->is_disclose;
              
              //if (!in_array($data->campaign_id, $is_visited))
              // {
              @endphp

            <div class="col-md-4 col-sm-6 col-12 catItem">
              @if(Session::get('hasLogin')== 'Yes')

                  <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("question/$camp_id/0/$mbl")}}'>

                    @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                    @php
                    $campaign_id=$data->campaign_id;

                    @endphp
                    <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("visitor/$campaign_id")}}'>
              @endif

              <!-- <a class="surCatSingleItem" href='#'> -->
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h5><span>{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->campaign_target_user }} </span> </h5>
                    <h4>{{ $data->campaign_title }}</h4>
                    <p>Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                  </div>
                </div>
              </a>
                    @if($data->is_disclose==1)
                    @php
                    $camp_id_ano=$data->campaign_id;
                    @endphp

                    <input type="checkbox" id="vehicle1" class="mobile_verify">
                    <!-- <label for="vehicle1">Survey As Anonymous</label> -->
                    <label>Survey As Anonymous</label>
                    @endif
            </div>
            @php
            //}
            @endphp

            @endforeach
            @endif
          </div>
        </div>
      </div>
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">


          @if($data_Food)
          @foreach($data_Food as $data)

              @php
              $camp_id=$data->campaign_id;
              $is_disclose=$data->is_disclose;
              
              //if (!in_array($data->campaign_id, $is_visited))
              // {
              @endphp

            <div class="col-md-4 col-sm-6 col-12 catItem">
              @if(Session::get('hasLogin')== 'Yes')

                  <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("question/$camp_id/0/$mbl")}}'>

                    @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                    @php
                    $campaign_id=$data->campaign_id;

                    @endphp
                    <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("visitor/$campaign_id")}}'>
              @endif

              <!-- <a class="surCatSingleItem" href='#'> -->
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h5><span>{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->campaign_target_user }} </span> </h5>
                    <h4>{{ $data->campaign_title }}</h4>
                    <p>Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                  </div>
                </div>
              </a>
                    @if($data->is_disclose==1)
                    @php
                    $camp_id_ano=$data->campaign_id;
                    @endphp

                    <input type="checkbox" id="vehicle1" class="mobile_verify">
                    <!-- <label for="vehicle1">Survey As Anonymous</label> -->
                    <label>Survey As Anonymous</label>
                    @endif
            </div>
            @php
            //}
            @endphp

            @endforeach
            @endif

          </div>
        </div>
      </div>
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">


          @if($data_Sports)
          @foreach($data_Sports as $data)

              @php
              $camp_id=$data->campaign_id;
              $is_disclose=$data->is_disclose;
              
              //if (!in_array($data->campaign_id, $is_visited))
              // {
              @endphp

            <div class="col-md-4 col-sm-6 col-12 catItem">
              @if(Session::get('hasLogin')== 'Yes')

                  <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("question/$camp_id/0/$mbl")}}'>

                    @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                    @php
                    $campaign_id=$data->campaign_id;

                    @endphp
                    <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("visitor/$campaign_id")}}'>
              @endif

              <!-- <a class="surCatSingleItem" href='#'> -->
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h5><span>{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->campaign_target_user }} </span> </h5>
                    <h4>{{ $data->campaign_title }}</h4>
                    <p>Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                  </div>
                </div>
              </a>
                    @if($data->is_disclose==1)
                    @php
                    $camp_id_ano=$data->campaign_id;
                    @endphp

                    <input type="checkbox" id="vehicle1" class="mobile_verify">
                    <!-- <label for="vehicle1">Survey As Anonymous</label> -->
                    <label>Survey As Anonymous</label>
                    @endif
            </div>
            @php
            //}
            @endphp

            @endforeach
            @endif

          </div>
        </div>
      </div>
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">


          @if($data_LifeStyle)
          @foreach($data_LifeStyle as $data)

              @php
              $camp_id=$data->campaign_id;
              $is_disclose=$data->is_disclose;
              
              //if (!in_array($data->campaign_id, $is_visited))
              // {
              @endphp

            <div class="col-md-4 col-sm-6 col-12 catItem">
              @if(Session::get('hasLogin')== 'Yes')

                  <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("question/$camp_id/0/$mbl")}}'>

                    @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                    @php
                    $campaign_id=$data->campaign_id;

                    @endphp
                    <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("visitor/$campaign_id")}}'>
              @endif

              <!-- <a class="surCatSingleItem" href='#'> -->
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h5><span>{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->campaign_target_user }} </span> </h5>
                    <h4>{{ $data->campaign_title }}</h4>
                    <p>Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                  </div>
                </div>
              </a>
                    @if($data->is_disclose==1)
                    @php
                    $camp_id_ano=$data->campaign_id;
                    @endphp

                    <input type="checkbox" id="vehicle1" class="mobile_verify">
                    <!-- <label for="vehicle1">Survey As Anonymous</label> -->
                    <label>Survey As Anonymous</label>
                    @endif
            </div>
            @php
            //}
            @endphp

            @endforeach
            @endif

          </div>
        </div>
      </div>
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">


          @if($data_Fun)
          @foreach($data_Fun as $data)

              @php
              $camp_id=$data->campaign_id;
              $is_disclose=$data->is_disclose;
              
              //if (!in_array($data->campaign_id, $is_visited))
              // {
              @endphp

            <div class="col-md-4 col-sm-6 col-12 catItem">
              @if(Session::get('hasLogin')== 'Yes')

                  <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("question/$camp_id/0/$mbl")}}'>

                    @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                    @php
                    $campaign_id=$data->campaign_id;

                    @endphp
                    <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("visitor/$campaign_id")}}'>
              @endif

              <!-- <a class="surCatSingleItem" href='#'> -->
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h5><span>{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->campaign_target_user }} </span> </h5>
                    <h4>{{ $data->campaign_title }}</h4>
                    <p>Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                  </div>
                </div>
              </a>
                    @if($data->is_disclose==1)
                    @php
                    $camp_id_ano=$data->campaign_id;
                    @endphp

                    <input type="checkbox" id="vehicle1" class="mobile_verify">
                    <!-- <label for="vehicle1">Survey As Anonymous</label> -->
                    <label>Survey As Anonymous</label>
                    @endif
            </div>
            @php
            //}
            @endphp

            @endforeach
            @endif

          </div>
        </div>
      </div>
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">


          @if($data_Entertainment)
          @foreach($data_Entertainment as $data)

              @php
              $camp_id=$data->campaign_id;
              $is_disclose=$data->is_disclose;
              
              //if (!in_array($data->campaign_id, $is_visited))
              // {
              @endphp

            <div class="col-md-4 col-sm-6 col-12 catItem">
              @if(Session::get('hasLogin')== 'Yes')

                  <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("question/$camp_id/0/$mbl")}}'>

                    @elseif((Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL))
                    @php
                    $campaign_id=$data->campaign_id;

                    @endphp
                    <a class="surCatSingleItem" style="text-decoration: none;" href='{{url("visitor/$campaign_id")}}'>
              @endif

              <!-- <a class="surCatSingleItem" href='#'> -->
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{ $data->campaign_image }}" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h5><span>{{ $data->category_name }}</span> <span class="float-right rightText"> {{ $data->campaign_target_user }} </span> </h5>
                    <h4>{{ $data->campaign_title }}</h4>
                    <p>Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                  </div>
                </div>
              </a>
                    @if($data->is_disclose==1)
                    @php
                    $camp_id_ano=$data->campaign_id;
                    @endphp

                    <input type="checkbox" id="vehicle1" class="mobile_verify">
                    <!-- <label for="vehicle1">Survey As Anonymous</label> -->
                    <label>Survey As Anonymous</label>
                    @endif
            </div>
            @php
            //}
            @endphp

            @endforeach
            @endif

          </div>
        </div>
      </div>
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">

            <div class="col-md-4 col-sm-6 col-12 catItem">
              <a class="surCatSingleItem" href='#'>
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/images/survey/campaign/small/telecom-of-bangladesh-1594728131-5522750.jpg" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h5><span>Telecom</span> <span class="float-right rightText"> 1000 </span> </h5>
                    <h4>Telecom Of Bangladesh</h4>
                    <p>Duration: 2019-09-25 to 2020-12-31</p>
                  </div>
                </div>
              </a>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Survey Category  -->




</div>

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.6/js/bootstrap.min.js"></script>
<!-- <script src="hide-show-fields-form.js"></script> -->


<script>
  $(document).ready(function() {
    $('.mobile_verify').on('click', function() {
      window.location.href = '<?php echo e(url("anonymous/$camp_id_ano/1/$mbl")); ?>'; //  j route e pathaba
    });
  });
</script>
@endsection
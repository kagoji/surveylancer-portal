@extends('frontend.layouts.CommonApp')
@section('title', 'About Us')
@section('content')
<!-- Page Content -->



<div class="aboutPageTopImgWrap">

  <div class="container">
    <div class="row">

      <div class="col-sm-5 col-12">
        <div class="abtImg">
          <img class="img-fluid" src="{{asset('frontend/image/group_bangladesh.png')}}" alt="img">
        </div>
      </div>

      <div class="col-sm-6 offset-sm-1 col-12">
        <div class="abtTopContent">
          <p class="abtTopPara mstt">ABOUT SURVEY LANCER</p>
          <h3 class="abtTitle mst">Best Survey<br>Site of Bangladesh</h3>

          <p class="abtPara">A field of applied statistics of human research surveys, survey methodology studies the sampling of individual units from a population.</p>

          <div class="num1SurSite">
            <div class="comma">
              <img src="{{asset('frontend/image/comma.png')}}" alt="" class="img-fluid">
            </div>
            <h4>Number 1 Survey <br /> Site Of Bangladesh</h4>
          </div>

        </div>

      </div>
    </div>
  </div>
</div>

<div class="ourMissionWrap">
  <div class="container text-left surveyCatagory secMarginBottom">
    <div class="row mb-3">
      <div class="col-sm-4">
        <div class="sliderItem">
          <img style="border-radius: 10px;" src="{{asset('frontend/image/mission.JPG')}}" class="img-fluid tendingSliderImg" alt="Image">
        </div>
      </div>
      <!-- <div class="col-sm-4">
        <div class="sliderItem"><a class="itemInner" data-toggle="collapse" href="#ourMission" role="button" aria-expanded="false" aria-controls="collapseExample">
            <img style="border-radius: 10px;" src="{{asset('frontend/image/our_mission.jpg')}}" class="img-fluid tendingSliderImg" alt="Image">
          </a>
        </div>
      </div> -->
      <div class="col-sm-4">
        <div class="sliderItem"><a class="itemInner" data-toggle="collapse" href="#ourVision" role="button" aria-expanded="false" aria-controls="collapseExample">
            <img style="border-radius: 10px;" src="{{asset('frontend/image/vision.JPG')}}" class="img-fluid tendingSliderImg" alt="Image">
          </a>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="sliderItem"><a class="itemInner" data-toggle="collapse" href="#ourValues" role="button" aria-expanded="false" aria-controls="collapseExample">
            <img style="border-radius: 10px;" src="{{asset('frontend/image/values.JPG')}}" class="img-fluid tendingSliderImg" alt="Image">
          </a>
        </div>
      </div>
    </div>
    <div class="row collapseCOntent">
      <div class="col-12">
        <div class="collapse" id="ourMission"  data-parent=".surveyCatagory">
          <div class="card card-body">
          Our team applies its wide-ranging experience to determining the strategies that will best enable our clients to achieve clear, long-team objectives.
          </div>
        </div>
        <div class="collapse" id="ourVision"  data-parent=".surveyCatagory">
          <div class="card card-body">
          To be the leading digital surveying, geomatics service and related data analyzing solutions providing Company in Bangladesh. We intend to provide best digital solution for customer and employee feedback that will allow our valued clients to have a clear view of their current scenario.
          </div>
        </div>
        <div class="collapse" id="ourValues"  data-parent=".surveyCatagory">
          <div class="card card-body">
          <h6>
            <b>Integrity</b>: We maintain the highest level of integrity in all of our activities.</h6>
          <br> <h6>
            <b>Honesty</b>: Honesty is our highest priority and our reporting is away from any biasedness.
          <br>
          <h6>
            <b>Trust</b>: We value your privecy, so your data is safe with us.
          <br>

          <h6>
            <b>Quality</b>: We prefer quality over quantity. Our team will bring out the authentic data directly from field.
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="ourStrategyWrap" id='ourstrategy'>
  <div class="container">
    <div class="row">
      <div class="col-sm-6 col-12">
        <div class="ourStrategyContent">
          <p class="mstt" style="text-align: left;color: #FFB925;">OUR STRATEGY</p>
          <h3 class="mst" style="color: #CE367F;text-align: left;"><strong>Strategy is at the<br>Heart of What We Do</strong></h3>
          <p class="ourStrategyPara">We get you to the actionable insights to grow your business. We collect data directly from your customers and put those data to our different types of data analysis reports. Those reports will help you to shape your decision making strategy.</p>
          <div class="ourStrategyProgressWrap">
            <div class="progressItem">
              <span>Survey Accuracy</span><span class="float-right">90%</span>
              <div class="progress" style="margin-bottom: 12px;">
                <div class="progress-bar bg-warning" style="width:90%"></div>
              </div>
            </div>
            <div class="progressItem">
              <span>Team Work</span><span class="float-right">86%</span>
              <div class="progress" style="margin-bottom: 12px;">
                <div class="progress-bar bg-warning" style="width:86%"></div>
              </div>
            </div>
            <div class="progressItem">
              <span>Realistic Data</span><span class="float-right">92%</span>
              <div class="progress">
                <div class="progress-bar bg-warning" style="width:92%"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-5 offset-sm-1 col-12">
        <div class="ourStrategyImg">
          <img class="img-fluid" src="{{asset('frontend/image/strategy.png')}}">
        </div>
      </div>
    </div>
  </div>
</div>

<div class="ourTeamWrap bgW">
  <div class="container ourFeatures_2">
    <h6 class="text-center mstt">OUR TEAM</h6>
    <h4 style="color: #666666;" class="text-center "><strong>We have a large number of dedicated members to have your survey done</strong></h4>
    <br> <br>
    <div class="row" style=" text-align: justify;text-justify: inter-word;text-align: center;">
      <div class="col-md-4 col-sm-6 col-12">
        <div class="ourFeatureItem_2">
          <div class="icon">
            <h2><strong style="color: #CE367F;">&nbsp;500<sup style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span style="color: #737373;">SURVEY</span></h2>
          </div>
          <p>We have conducted more than 500 Surveys so far about various categories of products and services.</p>
        </div>
      </div>
      <div class="col-md-4 col-sm-6 col-12">
        <div class="ourFeatureItem_2">
          <div class="icon">
            <h2><strong style="color: #CE367F;">&nbsp;&nbsp;10,000<sup style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span style="color: #737373;">USER</span></h2>
          </div>
          <p>More than 10,000 active surveyors are participating in various categories of surveys everyday.</p>
        </div>
      </div>
      <div class="col-md-4 col-sm-6 col-12">
        <div class="ourFeatureItem_2">
          <div class="icon">
            <h2><strong style="color: #CE367F;">&nbsp;150<sup style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span style="color: #737373;">CLIENT</span></h2>
          </div>
          <p>We are serving more than 150 valuable clients in receiving their customer feedback, employee satisfaction and customer loyalty.</p>
        </div>
      </div>
    </div>
  </div>
</div>






@endsection

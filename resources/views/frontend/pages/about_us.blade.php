@extends('frontend.layouts.CommonApp')
@section('title', 'About_Us')
@section('content')
<!-- Page Content -->
<br><br>
<div class="container shadow p-3 mb-5 rounded">
  <div class="row">

    <div class="col-sm-5 float-left">
      <div class="">
        <img style="float:right;width: 90%;" src="{{asset('frontend/image/Group 877.png')}}">
      </div>
    </div>

    <div class="col-sm-1 float-left">
      <div class="">
      &nbsp;
      </div>
    </div>

    <div class="col-sm-6">

      <div style="">
        <br><br><br>
        <p style="text-align: left;color: #FFB925;">ABOUT SURVEY LANCER</p>
        <h3 style="color: #CE367F;text-align: left;"><strong>Best Survey Site<br>Site of Bangladesh</strong></h3>

        <p style="text-align: left;color: #000000;">A field of applied statistics of human research surveys, survey methodology studies the sampling of individual units from a population.</p>

        <div style="border-left: 10px solid #CE367F;background-color: #ffffff;padding: 20px;color: #555555;">
          <h4><strong>Number 1 Survey<br>Site Of Bangladesh</strong></h4>
        </div>

      </div>

    </div>
  </div>
</div>


<br><br>
<div class="container text-left surveyCatagory secMarginBottom">
  <div class="row">
    <div class="col-sm-4">
      <div class="sliderItem">
          <img style="border-radius: 10px;" src="{{asset('frontend/image/test01.JPG')}}" class="img-fluid tendingSliderImg" alt="Image">
        </div>
    </div>
    <div class="col-sm-4">
      <div class="sliderItem">
          <img style="border-radius: 10px;" src="{{asset('frontend/image/test02.JPG')}}" class="img-fluid tendingSliderImg" alt="Image">
        </div>
    </div>
    <div class="col-sm-4">
      <div class="sliderItem">
          <img style="border-radius: 10px;" src="{{asset('frontend/image/test03.JPG')}}" class="img-fluid tendingSliderImg" alt="Image">
        </div>
    </div>
  </div>
</div>

<br><br>
<div class="container shadow p-3 mb-5 bg-white rounded">
  <div class="row">

    <div class="col-sm-6">

      <div style="">
        <br><br><br>
        <p style="text-align: left;color: #FFB925;">OUR STRATEGY</p>
        <h3 style="color: #CE367F;text-align: left;"><strong>Strategy is at the<br>Heart of What We Do</strong></h3>We get you to the actionable insights to grow your business. We collect data directly from your customers and put those data to our different types of data analysis reports. Those reports will help you to shape your decision making strategy.<br><br>Our platform has:</p>

        <span>Survey Accuricy</span><span class="float-right">40%</span>
        <div class="progress" style="margin-bottom: 12px;">
          <div class="progress-bar bg-warning" style="width:40%"></div>
        </div>

        <span>Team Work</span><span class="float-right">90%</span>
        <div class="progress" style="margin-bottom: 12px;">
          <div class="progress-bar bg-warning" style="width:90%"></div>
        </div>

        <span>Realistic Data</span><span class="float-right">80%</span>
        <div class="progress">
          <div class="progress-bar bg-warning" style="width:80%"></div>
        </div>

      </div>

    </div>

    <div class="col-sm-6">
      <div class="">
        <img style="float:right;width: 90%;" src="{{asset('frontend/image/46.Strategy illustration-01.png')}}">
      </div>
    </div>
  </div>
</div>

<br>
<div class="container-fluid teamWrap">
  <div class="row">

    <div class="col-sm-6 float-left" style="">
      <img class="" src="{{asset('frontend/image/Group-936.png')}}" class="img-responsive" style="width: 129%;height: auto;margin-left: -27%;" alt="Image">
    </div>

    <div class="col-sm-6" style="margin-left: -16px;">
      <br>
      <div style="height: 750px;background-color: #332D5E;border-bottom-left-radius: 20px;margin-right: -28px;">

        <table style="height: 450px;" class="table borderless float-right" align="center">
          <tr>
            <td style="text-align: left;color: #ffffff;" colspan="2">
              <br><br>
              <h6>Our Team</h6>
              <h4>We have a large number of effective and <br>dedicated members to have your survey done</h4>
            </td>
          </tr>
          <tr style="height: 2px;">
            <td></td>
          </tr>
          <tr>
            <td style="text-align: center;">
              <h2><strong style="color: #CE367F;">500<sup style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span style="color: #737373;">SURVEY</span></h2>
            </td>
            <td style="border-left: 1px solid #737373; text-align: left;color: #ffffff;">We have conducted more than 500 Surveys so far <br>about various categories of products and services.</td>
          </tr>
          <tr style="height: 2px;">
            <td></td>
          </tr>
          <tr>
            <td style="text-align: center;">
              <h2><strong style="color: #CE367F;">900<sup style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span style="color: #737373;">USER</span></h2>
            </td>
            <td style="border-left: 1px solid #737373; text-align: left;color: #ffffff;">More than 900 active surveyors are participating in<br>various categories of surveys everyday.</td>
          </tr>
          <tr style="height: 2px;">
            <td></td>
          </tr>
          <tr>
            <td style="text-align: center;">
              <h2><strong style="color: #CE367F;">110<sup style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span style="color: #737373;">CLIENT</span></h2>
            </td>
            <td style="border-left: 1px solid #737373; text-align: left;color: #ffffff;text-align: justify;text-justify: inter-word;">We are serving more than 110 valuable clients in<br>receiving their customer feedback, employee satisfaction <br>and customer loyalty.</td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>






@endsection
@extends('frontend.layouts.login_signupApp')
@section('title', 'Change Password')
@section('content')
<!-- Page Content -->


<div style="background-color: #F8F2F3;" class="container-fluid shadow p-3 mb-5 rounded">
  <br><br><br><br><br>
  <div class="row">

    <div class="col-sm-1 float-center">
      <div class="">
      </div>
    </div>

    <div style="border-radius: 8px;" class="col-sm-5 bg-white text-center">
      <div class="">
        <h2><strong>&nbsp;</strong></h2>
        <p>&nbsp;</p>
        <h2 style="color: #333333;" class="text-left"><strong>Welcome!</strong></h2>
        <h3 style="color: #444444;" class="text-left">Do Survey and Earn Money from <span style="color: #CE367F;">Survey Lancer</span></h3>
        <img  style="width: 80%;" src="{{asset('frontend/image/Group 877.png')}}"><br><br>
      </div>
    </div>

    <div style="background-color: #CE367F;border-radius: 8px;" class="col-sm-5">

      <div style="">
        <br><br><br><br>
        <h2 style="color: #ffffff;text-align: center;"><strong>Password Change</strong></h2>
        <br><br><br>
        
    <!-- Container containing all contents -->
             @if(Session::has('conf_msg'))
                  <div class="alert alert-danger">
                        <strong>Invalid Mobile Number.</strong>
                  </div>
             @endif
             
             @if(Session::has('conf_msg_success'))
                  <div class="alert alert-danger">
                        <strong>Password change successfully.</strong>
                  </div>
             @endif

            <form class="form-horizontal" role="form" method="POST" action="{{ url('apipasswordchange') }}">
                            <!-- Select Items -->
                            {{ csrf_field() }}
                <!-- <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <select class="selectpicker form-control" name="user_type" data-live-search="true" required="">
                        <option data-tokens="ketchup mustard" value="surveyer">Surveyer</option>
                        <option data-tokens="ketchup mustard" value="surveyer">Participate</option>
                      </select>
                    </div>
                </div> --> 
                            <!-- User Name Input -->
          <div class="form-group row justify-content-center px-3 loginForm">
            <div class="col-9 px-0">
              <!-- value="123456" -->
              <div class="inputField">
                <label class="inputTitle">Mobile</label>
@if(!isset($mobile))
                <input style="height: 45px;" name="user_mobile" type="text" placeholder="&#xf3cd;" class="form-control border-info placeicon fas mobile_verify" required="">
@endif
@if(isset($mobile))
@php
$mbl=str_replace("+88","","$mobile");
@endphp
                <input style="height: 45px;" name="user_mobile" type="text" placeholder="&#xf3cd;" class="form-control border-info placeicon fas" value="{{$mbl}}" readonly="">
@endif
              </div>
            </div>
          </div>

          <div class="form-group row justify-content-center px-3 loginForm">
            <div class="col-9 px-0">
              <!-- value="123456" -->
              <div class="inputField">
                <label class="inputTitle">Password</label>

                <input style="height: 45px;" name="password" type="text" placeholder="***" class="form-control border-info placeicon fas" required="">
              </div>
            </div>
          </div>

          <div class="form-group row justify-content-center px-3 loginForm">
            <div class="col-9 px-0">
              <!-- value="123456" -->
              <div class="inputField">
                <label class="inputTitle">Confirm Password</label>

                <input style="height: 45px;" name="confirm_password" type="text" placeholder="***" class="form-control border-info placeicon fas" required="">
              </div>
            </div>
          </div>
                            <!-- Password Input -->

                          <!-- CheckBox Forgot Password-->
                <!-- <div class="form-group row justify-content-center px-3">
                    <div class="col-9">
                        <div class="row">
                            <div class="col-12 px-0 text-right"> <span><a href="#" class="text-white">Forgot Password?</a></span> 
                            </div>
                        </div>
                    </div>
                </div> --> 
                         <!-- Log in Button -->
                <br>
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0"> 
                     <!--  <a href="" style="background-color: #ffffff;color: #CE367F;height: 45px;" type="button" class="btn  form-control border-info placeicon"><b>Log&nbsp;In</b></a> -->
                      <button type="submit" name="" style="background-color: #ffffff;color: #CE367F;height: 45px;" class="btn  form-control border-info placeicon">Submit</button>
                     </div>
                </div>
                <!-- <div class="form-group row justify-content-center px-3">
                    <div class="col-9">
                        <div class="row">
                            <div class="col-12 px-0 text-center"> <span class="text-dark">ave an account?&nbsp;&nbsp;<a href="{{route('surveyer_signUp')}}" class="text-white"><b>Sign&nbsp;Up</b></a></span> 

                            </div>
                        </div>
                    </div>
                </div> -->

            </form>
                   
         </div>
      </div>

    <div class="col-sm-1 float-center">
      <div class="">
      </div>
    </div>
  </div>
</div>


<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>

<script>
  $(document).ready(function () {
       $('.mobile_verify').on('click',function(){
          window.location.href = '<?php echo e( url( "/otp/verifications" ) ); ?>'; //  j route e pathaba
       });
    });
</script>

@endsection
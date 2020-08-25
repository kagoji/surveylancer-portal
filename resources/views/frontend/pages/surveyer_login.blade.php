@extends('frontend.layouts.login_signupApp')
@section('title', 'Login')
@section('content')
<!-- Page Content -->

<style>
  input[type="text"]::placeholder {

    text-align: right;
  }

  /*input[type="Password"]::placeholder {  
                  
                text-align: right; 
            }*/

  .field-icon {
    float: right;
    margin-left: -25px;
    margin-top: -35px;
    position: relative;
    z-index: 2;
  }
  
</style>

@php

     \Session::put('pre_login_url',\URL::previous());

@endphp


{{Session::get('publisher_id')}}
<div class="signInBody">
  <div class="container">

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
        
    <div class="row">
      <div class="col-sm-6 col-12 loginImg">
        <div class="mainContent">
          <h2 class="loginTitle">Welcome Back!</strong></h2>
          <h3 class="loginSubTitle" class="text-left">Do Survey and Earn Money from <span style="color: #CE367F;">Survey Lancer</span></h3>
          <div class="img">
            <img class="img-fluid" src="{{asset('frontend/image/Group 877.png')}}">
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-12 loginFormContent">

        <div>
          <br><br><br><br>
          <h2 style="color: #ffffff;text-align: center;"><strong>Sign In</strong></h2>
          <br><br><br>

          <!-- Container containing all contents -->
          @if(Session::has('conf_msg'))
          <div class="alert alert-danger">
            <strong>Invalid Login</strong>
          </div>
          @endif
          @if(Session::has('success_msg'))
          <div class="alert alert-danger">
            <strong>Sign up successful</strong>
          </div>
          @endif

          <form class="form-horizontal" role="form" method="POST" action="{{ url('apilogin') }}">
            <!-- Select Items -->
            {{ csrf_field() }}
            <!-- <div class="form-group row justify-content-center px-3">
                    <div class="col-11 px-0">
                      <select class="selectpicker form-control" name="user_type" data-live-search="true" required="">
                        <option data-tokens="ketchup mustard" value="surveyer">Surveyer</option>
                        <option data-tokens="ketchup mustard" value="surveyer">Participate</option>
                      </select>
                    </div>
                </div> -->
            <!-- User Name Input -->
            <div class="form-group row justify-content-center px-3 loginForm">
              <div class="col-11 px-0">
                <!-- value="01777777777" -->
                <div class="inputField">
                  <label class="inputTitle">Mobile</label>
                  <input name="mobile" type="text" placeholder="&#xf3cd;" class=" form-control border-info placeicon fas" required="">
                </div>
              </div>
            </div>
            <!-- Password Input -->
            <div class="form-group row justify-content-center px-3 loginForm">
              <div class="col-11 px-0">
                <!-- value="123456" -->
                <div class="inputField mb-0">
                  <label class="inputTitle">Password</label>
                  <!-- <input name="password" type="password" placeholder="Password&nbsp;&#xf06e;" class="form-control border-info fas" required=""> -->

                  <input id="myInput" type="password" class="form-control" name="password">
                  <span style="color: #ffffff;margin-right: 15px;" type="checkbox" onclick="myFunction()" class="fa fa-fw fa-eye  field-icon toggle-password"></span>
                </div>
              </div>
            </div>
            <!-- CheckBox Forgot Password-->
            <div class="form-group row justify-content-center px-3">
              <div class="col-11">
                <div class="row">
                  <div class="col-12 px-0 text-right"> <span class="donThave"><a href='/otp/verifications' class="text-white">Forgot Password?</a></span>
                  </div>
                </div>
              </div>
            </div>
            <!-- Log in Button -->
            <br>
            <div class="form-group row justify-content-center px-3">
              <div class="col-11 px-0">
                <!--  <a href="" style="background-color: #ffffff;color: #CE367F;height: 45px;" type="button" class="btn  form-control border-info placeicon"><b>Log&nbsp;In</b></a> -->
                <button type="submit" name="" class="btn form-control loginBtn">Log In</button>
              </div>
            </div>
            <div class="form-group row justify-content-center px-3">
              <div class="col-11">
                <div class="row">
                  <div class="col-12 px-0 text-center"> <span class="donThave">Don't have an account?&nbsp;&nbsp;<a href='/otp/verification'><b>Sign Up</b></a></span>

                  </div>
                </div>
              </div>
            </div>
            <div class="form-group row justify-content-center px-3">
              <div class="col-4 px-0">
                <a href="/" style="color: #CE367F;background-color: #cccccc;" class="btn form-control">HOME</a>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>



<script>
  function myFunction() {
    var x = document.getElementById("myInput");
    if (x.type === "password") {
      x.type = "text";
    } else {
      x.type = "password";
    }
  }
</script>
@endsection
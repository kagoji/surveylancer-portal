@extends('frontend.layouts.login_signupApp')
@section('title', 'OTP')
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

    <div class="row justify-content-center">
      <div class="col-sm-6">
      <div class="loginFormContent loginImg" style="border-radius: 12px;">

        <div class="col">
          <h2 style="color: #ffffff;text-align: center;"><strong>OTP Verification</strong></h2>
          <br>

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

      @if($user_mobile==null)
          <form class="form-horizontal" role="form" method="POST" action="{{ url('ForgetPasswordOTP_send') }}" autocomplete="off">
            {{ csrf_field() }}
            <div class="form-group row justify-content-center px-3 loginForm">
              <div class="col-11 px-0">
                <div class="inputField">
                  <p style="color: #ffffff;" >Enter Your 11 Digit Mobile Number</p>
                  <input name="user_mobile" type="text" placeholder="&#xf3cd;" class=" form-control border-info placeicon fas" required="" maxlength="11">
                </div>
              </div>
            </div>
            <div class="form-group row justify-content-center px-3">
              <div class="col-11 px-0">
                <button type="submit" name="" class="btn form-control loginBtn">Submit</button>
              </div>
            </div>
            <div class="form-group row justify-content-center px-3">
              <div class="col-12 px-0 text-center"> <span class="donThave"><a href="/"><b><i class="flaticon-back"></i> Go Back</b></a></span>
              </div>
            </div>
          </form>
      @endif

      @if($user_mobile)

          <form class="form-horizontal" role="form" method="POST" action="{{ url('ForgetPasswordOTP_verefy') }}" autocomplete="off">
            {{ csrf_field() }}
            

            <input name="user_mobile" type="text" placeholder="&#xf3cd;" class=" form-control border-info placeicon fas" required="" value="{{$user_mobile}}" hidden>



            <div class="form-group row justify-content-center px-3 loginForm">
              <div class="col-11 px-0">
                <div class="inputField">
                  <p style="color: #ffffff;" >Enter 4 digit OTP</p>
                  <input name="otp" type="text" placeholder="&#xf3cd;" class=" form-control border-info placeicon fas" required="">
                </div>
              </div>
            </div>
            <div class="form-group row justify-content-center px-3">
              <div class="col-11 px-0">
                <button type="submit" name="" class="btn form-control loginBtn">Submit</button>
              </div>
            </div>
            <div class="form-group row justify-content-center px-3">
              <div class="col-12 px-0 text-center"> <span class="donThave"><a href="/"><b><i class="flaticon-back"></i> Go Back</b></a></span>
              </div>
            </div>
          </form>

      @endif
      
        </div>
      </div>
    </div>
    </div>
  </div>
</div>


@endsection
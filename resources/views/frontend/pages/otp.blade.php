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
          <h2 style="color: #ffffff;text-align: center;"><strong>Sign Up</strong></h2>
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

          <!-- <form class="form-horizontal" role="form" method="POST" action="{{ url('apilogin') }}">
            <div class="form-group row justify-content-center px-3 loginForm">
              <div class="col-11 px-0">
                <div class="inputField">
                  <p style="color: #ffffff;" >Enter Mobile Number *</p>
                  <input name="mobile" type="text" placeholder="&#xf3cd;" class=" form-control border-info placeicon fas" required="">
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
          </form> -->

          <form class="form-horizontal" role="form" method="POST" action="{{ url('apilogin') }}">
            <div class="form-group row justify-content-center px-3 loginForm">
              <div class="col-11 px-0">
                <div class="inputField">
                  <p style="color: #ffffff;" >Enter OTP *</p>
                  <input name="mobile" type="text" placeholder="&#xf3cd;" class=" form-control border-info placeicon fas" required="">
                </div>
              </div>
            </div>
            <div class="form-group row justify-content-center px-3">
              <div class="col-11 px-0">
                <button type="submit" name="" class="btn form-control loginBtn">Verify code</button>
              </div>
            </div>
            <div class="form-group row justify-content-center px-3">
              <div class="col-12 px-0 text-center"> <span class="donThave"><a href="/"><b><i class="flaticon-back"></i> Go Back</b></a></span>
              </div>
            </div>
          </form>

        </div>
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
@extends('frontend.layouts.login_signupApp')
@section('title', 'Login')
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
        <h2 style="color: #333333;" class="text-left"><strong>Welcome Back!</strong></h2>
        <h3 style="color: #444444;" class="text-left">Do Survey and Earn Money from <span style="color: #CE367F;">Survey Lancer</span></h3>
        <img  style="width: 80%;" src="{{asset('frontend/image/Group 877.png')}}"><br><br>
      </div>
    </div>

    <div style="background-color: #CE367F;border-radius: 8px;" class="col-sm-5">

      <div style="">
        <br><br><br><br>
        <h2 style="color: #ffffff;text-align: center;"><strong>Sign In</strong></h2>
        <br><br><br>
        
    <!-- Container containing all contents -->
            <form class="form-horizontal">
                            <!-- Select Items -->
                <!-- <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <select class="selectpicker" data-live-search="true">
                        <option data-tokens="ketchup mustard">Surveyer</option>
                      </select>
                    </div>
                </div>  -->
                            <!-- User Name Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" type="text" placeholder="&#xf3cd; &nbsp; Mobile" class="form-control border-info placeicon fas"> 
                    </div>
                </div> 
                            <!-- Password Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" type="password" placeholder="&#xf06e; &nbsp; &#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;" class="form-control border-info fas"> 
                    </div>
                </div> 
                          <!-- CheckBox Forgot Password-->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9">
                        <div class="row">
                            <div class="col-12 px-0 text-right"> <span><a href="#" class="text-white">Forgot Password?</a></span> 
                            </div>
                        </div>
                    </div>
                </div> 
                         <!-- Log in Button -->
                <br>
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0"> <a href="{{route('profile')}}" style="background-color: #ffffff;color: #CE367F;height: 45px;" type="button" class="btn  form-control border-info placeicon"><b>Log&nbsp;In</b></a> </div>
                </div>
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9">
                        <div class="row">
                            <div class="col-12 px-0 text-center"> <span class="text-dark">Don't have an account?&nbsp;&nbsp;<a href="{{route('surveyer_signUp')}}" class="text-white"><b>Sign&nbsp;Up</b></a></span> 

                            </div>
                        </div>
                    </div>
                </div>
            </form>
                   
         </div>
      </div>

    <div class="col-sm-1 float-center">
      <div class="">
      </div>
    </div>
  </div>
</div>



@endsection
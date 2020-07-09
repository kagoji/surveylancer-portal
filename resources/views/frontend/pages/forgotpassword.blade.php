@extends('frontend.layouts.login_signupApp')
@section('title', 'Change Password')
@section('content')
<!-- Page Content -->
        <style> 
           
            input[type="text"]::placeholder {  
                  
                /* Firefox, Chrome, Opera */ 
                text-align: right; 
            } 
            input[type="Password"]::placeholder {  
                  
                /* Firefox, Chrome, Opera */ 
                text-align: right; 
            }
        </style> 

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
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                       <!-- value="01777777777" -->
                       <!-- <label>Mobile</label> -->
                      <input style="height: 45px;" name="user_mobile" type="text" placeholder="Mobile&nbsp;&#xf3cd;" class="form-control border-info placeicon fas" required=""> 
                    </div>
                </div> 
                            <!-- Password Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <!-- value="123456" -->
                      <input style="height: 45px;" name="password" type="password" placeholder="Password&nbsp;&#xf06e;" class="form-control border-info fas" required=""> 
                    </div>
                </div>  
                            <!-- Password Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <!-- value="123456" -->
                      <input style="height: 45px;" name="confirm_password" type="password" placeholder="Confirm Password&nbsp;&#xf06e;" class="form-control border-info fas" required=""> 
                    </div>
                </div> 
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



@endsection
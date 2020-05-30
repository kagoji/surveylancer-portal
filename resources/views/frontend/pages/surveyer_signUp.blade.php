@extends('frontend.layouts.login_signupApp')
@section('title', 'Sign Up')
@section('content')
<!-- Page Content -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>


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
        <h2 style="color: #333333;" class="text-left"><strong>Hello Welcome!</strong></h2>
        <h3 style="color: #444444;" class="text-left">Do Survey and Earn Money from <span style="color: #CE367F;">Survey Lancer</span></h3>
        <img  style="width: 80%;" src="{{asset('frontend/image/Group 877.png')}}"><br><br>
      </div>
    </div>

    <div style="background-color: #CE367F;border-radius: 8px;" class="col-sm-5">

      <div style="">
        <br><br>
        <h2 style="color: #ffffff;text-align: center;"><strong>Sign Up</strong></h2>
        <br><br>
        
    <!-- Container containing all contents -->

              @if(Session::has('conf_msg'))
                  <div class="alert alert-danger">
                        <strong>Invalid Sign Up</strong>
                  </div>
              @endif

            <form class="form-horizontal" role="form" method="POST" action="{{ url('apisignup') }}">
                            <!-- Select Items -->
                            {{ csrf_field() }}
                 <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="surveyer_name" type="text" placeholder="&#xf2bd; &nbsp; Name" class="form-control border-info placeicon fas"> 
                    </div>
                </div> 
                            <!-- User Name Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="surveyer_mobile" type="text" placeholder="&#xf3cd; &nbsp; Mobile" class="form-control border-info placeicon fas"> 
                    </div>
                </div> 
                            <!-- Password Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="surveyer_email" type="text" placeholder="&#xf674; &nbsp; Email" class="form-control border-info fas"> 
                    </div>
                </div>
                            <!-- Select Items -->
                 <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      
                      <div class="dropdown">
                        <button style="text-align: left;height: 45px;" class="btn form-control dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          Age
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                          <a class="dropdown-item" href="#">18-25</a>
                          <a class="dropdown-item" href="#">25-40</a>
                          <a class="dropdown-item" href="#">40+</a>
                        </div>
                      </div>

                      <!-- <input style="height: 45px;" name="surveyer_age" type="text" placeholder="&#xf1ab; &nbsp; Age" class="form-control border-info placeicon fas">  -->
                    </div>
                </div> 
                            <!-- User Name Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="surveyer_join_date" type="date" placeholder="&#xf073; &nbsp; Join Date" class="form-control border-info placeicon fas"> 
                    </div>
                </div> 
                            <!-- Password Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="surveyer_district" type="text" placeholder="Distic" class="form-control border-info fas"> 
                    </div>
                </div>
                            <!-- Select Items -->
                 <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="surveyer_post_code" type="text" placeholder="Postalcode" class="form-control border-info placeicon fas"> 
                    </div>
                </div> 
                            <!-- User Name Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="surveyer_address" type="text" placeholder="Address" class="form-control border-info placeicon fas"> 
                    </div>
                </div> 
                            <!-- Password Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="surveyer_nid" type="text" placeholder="NID" class="form-control border-info fas"> 
                    </div>
                </div>
                            <!-- Select Items -->
                 <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">


                      <div class="dropdown">
                        <button style="text-align: left;height: 45px;" class="btn form-control dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          Gender
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                          <a class="dropdown-item" href="#">Male</a>
                          <a class="dropdown-item" href="#">Female</a>
                        </div>
                      </div>

                      <!-- <input style="height: 45px;" name="surveyer_gender" type="text" placeholder="Gender" class="form-control border-info placeicon fas">  -->
                    </div>
                </div> 
                            <!-- User Name Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">


                      <div class="dropdown">
                        <button style="text-align: left;height: 45px;" class="btn form-control dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          Religion
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                          <a class="dropdown-item" href="#">Islam</a>
                          <a class="dropdown-item" href="#">Hindu</a>
                        </div>
                      </div>

                      <!-- <input style="height: 45px;" name="surveyer_religion" type="text" placeholder="Religion" class="form-control border-info placeicon fas">  -->
                    </div>
                </div> 
                            <!-- Password Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="surveyer_occupation" type="text" placeholder="Occupation" class="form-control border-info fas"> 
                    </div>
                </div>
                            <!-- Select Items -->
                 <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="surveyer_zone" type="text" placeholder="Zone" class="form-control border-info placeicon fas"> 
                    </div>
                </div> 
                            <!-- Password Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="password" type="password" placeholder="&#xf06e; &nbsp; &#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;" class="form-control border-info fas"> 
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
                    <div class="col-9 px-0"> 
                      <!-- <a href="{{route('profile')}}" style="background-color: #ffffff;color: #CE367F;height: 45px;" name="" type="button" class="btn  form-control border-info placeicon"><b>Sign&nbsp;Up</b></a> -->
                      <button type="submit" name="" style="background-color: #ffffff;color: #CE367F;height: 45px;" class="btn  form-control border-info placeicon">Sign&nbsp;Up</button> 
                    </div>
                </div>
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9">
                        <div class="row">
                            <div class="col-12 px-0 text-center"> <span class="text-dark">Already have an account?&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" class="text-white"><b>Sign&nbsp;In</b></a></span> 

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
<br>


@endsection
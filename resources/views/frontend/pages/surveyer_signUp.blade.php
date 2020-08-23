@extends('frontend.layouts.login_signupApp')
@section('title', 'Sign Up')
@section('content')
<!-- Page Content -->
<style>
  input[type="text"]::placeholder {

    text-align: right;
  }

  input[type="Password"]::placeholder {

    text-align: right;
  }

  .field-icon {
    float: right;
    margin-left: -25px;
    margin-top: -35px;
    position: relative;
    z-index: 2;
  }

  /*.container{
  padding-top:50px;
  margin: auto;
}*/
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>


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
          <br><br>
          <h2 style="color: #ffffff;text-align: center;"><strong>Sign Up</strong></h2>
          <br><br>

          <!-- Container containing all contents -->

          @if(Session::has('conf_msg'))
          <div class="alert alert-danger">
            <strong>Invalid Sign Up</strong>
          </div>
          @endif

          @if(Session::has('success_msg'))
          <div class="alert alert-danger">
            <strong>Sign up successful</strong>
          </div>
          @endif

          <form class="form-horizontal signUpForm" role="form" method="POST" action="{{ url('apisignup') }}">
            <!-- Select Items -->
            {{ csrf_field() }}


            <div class="form-group row justify-content-center px-3 loginForm">
              <div class="col-11 px-0">
                <!-- value="123456" -->
                <div class="inputField">
                  <label class="inputTitle">Type</label>

                  <select name="surveyer_type" id="seeAnotherFieldGroup" class="form-control border-info fas" required>
                    <option value="0">Select Survey type</option>
                    <option value="no">Freelancer</option>
                    <option value="yes">Surveyer</option>
                  </select>
                </div>
              </div>
            </div>

                  @php
                        $mobile=str_replace("+88","","$mobile");
                        $mobile=base64_decode($mobile);
                        
                        $str_count=strlen($mobile);

                    if($str_count==14){

                          $mobile=substr($mobile, -11);

                    }else{

                          header("Location: http://surveylancer.com/");
                          exit();
                    }
                  @endphp

            <div class="form-group row justify-content-center px-3 loginForm">
              <div class="col-11 px-0">
                <!-- value="123456" -->
                <div class="inputField">
                  <label class="inputTitle">Mobile</label>

                  <input name="surveyer_mobile" type="text" placeholder="&#xf3cd;" class="form-control border-info placeicon fas" value="{{$mobile}}" readonly>
                </div>
              </div>
            </div>
                  
                  

            <!-- Password Input -->
            <div class="form-group row justify-content-center px-3 loginForm">
              <div class="col-11 px-0">
                <!-- value="123456" -->
                <div class="inputField">
                  <label class="inputTitle">Name</label>

                  <input name="surveyer_name" type="text" placeholder="&#xf2bd;" class="form-control border-info placeicon fas" required>
                </div>
              </div>
            </div>

            <div class="form-group row justify-content-center px-3 loginForm">
              <div class="col-11 px-0">
                <!-- value="123456" -->
                <div class="inputField">
                  <label class="inputTitle">Email</label>

                  <input name="surveyer_email" type="text" placeholder="&#xf674;" class="form-control border-info fas" >
                </div>
              </div>
            </div>

            <div class="form-group" id="otherFieldGroupDiv">

              <!-- Select Items -->
              <div class="form-group row justify-content-center px-3 loginForm">
                <div class="col-11 px-0">
                  <div class="inputField">
                    <label class="inputTitle">Age</label>

                    <select name="surveyer_age" id="cars" class="form-control border-info fas" >
                      <option value="">&nbsp;Please Select a Type</option>
                      <option value="0-18">0-18</option>
                      <option value="19-25">19-25</option>
                      <option value="26-35">26-35</option>
                      <option value="36-50">36-50</option>
                      <option value="50-100">50-100</option>
                    </select>

                  </div>
                </div>
              </div>

                    <input hidden name="surveyer_join_date" type="date" placeholder="&#xf073; &nbsp; Join Date" class="form-control border-info placeicon fas" >
                 
              <div class="form-group row justify-content-center px-3 loginForm">
                <div class="col-11 px-0">
                  <div class="inputField">
                    <label class="inputTitle">District</label>

                    <select name="surveyer_district" id="cars" class="form-control border-info fas" >
                      <option value="">Select District</option>

                      @if(!empty($all_district))
                      @foreach($all_district as $key =>$list)
                          <option value="{{$list}}">{{$list}}</option>
                      @endforeach
                      @endif
                      <!-- <option value="Bagerhat">Bagerhat</option>
                      <option value="Barguna">Barguna</option>
                      <option value="Barishal">Barishal</option>
                      <option value="Bandarban">Bandarban</option>
                      <option value="Bhola">Bhola</option>
                      <option value="Bogura">Bogura</option>
                      <option value="Brahmanbaria">Brahmanbaria</option>
                      <option value="Chuadanga">Chuadanga</option>
                      <option value="Chandpur">Chandpur</option>
                      <option value="Chattogram">Chattogram</option>
                      <option value="Cumilla">Cumilla</option>
                      <option value="Coxsbazar">Coxsbazar</option>
                      <option value="Chapainawabganj">Chapainawabganj</option>
                      <option value="Dhaka">Dhaka</option>
                      <option value="Dinajpur">Dinajpur</option>
                      <option value="Faridpur">Faridpur</option>
                      <option value="Feni">Feni</option>
                      <option value="Gazipur">Gazipur</option>
                      <option value="Gaibandha">Gaibandha</option>
                      <option value="Gopalganj">Gopalganj</option>
                      <option value="Habiganj">Habiganj</option>
                      <option value="Jamalpur">Jamalpur</option>
                      <option value="Joypurhat">Joypurhat</option>
                      <option value="Jhalokati">Jhalokati</option>
                      <option value="Jashore">Jashore</option>
                      <option value="Jhenaidah">Jhenaidah</option>
                      <option value="Khulna">Khulna</option>
                      <option value="Kushtia">Kushtia</option>
                      <option value="Kishoreganj">Kishoreganj</option>
                      <option value="Kurigram">Kurigram</option>
                      <option value="Khagrachhari">Khagrachhari</option>
                      <option value="Lakshmipur">Lakshmipur</option>
                      <option value="Lalmonirhat">Lalmonirhat</option>
                      <option value="Madaripur">Madaripur</option>
                      <option value="Manikganj">Manikganj</option>
                      <option value="Munshiganj">Munshiganj</option>
                      <option value="Mymensingh">Mymensingh</option>
                      <option value="Moulvibazar">Moulvibazar</option>
                      <option value="Magura">Magura</option>
                      <option value="Meherpur">Meherpur</option>
                      <option value="Narail">Narail</option>
                      <option value="Narayanganj">Narayanganj</option>
                      <option value="Naogaon">Naogaon</option>
                      <option value="Natore">Natore</option>
                      <option value="Narsingdi">Narsingdi</option>
                      <option value="Netrokona">Netrokona</option>
                      <option value="Nilphamari">Nilphamari</option>
                      <option value="Noakhali">Noakhali</option>
                      <option value="Panchagarh">Panchagarh</option>
                      <option value="Pabna">Pabna</option>
                      <option value="Patuakhali">Patuakhali</option>
                      <option value="Pirojpur">Pirojpur</option>
                      <option value="Rajbari">Rajbari</option>
                      <option value="Rajshahi">Rajshahi</option>
                      <option value="Rangpur">Rangpur</option>
                      <option value="Rangamati">Rangamati</option>
                      <option value="Sirajgonj">Sirajgonj</option>
                      <option value="Shariatpur">Shariatpur</option>
                      <option value="Sherpur">Sherpur</option>
                      <option value="Sunamganj">Sunamganj</option>
                      <option value="Sylhet">Sylhet</option>
                      <option value="Satkhira">Satkhira</option>
                      <option value="Tangail">Tangail</option>
                      <option value="Thakurgaon">Thakurgaon</option> -->

                    </select>

                  </div>
                </div>
              </div>

              <div class="form-group row justify-content-center px-3 loginForm">
                <div class="col-11 px-0">
                  <!-- value="123456" -->
                  <div class="inputField">
                    <label class="inputTitle">Postalcode</label>

                    <input name="surveyer_post_code" type="text" class="form-control border-info placeicon fas" >
                  </div>
                </div>
              </div>

              <div class="form-group row justify-content-center px-3 loginForm">
                <div class="col-11 px-0">
                  <!-- value="123456" -->
                  <div class="inputField">
                    <label class="inputTitle">Address</label>

                    <input name="surveyer_address" type="text" class="form-control border-info placeicon fas" >
                    <!-- <textarea class="userInput" name="surveyer_address" class="form-control border-info placeicon fas" rows="3"></textarea> -->
                  </div>
                </div>
              </div>

              <div class="form-group row justify-content-center px-3 loginForm">
                <div class="col-11 px-0">
                  <!-- value="123456" -->
                  <div class="inputField">
                    <label class="inputTitle">NID</label>

                    <input name="surveyer_nid" type="text" class="form-control border-info fas" >
                  </div>
                </div>
              </div>

              <div class="form-group row justify-content-center px-3 loginForm">
                <div class="col-11 px-0">
                  <!-- value="123456" -->
                  <div class="inputField">
                    <label class="inputTitle">Gender</label>

                    <select name="surveyer_gender" id="cars" class="form-control border-info fas" >
                      <option value="">Select Your Gender</option>
                      <option value="Male">Male</option>
                      <option value="Female">Female</option>
                      <option value="Others">Others</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="form-group row justify-content-center px-3 loginForm">
                <div class="col-11 px-0">
                  <!-- value="123456" -->
                  <div class="inputField">
                    <label class="inputTitle">Religion</label>

                    <select name="surveyer_religion" id="cars" class="form-control border-info fas" >
                      <option value="">&nbsp;Please Select Your Religion</option>
                      <option {{(old('participate_religion')== "islam") ? "selected" :''}}  value="islam">Islam</option>
                      <option {{(old('participate_religion')== "christianity") ? "selected" :''}} value="christianity">Christianity</option>
                      <option {{(old('participate_religion')== "hinduism") ? "selected" :''}} value="hinduism">Hinduism</option>
                      <option {{(old('participate_religion')== "buddhism") ? "selected" :''}} value="buddhism">Buddhism</option>

                    </select>
                  </div>
                </div>
              </div>

              <div class="form-group row justify-content-center px-3 loginForm">
                <div class="col-11 px-0">
                  <!-- value="123456" -->
                  <div class="inputField">
                    <label class="inputTitle">Occupation</label>

                    <select name="surveyer_occupation" id="cars" class="form-control border-info fas" >
                      <option value="">&nbsp;Please Select Your Occupation</option>
                      <option value="student">Student</option>
                      <option value="teacher">Teacher</option>
                      <option value="business">Business</option>
                      <option value="govt-service">Govt. Service</option>
                      <option value="private-service">Private Service</option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- <div class="form-group row justify-content-center px-3 loginForm">
                <div class="col-11 px-0">
                  <div class="inputField">
                    <label class="inputTitle">Zone</label>

                    <input name="surveyer_zone" type="text" class="form-control border-info placeicon fas" >
                  </div>
                </div>
              </div> -->

              <!-- Password Input -->
            </div>



            <div class="form-group row justify-content-center px-3 loginForm">
              <div class="col-11 px-0">
                <!-- value="123456" -->
                <div class="inputField mb-0">
                  <label class="inputTitle">Password</label>
                  <!-- <input name="password" type="password" placeholder="Password&nbsp;&#xf06e;" class="form-control border-info fas" > -->

                  <input required id="myInput" type="password" class="form-control" name="password" >
                  <span style="color: #ffffff;margin-right: 15px;" type="checkbox" onclick="myFunction()" class="fa fa-fw fa-eye  field-icon toggle-password"></span>
                </div>
              </div>
            </div>

            <div class="form-group row justify-content-center px-3">
              <div class="col-11">
                <div class="row">
                  <div class="col-12 px-0 text-right"> <span class="donThave"><a href="{{route('forgotpassword')}}" class="text-white">Forgot Password?</a></span>
                  </div>
                </div>
              </div>
            </div>
            <!-- Log in Button -->

            <!-- <div class="form-group row justify-content-center px-3">
                    <div class="col-11 px-0">
                      <input name="password" type="password" placeholder="&#xf06e; &nbsp; &#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;" class="form-control border-info fas" > 
                    </div>
                </div>  -->
            <!-- CheckBox Forgot Password-->
            <!-- <div class="form-group row justify-content-center px-3">
                    <div class="col-11">
                        <div class="row">
                            <div class="col-12 px-0 text-right"> <span><a href="#" class="text-white">Forgot Password?</a></span> 
                            </div>
                        </div>
                    </div>
                </div>  -->
            <!-- Log in Button -->
            <br>
            <div class="form-group row justify-content-center px-3">
              <div class="col-11 px-0">
                <!-- <a href="{{route('profile')}}" style="background-color: #ffffff;color: #CE367F;height: 45px;" name="" type="button" class="btn  form-control border-info placeicon"><b>Sign&nbsp;Up</b></a> -->
                <button type="submit" name="" class="btn  form-control loginBtn">Sign Up</button>
              </div>
            </div>
            <div class="form-group row justify-content-center px-3">
              <div class="col-11">
                <div class="row">
                  <div class="col-12 px-0 text-center"> <span class="donThave">Already have an account?&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" ><b>Sign In</b></a></span>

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


<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.6/js/bootstrap.min.js"></script>
<!-- <script src="hide-show-fields-form.js"></script> -->
<script type="text/javascript">
  $("#seeAnotherFieldGroup").change(function() {
    if ($(this).val() == "yes") {
      $('#otherFieldGroupDiv').show();
      $('#otherField1').attr('required', '');
      $('#otherField1').attr('data-error', 'This field is required.');
      $('#otherField2').attr('required', '');
      $('#otherField2').attr('data-error', 'This field is required.');
    } else {
      $('#otherFieldGroupDiv').hide();
      $('#otherField1').removeAttr('required');
      $('#otherField1').removeAttr('data-error');
      $('#otherField2').removeAttr('required');
      $('#otherField2').removeAttr('data-error');
    }
  });
  $("#seeAnotherFieldGroup").trigger("change");
</script>

<script>
  $(document).ready(function() {
    $('.mobile_verify').on('click', function() {
      window.location.href = '<?php echo e(url("/otp/verification")); ?>'; //  j route e pathaba
    });
  });
</script>

@endsection
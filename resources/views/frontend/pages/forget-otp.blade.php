@extends('frontend.layouts.login_signupApp')
@section('title', 'ForgetOTP')
@section('content')
<!-- Page Content -->

<style>
  input[type="text"]::placeholder {

    text-align: right;
  }
  .field-icon {
    float: right;
    margin-left: -25px;
    margin-top: -35px;
    position: relative;
    z-index: 2;
  }
</style>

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
      <div class="col-sm-5">
      <div class="loginFormContent loginImg" style="border-radius: 12px;">

        <div class="col">
          <h2 style="color: #ffffff;text-align: center;"><strong>Verification</strong></h2>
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

      @if(!\Session::has('user_forget_otp_mobile'))

          <form class="form-horizontal" role="form" method="POST" action="{{ url('/survey-forget-otp-send')}}" autocomplete="off">
            {{ csrf_field() }}
            <div class="form-group row justify-content-center px-3 loginForm">
              <div class="col-11 px-0">
                <div class="inputField">
                  @php if(isset($errormessage)){ @endphp
                     <p style="color: #ffffff;" >{{ $errormessage }}</p>
                  @php }else{ @endphp
                    <p style="color: #ffffff;" >Enter Your 11 Digit Mobile Number</p>
                  @php } @endphp
                  <input name="user_mobile" type="number" oninput="limitDigitsNumber(this)" placeholder="&#xf3cd;" class=" form-control border-info placeicon fas" required="" maxlength="11">
                </div>
              </div>
            </div>
            <div class="form-group row justify-content-center px-3">
              <div class="col-11 px-0">
                <button type="submit" name="" class="btn form-control loginBtn">Submit</button>
              </div>
            </div>
            <div class="form-group row justify-content-center px-3">
              <div class="col-12 px-0 text-center"> <span class="donThave"><a href="{{route('survey-login')}}"><b><i class="flaticon-back"></i> Go Back</b></a></span>
              </div>
            </div>
          </form>

    @else
          <form class="form-horizontal" role="form" method="POST" action="{{ url('/survey-forget-otp-verify') }}">
            {{ csrf_field() }}


            <input name="user_mobile" type="text" placeholder="&#xf3cd;" class=" form-control border-info placeicon fas" required="" value="{{\Session::has('user_forget_otp_mobile')?\Session::get('user_forget_otp_mobile'):''}}" hidden>

            <div class="form-group row justify-content-center px-3 loginForm">
              <div class="col-11 px-0">
                <div class="inputField">

                  @php if(isset($errormessage)){ @endphp
                     <p style="color: #ffffff;" >{{ $errormessage }}</p>
                  @php }else{ @endphp
                    <p style="color: #ffffff;" >Enter the 4 digit code we sent you.</p>
                  @php } @endphp

                  <input name="otp" type="number" oninput="limitDigitsOtp(this)" class=" form-control border-info placeicon fas" required="">
                </div>
              </div>
            </div>
            <div class="form-group row justify-content-center px-3">
              <div class="col-11 px-0">
                <button type="submit" name="" class="btn form-control loginBtn">Submit</button>
              </div>
            </div>
          </form>

            <form class="form-horizontal" role="form" method="POST" action="{{ url('/survey-forget-otp-send') }}" autocomplete="off">
            {{ csrf_field() }}

                <input name="user_mobile" type="text" id="otpMobileNum" placeholder="&#xf3cd;" class=" form-control border-info placeicon fas" required="" value="{{\Session::has('user_forget_otp_mobile')?\Session::get('user_forget_otp_mobile'):''}}" hidden>

                <div class="form-group row justify-content-center px-3"> <span style="color: white; font-weight: 600" id="countdown" class="countdown"></span>
                  <div class="col-12 px-0 text-center"> <button type="submit" name="" id="resendOtp">Resend CODE</button>
                  </div>
                </div>

            </form>

            <div class="form-group row justify-content-center px-3">
              <div class="col-12 px-0 text-center"> <span class="donThave"><a href="{{route('survey-login')}}"><b><i class="flaticon-back"></i> Back</b></a></span>
              </div>
            </div>


@endif
        </div>
      </div>
    </div>
    </div>
  </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>


<script>
  $(document).ready(function(){
      var realOtpTime = '';
  var mob = $("#otpMobileNum").val();
      $.ajax({ 
      url: '/otp-time-count',
      method: 'GET',
      data: {
          mobile: mob
      },
      success: function(response) {
          // alert(response.message); // Display success message
          console.log(response); // Log the returned data
          var realOtpTime = response;

          var timer1 = "0:00";
      // var timer2 = "3:01";
      var timer2 = realOtpTime;
      var interval = setInterval(function() {


          var timer = timer2.split(':');
          //by parsing integer, I avoid all extra string processing
          var minutes = parseInt(timer[0], 10);
          var seconds = parseInt(timer[1], 10);
          --seconds;
          minutes = (seconds < 0) ? --minutes : minutes;
          if (minutes == 0 && seconds == 0) clearInterval(interval);
          seconds = (seconds < 0) ? 59 : seconds;
          seconds = (seconds < 10) ? '0' + seconds : seconds;
          // minutes = (minutes < 10) ?  minutes : minutes;
          $('.countdown').html(minutes + ':' + seconds);
          timer2 = minutes + ':' + seconds;
      }, 1000);

      setInterval(function() {
          if(timer2 == timer1) {
              // alert('ok');
              $('#countdown').hide();
              $('#resendOtp').show();
          }
          $('.countdown').html(timer2);
      }, 1000);


          // if(response=='expired'){
          //     $('#countdown').hide();
          //     $('#re-send').show();             
          // }else{
          //     $('#re-send').hide();
          //     $('#countdown').show();        

          // }
      },
      error: function(xhr, status, error) {
          console.error(xhr.responseText); // Handle errors
      }
      });

      console.log(realOtpTime);

      

  });
</script>


<script>

$(document).ready(function(){
  var mob = $("#otpMobileNum").val();
    $.ajax({ 
      url: '/otp-time-review',
      method: 'GET',
      data: {
          mobile: mob
      },
      success: function(response) {
          // alert(response.message); // Display success message
          console.log(response); // Log the returned data
          if(response=='expired'){
            $('#countdown').hide();
            $('#resendOtp').show();             
          }else{
            $('#resendOtp').hide();
            $('#countdown').show();        
          }
      },
      error: function(xhr, status, error) {
          console.error(xhr.responseText); // Handle errors
      }
    });
});




function limitDigitsOtp(element) {
      if (element.value.length > 4) {
          element.value = element.value.slice(0, 4);
      }
  }

  function limitDigitsNumber(element) {
      if (element.value.length > 11) {
          element.value = element.value.slice(0, 11);
      }
  }

  
  // var timer1 = "0:00";
  // var timer2 = "3:01";
  // // var timer2 = "0:10";
  // var interval = setInterval(function() {


  //   var timer = timer2.split(':');
  //   //by parsing integer, I avoid all extra string processing
  //   var minutes = parseInt(timer[0], 10);
  //   var seconds = parseInt(timer[1], 10);
  //   --seconds;
  //   minutes = (seconds < 0) ? --minutes : minutes;
  //   if (minutes == 0 && seconds == 0) clearInterval(interval);
  //   seconds = (seconds < 0) ? 59 : seconds;
  //   seconds = (seconds < 10) ? '0' + seconds : seconds;
  //   // minutes = (minutes < 10) ?  minutes : minutes;
  //   $('.countdown').html(minutes + ':' + seconds);
  //   timer2 = minutes + ':' + seconds;
  // }, 1000);

  // setInterval(function() {
  //   if(timer2 == timer1) {
  //     // alert('ok');
  //     // $('#countdown').hide();
  //     // $('#re-send').show();
  //     // $('.resendOtp').show();

  //     $("#countdown").css("display", "none");
  //     $("#resendOtp").css("display", "inline-block");
  //   }
  //   $('.countdown').html(timer2);
  // }, 1000);
</script>

@endsection

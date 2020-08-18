@extends('frontend.layouts.login_signupApp')
@section('title', 'Verify')
@section('content')
<!-- Page Content -->

    <!--*******************error message************************-->
      <br><br><br><br><br>
<div style="background-color: #F8F2F3;" class="container shadow p-3 mb-5 rounded">



    <div class="row">
        <div class="col-12 message-box">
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

            @if(Session::has('errormessage'))
                <div class="alert alert-danger" role="alert">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    {{ Session::get('errormessage') }}
                </div>
            @endif
        </div>
    </div>

    <!--**********************end error message*******************-->

    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <h3 align="center"><strong>OTP Verification</strong></h3>
                <div class="col-md-12">
                    <form>
                        <label><strong>Mobile Number<span class="symbol required-sign">*</span></strong></label>
                        <input type="text" id="number" class="form-control" placeholder="+880********" value="+880">
                        <div id="recaptcha-container"></div><br>
                        <button style="background-color: #5cb85c;color: #ffffff;" type="button" onclick="phoneAuth();" class="btn btn-block common_background btn-lg">SendCode</button>
                    </form>

                </div><br>

                <div class="col-md-12">

                    <form>
                        <label><strong>Please Give The Correct OTP<span class="symbol required-sign">*</span></strong></label>
                        <input type="text" id="verificationCode" class="form-control" placeholder="Enter verification code"><br>
                        <button style="background-color: #5cb85c;color: #ffffff;" type="button" onclick="codeverify();"  class="btn btn-block common_background btn-lg">Verify code</button>
                    </form>

                </div><br>

        </div>
        <div class="col-md-3"></div>
    </div>
</div>


<!-- The core Firebase JS SDK is always required and must be listed first -->
<script src="https://www.gstatic.com/firebasejs/7.16.1/firebase-app.js"></script>

<!-- TODO: Add SDKs for Firebase products that you want to use
     https://firebase.google.com/docs/web/setup#available-libraries -->

<script src="https://www.gstatic.com/firebasejs/7.16.0/firebase-auth.js"></script>

<script src="https://www.gstatic.com/firebasejs/7.16.0/firebase-database.js"></script>

<script>
  // Your web app's Firebase configuration
  var firebaseConfig = {
    apiKey: "AIzaSyDfVwHzWUYfR7HnQTEsTAGHAjj5GXbNbqE",
    authDomain: "surveylancer-web.firebaseapp.com",
    databaseURL: "https://surveylancer-web.firebaseio.com",
    projectId: "surveylancer-web",
    storageBucket: "surveylancer-web.appspot.com",
    messagingSenderId: "67177198136",
    appId: "1:67177198136:web:9567ce31851e969bfeaccd",
    measurementId: "G-R5T62PRJ1C"
  };
  // Initialize Firebase
  firebase.initializeApp(firebaseConfig);
  firebase.analytics();
</script>

<!-- <script>
  // Your web app's Firebase configuration
  var firebaseConfig = {
    apiKey: "AIzaSyAPniJASS0GdNERrlUh6pXG4_IjHhaEmsI",
    authDomain: "surveylancer-a1d09.firebaseapp.com",
    databaseURL: "https://surveylancer-a1d09.firebaseio.com",
    projectId: "surveylancer-a1d09",
    storageBucket: "surveylancer-a1d09.appspot.com",
    messagingSenderId: "986341320373",
    appId: "1:986341320373:web:f831ce1db11db3619580fc"
  };
  // Initialize Firebase
  firebase.initializeApp(firebaseConfig);
</script> -->




<script>

    // var site_url = $('.site_url').val();
    var site_url = "<?php echo 'http://surveylancer.com/' ?>";
    var number;
    window.onload=function () {
        render();
    };
    function render() {

        /*window.recaptchaVerifier=new firebase.auth.RecaptchaVerifier('recaptcha-container');
        recaptchaVerifier.render();*/

        window.recaptchaVerifier = new firebase.auth.RecaptchaVerifier(
            "recaptcha-container",
            {
              size: "invisible",
              callback: function(response) {
                submitPhoneNumberAuth();
              }
            }
        );
    }
    function phoneAuth() {
        //get the number
        number=document.getElementById('number').value;
        //phone number authentication function of firebase
        //it takes two parameter first one is number,,,second one is recaptcha

        firebase.auth().signInWithPhoneNumber(number,window.recaptchaVerifier).then(function (confirmationResult) {
            //s is in lowercase
            window.confirmationResult=confirmationResult;
            coderesult=confirmationResult;
            console.log(coderesult);
            alert("Message sent successfully");
            /*$('.message-box').html('<div class="alert alert-success alert-dismissible">\n' +
                                '<a href="location.reload();" class="close" data-dismiss="alert" aria-label="close">&times;</a>\n' +
                                '<strong>Success! </strong> Message sent successfully.</div>');*/

        }).catch(function (error) {
            alert(error.message);
            /*$('.message-box').html('<div class="alert alert-danger alert-dismissible">\n' +
                                '<a href="location.reload();" class="close" data-dismiss="alert" aria-label="close">&times;</a>\n' +error.message+ '</div>');*/
        });


    }


    function codeverify() {
        var code=document.getElementById('verificationCode').value;
        coderesult.confirm(code).then(function (result) {
            // alert("Successfully registered");
            /*$('.message-box').html('<div class="alert alert-success alert-dismissible">\n' +
                                '<a href="location.reload();" class="close" data-dismiss="alert" aria-label="close">&times;</a>\n' +
                                '<strong>Success! </strong> Successfully registered.</div>');*/
            var user=result.user;
            console.log(user);
            
            $_SESSION['verified_mobile']=$mobile;
            window.location.href = site_url+"/final/redirect/page-";
        }).catch(function (error) {
            alert(error.message);
             /*$('.message-box').html('<div class="alert alert-danger alert-dismissible">\n' +
                                '<a href="location.reload();" class="close" data-dismiss="alert" aria-label="close">&times;</a>\n' +error.message+ '</div>');*/
        });
    }

</script>



@endsection
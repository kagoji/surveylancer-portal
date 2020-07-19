<!DOCTYPE html>
<html lang="en">
<head>
 <title>Bootstrap Example</title>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://code.getmdl.io/1.1.3/material.orange-indigo.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<script src="https://code.getmdl.io/1.1.3/material.min.js"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
</head>
<body>
    <!--*******************error message************************-->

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
            <h3 align="center"><strong> OTP Verification</strong></h3>
                <div class="col-md-12">
                    <form>
                        <label><strong>Mobile Number<span class="symbol required-sign">*</span></strong></label>
                        <input type="text" id="number" class="form-control" placeholder="+880********" value="+880">
                        <div id="recaptcha-container"></div><br>
                        <button type="button" onclick="phoneAuth();" class="btn btn-block common_background btn-lg">SendCode</button>
                    </form>

                </div><br>

                <div class="col-md-12">

                    <form>
                        <label><strong>Please Give The Correct OTP<span class="symbol required-sign">*</span></strong></label>
                        <input type="text" id="verificationCode" class="form-control" placeholder="Enter verification code"><br>
                        <button type="button" onclick="codeverify();"  class="btn btn-block common_background btn-lg">Verify code</button>
                    </form>

                </div><br>

        </div>
        <div class="col-md-3"></div>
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
</script>




<script>

    // var site_url = $('.site_url').val();
    var site_url = "<?php echo 'http://localhost:8089/' ?>";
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
            alert("Successfully registered");
            /*$('.message-box').html('<div class="alert alert-success alert-dismissible">\n' +
                                '<a href="location.reload();" class="close" data-dismiss="alert" aria-label="close">&times;</a>\n' +
                                '<strong>Success! </strong> Successfully registered.</div>');*/
            var user=result.user;
            console.log(user);
            window.location.href = site_url+"/final/redirect/page-"+number;
        }).catch(function (error) {
            alert(error.message);
             /*$('.message-box').html('<div class="alert alert-danger alert-dismissible">\n' +
                                '<a href="location.reload();" class="close" data-dismiss="alert" aria-label="close">&times;</a>\n' +error.message+ '</div>');*/
        });
    }

</script>


</body>
</html>

@extends('frontend.layouts.CommonApp')
@section('title', 'Profile')
@section('content')
<!-- Page Content -->

@php

if(Session::get('user_role')=='surveyer'){
$profile_image=$profileData->surveyer_profile_image;
$profile_name=$profileData->surveyer_name;
$profile_mobile=$profileData->surveyer_mobile;
$profile_gender=$profileData->participate_gender;
$profile_age=$profileData->participate_age;
$profile_religion=$profileData->participate_religion;
$profile_occupation=$profileData->participate_occupation;
$profile_email=$profileData->surveyer_email;
$profile_district=$profileData->surveyer_district;
$profile_nid=$profileData->surveyer_nid;
$profile_post_code=$profileData->surveyer_post_code;
$profile_address=$profileData->surveyer_address;
$profile_zone=$profileData->surveyer_zone;

}
if(Session::get('user_role')=='participate'){
$profile_image=$profileData->participate_profile_image;
$profile_name=$profileData->participate_name;
$profile_mobile=$profileData->participate_mobile;
$profile_gender=$profileData->participate_gender;
$profile_age=$profileData->participate_age;
$profile_religion=$profileData->participate_religion;
$profile_occupation=$profileData->participate_occupation;
$profile_email=$profileData->participate_email;
$profile_district=$profileData->participate_district;
$profile_nid=$profileData->participate_nid;
$profile_post_code=$profileData->participate_post_code;
$profile_address=$profileData->participate_address;
$profile_zone=$profileData->participate_zone;
}


@endphp


<!-- ////////////MODAL////////////// -->

  <div style="margin-top: 70px;" class="modal fade myModal" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div style="background-color: #CE367F;color: #ffffff;" class="modal-header align-items-center">
          <button type="button" class="close " data-dismiss="modal">&times;</button>
          <h4 class="modal-title">History Details</h4>
        </div>
        <div class="modal-body">
          <div class="show_table"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
<!-- ////////////MODAL////////////// -->



<!-- @if (\Session::has('success'))
    <div class="alert alert-success">
        <ul>
            <li>{!! \Session::get('success') !!}</li>
        </ul>
    </div>
@endif -->

<!-- class="profileMainContent" -->
<div class="rewardsContent profileContent">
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
            <div class="col-md-4 col-sm-12 col-12">
                <div class="progileInfo">
                    <div class="profileImg">
                    <!-- <img class="img-fluid" id="image_preview_postal_img_large" src="https://via.placeholder.com/1920x1200.png" alt="preview image" style="max-height: 150px;"> -->

                        <form class="form-horizontal" role="form" method="POST" action="http://cms.surveylancer.com/api/v2/webUserImageUpload" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="imgBox">
                                @if($profile_image)
                                <img id="image_preview_postal_img_large" src="{{ $profile_image }}" alt="img">
                                @endif
                                @if(!$profile_image)
                                <img src="{{asset('frontend/image/blank-user-profile-picture.jpg')}}" alt="img">
                                @endif
                                <label for="uploadImg" class="uploadImg">
                                    <i id="file" class="fa fa-camera"></i>
                                    <!-- <input type="file" id="uploadImg" name="surveyer_image"> -->






                           <div id="hide"></div>
                                    <input id="postal_img_large" type="file" name="user_image" required=""></input>
                                    <script src="http://code.jquery.com/jquery-1.8.2.min.js"></script>
                                    <script type="text/javascript">
                                        var wrapper = $('<div/>').css({
                                            height: 0,
                                            width: 0,
                                            'overflow': 'hidden'
                                        });
                                        var fileInput = $(':file').wrap(wrapper);

                                        fileInput.change(function() {
                                            $this = $(this);
                                            var last = this.split("/").pop();
                                            $('#hide').text($last.val());
                                        })

                                        $('#file').click(function() {
                                            fileInput.click();
                                        }).show();
                                    </script>



                                </label>

                                <input type="hidden" name="mobile" value="{{Session::get('user_mobile')}}">
                                <input type="hidden" name="surveyer_type" value="{{Session::get('user_role')}}">


                            </div>
                            <!-- <br>  </p> -->
                            <div class="picsaveBtn text-center">
                                <button type="submit" name="" class="btn">Save Photo</button>
                            </div>


                        </form>
                    </div>
                    <h3 class="userName">{{ $profile_name }}</h3>
                    <p class="phone">{{ $profile_mobile }}
                        <!-- <br> {{Session::get('user_mobile')}} {{Session::get('user_role')}}</p> -->
                        <div class="progress">
                            <div class="progress-bar bg-info" role="progressbar" style="width: {{$profile_complete_percent}}%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="proComplete">Profile Complete {{$profile_complete_percent}} %</p>
                        <div class="userInfoTab">
                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true"><i class="far fa-user-circle"></i> Profile</a>
                                </li>
                                @php
                                if(Session::get('user_role')=='surveyer'){
                                @endphp

                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-history-tab" data-toggle="pill" href="#pills-history" role="tab" aria-controls="pills-profile" aria-selected="false"><i class="fa fa-history"></i> History-ToDo</a>
                                </li>
                                @php
                                }
                                @endphp
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-rewards-tab" data-toggle="pill" href="#pills-rewards" role="tab" aria-controls="pills-profile" aria-selected="false"><i class="fa fa-gift"></i> History</a>
                                </li>
                                <!-- <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="pills-notification-tab" data-toggle="pill" href="#pills-notification" role="tab" aria-controls="pills-contact" aria-selected="false"><i class="fas fa-bell"></i> Notification</a>
                                </li> -->
                            </ul>
                        </div>
                </div>
            </div>
            <div class="col-md-8 col-sm-12 col-12">
                <div class="profileBodyContent">
                    <div class="userTabMainContent">
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                <form class="form-horizontal" role="form" method="POST" action="{{ url('profileUpdate') }}">
                                    {{ csrf_field() }}
                                    <div class="historyTabContent">
                                        <div class="userTabInfo">
                                            <div class="infoTab">
                                                <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                                    <li class="nav-item" role="presentation">
                                                        <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pillshome" role="tab" aria-controls="pills-home" aria-selected="true">
                                                            <div class="item">
                                                                <p>Basic info</p>
                                                                <div class="icon">
                                                                    <i class="fas fa-user-edit"></i>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" role="presentation">
                                                        <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pillsrofile" role="tab" aria-controls="pills-profile" aria-selected="false">
                                                            <div class="item">
                                                                <p>Contact info</p>
                                                                <div class="icon">
                                                                    <i class="fas fa-phone-volume"></i>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" role="presentation">
                                                        <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pillsontact" role="tab" aria-controls="pills-contact" aria-selected="false">
                                                            <div class="item">
                                                                <p>Education</p>
                                                                <div class="icon">
                                                                    <i class="fas fa-graduation-cap"></i>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" role="presentation">
                                                        <a class="nav-link" id="pills-work-tab" data-toggle="pill" href="#pillswork" role="tab" aria-controls="pills-contact" aria-selected="false">
                                                            <div class="item">
                                                                <p>Work</p>
                                                                <div class="icon">
                                                                    <i class="fas fa-briefcase"></i>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" role="presentation">
                                                        <a class="nav-link" id="pills-family-tab" data-toggle="pill" href="#pillsfamily" role="tab" aria-controls="pills-contact" aria-selected="false">
                                                            <div class="item">
                                                                <p>Family</p>
                                                                <div class="icon">
                                                                    <i class="fas fa-users"></i>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="historyInfoContent">
                                                <div class="tab-content" id="pills-tabContent">

                                                    <input type="hidden" name="surveyer_type" value="{{Session::get('user_role')}}">

                                                    <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                                                        <div class="row">
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Name
                                                                    </div>
                                                                    <!-- aita nicher class form-control userInput -->
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_name" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst($profile_name) }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Gender
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <select style="height: 50px;" name="surveyer_gender" id="cars" class="userInput form-control border-info placeicon fas" >

                                                                          <option value="">Select Your Gender</option>
                                                                          <option {{ ($profile_gender == 'Male')?'selected' :''}} value="Male">Male</option>
                                                                          <option {{ ($profile_gender == 'Female')?'selected' :''}} value="Female">Female</option>
                                                                          <option {{ ($profile_gender == 'Others')?'selected' :''}} value="Others">Others</option>

                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Blood
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <!-- <input class="userInput" name="surveyer_blood" type="text" class="form-control border-info placeicon fas" value=""> -->
        <select style="height: 50px;" name="surveyer_blood" id="cars" class="userInput form-control border-info placeicon fas" >

      <option value="">Select Your Blood</option>
      <option {{ ($profile_gender == 'AB+')?'selected' :''}} value="AB+">AB+</option>
      <option {{ ($profile_gender == 'AB-')?'selected' :''}} value="AB-">AB-</option>
      <option {{ ($profile_gender == 'O+')?'selected' :''}} value="O+">O+</option>
      <option {{ ($profile_gender == 'O-')?'selected' :''}} value="Male">O-</option>
      <option {{ ($profile_gender == 'A+')?'selected' :''}} value="A+">A+</option>
      <option {{ ($profile_gender == 'B+')?'selected' :''}} value="B+">B+</option>
      <option {{ ($profile_gender == 'A-')?'selected' :''}} value="A-">A-</option>
      <option {{ ($profile_gender == 'A-')?'selected' :''}} value="A-">A-</option>
                                                                      </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        District
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_nation" type="text" class="form-control border-info placeicon fas" value="{{$profile_district}}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Age
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <select style="height: 50px;" name="surveyer_age" id="cars" class="userInput form-control border-info placeicon fas" >
                                                                          <option value="">&nbsp;Please Select a Type</option>
                                                                          <option {{ ($profile_age == '0-18')?'selected' :''}} value="0-18">0-18</option>
                                                                          <option {{ ($profile_age == '19-25')?'selected' :''}} value="19-25">19-25</option>
                                                                          <option {{ ($profile_age == '26-35')?'selected' :''}} value="26-35">26-35</option>
                                                                          <option {{ ($profile_age == '36-50')?'selected' :''}} value="36-50">36-50</option>
                                                                          <option {{ ($profile_age == '50-100')?'selected' :''}} value="50-100">50-100</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Religion
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <select style="height: 50px;" name="surveyer_religion" id="cars" class="userInput form-control border-info placeicon fas" >

                                                                            <option value="">&nbsp;Please Select Your Religion</option>

                                                                            <option {{ ($profile_religion == 'islam')?'selected' :''}} value="islam">Islam</option>

                                                                            <option {{ ($profile_religion == 'christianity')?'selected' :''}} value="christianity">Christianity</option>

                                                                            <option {{ ($profile_religion == 'Hinduism')?'selected' :''}} value="Hinduism">Hinduism</option>
                                                                            <option {{ ($profile_religion == 'buddhism')?'selected' :''}} value="buddhism">Buddhism</option>

                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Job
                                                                    </div>
                                                                    <div class="userInputField">

                                                                        <select style="height: 50px;" name="surveyer_occupation" id="cars" class="userInput form-control border-info placeicon fas" >
                                                                          <option value="{{ $profile_occupation }}">{{ ucfirst($profile_occupation) }}</option>
                                                                          <option value="">&nbsp;Please Select Your Occupation</option>

                                                                          <option {{ ($profile_occupation == 'student')?'selected' :''}} value="student">Student</option>
                                                                          <option {{ ($profile_occupation == 'teacher')?'selected' :''}} value="teacher">Teacher</option>
                                                                          <option {{ ($profile_occupation == 'business')?'selected' :''}} value="business">Business</option>
                                                                          <option {{ ($profile_occupation == 'govt-service')?'selected' :''}} value="govt-service">Govt-service</option>
                                                                          <option {{ ($profile_occupation == 'private-service')?'selected' :''}} value="private-service">Private-service</option>

                                                                        </select>


                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        NID
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_nid" type="text" class="form-control border-info placeicon fas" value="{{ $profile_nid }}">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="pillsrofile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                                        <div class="row">
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Mobile
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_mobile" type="text" class="form-control border-info placeicon fas" value="{{ $profile_mobile }}" readonly>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Email
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_email" type="text" class="form-control border-info placeicon fas" value="{{ $profile_email }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        District
                                                                    </div>
                                                                    <div class="userInputField">
            <!-- <input class="userInput" name="surveyer_district" type="text" class="form-control border-info placeicon fas" value="{{ $profile_district }}"> -->


                                                                        <select name="surveyer_district" id="cars" class="form-control border-info fas" >
                                                                            <option value="">Select District</option>
                                                                            <option {{ ($profile_occupation == 'Bagerhat')?'selected' :''}} value="Bagerhat">Bagerhat</option>
                                                                            <option {{ ($profile_occupation == 'Barguna')?'selected' :''}} value="Barguna">Barguna</option>
                                                                            <option {{ ($profile_occupation == 'Barishal')?'selected' :''}} value="Barishal">Barishal</option>
                                                                            <option {{ ($profile_occupation == 'Bandarban')?'selected' :''}} value="Bandarban">Bandarban</option>
                                                                            <option {{ ($profile_occupation == 'Bhola')?'selected' :''}} value="Bhola">Bhola</option>
                                                                            <option {{ ($profile_occupation == 'Bogura')?'selected' :''}} value="Bogura">Bogura</option>
                                                                            <option {{ ($profile_occupation == 'Brahmanbaria')?'selected' :''}} value="Brahmanbaria">Brahmanbaria</option>
                                                                            <option {{ ($profile_occupation == 'Chuadanga')?'selected' :''}} value="Chuadanga">Chuadanga</option>
                                                                            <option {{ ($profile_occupation == 'Chandpur')?'selected' :''}} value="Chandpur">Chandpur</option>
                                                                            <option {{ ($profile_occupation == 'Chattogram')?'selected' :''}} value="Chattogram">Chattogram</option>
                                                                            <option {{ ($profile_occupation == 'Cumilla')?'selected' :''}} value="Cumilla">Cumilla</option>
                                                                            <option {{ ($profile_occupation == 'Coxsbazar')?'selected' :''}} value="Coxsbazar">Coxsbazar</option>
                                                                            <option {{ ($profile_occupation == 'Chapainawabganj')?'selected' :''}} value="Chapainawabganj">Chapainawabganj</option>
                                                                            <option {{ ($profile_occupation == 'Dhaka')?'selected' :'Dhaka'}} value="Dhaka"></option>
                                                                            <option {{ ($profile_occupation == 'Dinajpur')?'selected' :'Dinajpur'}} value="Dinajpur"></option>
                                                                            <option {{ ($profile_occupation == 'Faridpur')?'selected' :'Faridpur'}} value="Faridpur"></option>
                                                                            <option {{ ($profile_occupation == 'Feni')?'selected' :'Feni'}} value="Feni"></option>
                                                                            <option {{ ($profile_occupation == 'Gazipur')?'selected' :'Gazipur'}} value="Gazipur"></option>
                                                                            <option {{ ($profile_occupation == 'Gaibandha')?'selected' :'Gaibandha'}} value="Gaibandha"></option>
                                                                            <option {{ ($profile_occupation == 'Gopalganj')?'selected' :'Gopalganj'}} value="Gopalganj"></option>
                                                                            <option {{ ($profile_occupation == 'Habiganj')?'selected' :'Habiganj'}} value="Habiganj"></option>
                                                                            <option {{ ($profile_occupation == 'Jamalpur')?'selected' :'Jamalpur'}} value="Jamalpur"></option>
                                                                            <option {{ ($profile_occupation == 'Joypurhat')?'selected' :'Joypurhat'}} value="Joypurhat"></option>
                                                                            <option {{ ($profile_occupation == 'Jhalokati')?'selected' :'Jhalokati'}} value="Jhalokati"></option>
                                                                            <option {{ ($profile_occupation == 'Jashore')?'selected' :'Jashore'}} value="Jashore"></option>
                                                                            <option {{ ($profile_occupation == 'Jhenaidah')?'selected' :'Jhenaidah'}} value="Jhenaidah"></option>
                                                                            <option {{ ($profile_occupation == 'Khulna')?'selected' :'Khulna'}} value="Khulna"></option>
                                                                            <option {{ ($profile_occupation == 'Kushtia')?'selected' :'Kushtia'}} value="Kushtia"></option>
                                                                            <option {{ ($profile_occupation == 'Kishoreganj')?'selected' :'Kishoreganj'}} value="Kishoreganj"></option>
                                                                            <option {{ ($profile_occupation == 'Kurigram')?'selected' :'Kurigram'}} value="Kurigram"></option>
                                                                            <option {{ ($profile_occupation == 'Khagrachhari')?'selected' :'Khagrachhari'}} value="Khagrachhari"></option>
                                                                            <option {{ ($profile_occupation == 'Lakshmipur')?'selected' :'Lakshmipur'}} value="Lakshmipur"></option>
                                                                            <option {{ ($profile_occupation == 'Lalmonirhat')?'selected' :'Lalmonirhat'}} value="Lalmonirhat"></option>
                                                                            <option {{ ($profile_occupation == 'Madaripur')?'selected' :'Madaripur'}} value="Madaripur"></option>
                                                                            <option {{ ($profile_occupation == 'Manikganj')?'selected' :'Manikganj'}} value="Manikganj"></option>
                                                                            <option {{ ($profile_occupation == 'Munshiganj')?'selected' :'Munshiganj'}} value="Munshiganj"></option>
                                                                            <option {{ ($profile_occupation == 'Mymensingh')?'selected' :'Mymensingh'}} value="Mymensingh"></option>
                                                                            <option {{ ($profile_occupation == 'Moulvibazar')?'selected' :'Moulvibazar'}} value="Moulvibazar"></option>
                                                                            <option {{ ($profile_occupation == 'Magura')?'selected' :'Magura'}} value="Magura"></option>
                                                                            <option {{ ($profile_occupation == 'Meherpur')?'selected' :'Meherpur'}} value="Meherpur"></option>
                                                                            <option {{ ($profile_occupation == 'Narail')?'selected' :'Narail'}} value="Narail"></option>
                                                                            <option {{ ($profile_occupation == 'Narayanganj')?'selected' :'Narayanganj'}} value="Narayanganj"></option>
                                                                            <option {{ ($profile_occupation == 'Naogaon')?'selected' :'Naogaon'}} value="Naogaon"></option>
                                                                            <option {{ ($profile_occupation == 'Natore')?'selected' :'Natore'}} value="Natore"></option>
                                                                            <option {{ ($profile_occupation == 'Narsingdi')?'selected' :'Narsingdi'}} value="Narsingdi"></option>
                                                                            <option {{ ($profile_occupation == 'Netrokona')?'selected' :'Netrokona'}} value="Netrokona"></option>
                                                                            <option {{ ($profile_occupation == 'Nilphamari')?'selected' :'Nilphamari'}} value="Nilphamari"></option>
                                                                            <option {{ ($profile_occupation == 'Noakhali')?'selected' :'Noakhali'}} value="Noakhali"></option>
                                                                            <option {{ ($profile_occupation == 'Panchagarh')?'selected' :'Panchagarh'}} value="Panchagarh"></option>
                                                                            <option {{ ($profile_occupation == 'Pabna')?'selected' :'Pabna'}} value="Pabna"></option>
                                                                            <option {{ ($profile_occupation == 'Patuakhali')?'selected' :'Patuakhali'}} value="Patuakhali"></option>
                                                                            <option {{ ($profile_occupation == 'Pirojpur')?'selected' :'Pirojpur'}} value="Pirojpur"></option>
                                                                            <option {{ ($profile_occupation == 'Rajbari')?'selected' :'Rajbari'}} value="Rajbari"></option>
                                                                            <option {{ ($profile_occupation == 'Rajshahi')?'selected' :'Rajshahi'}} value="Rajshahi"></option>
                                                                            <option {{ ($profile_occupation == 'Rangpur')?'selected' :'Rangpur'}} value="Rangpur"></option>
                                                                            <option {{ ($profile_occupation == 'Rangamati')?'selected' :'Rangamati'}} value="Rangamati"></option>
                                                                            <option {{ ($profile_occupation == 'Sirajgonj')?'selected' :'Sirajgonj'}} value="Sirajgonj"></option>
                                                                            <option {{ ($profile_occupation == 'Shariatpur')?'selected' :'Shariatpur'}} value="Shariatpur"></option>
                                                                            <option {{ ($profile_occupation == 'Sherpur')?'selected' :'Sherpur'}} value="Sherpur"></option>
                                                                            <option {{ ($profile_occupation == 'Sunamganj')?'selected' :'Sunamganj'}} value="Sunamganj"></option>
                                                                            <option {{ ($profile_occupation == 'Sylhet')?'selected' :'Sylhet'}} value="Sylhet"></option>
                                                                            <option {{ ($profile_occupation == 'Satkhira')?'selected' :'Satkhira'}} value="Satkhira"></option>
                                                                            <option {{ ($profile_occupation == 'Tangail')?'selected' :'Tangail'}} value="Tangail"></option>
                                                                            <option {{ ($profile_occupation == 'Thakurgaon')?'selected' :'Thakurgaon'}} value="Thakurgaon"></option>

                                                                                </select>


                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Postcode
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_post_code" type="text" class="form-control border-info placeicon fas" value="{{ $profile_post_code }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Address
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <!-- <input class="userInput" name="surveyer_address" type="text" class="form-control border-info placeicon fas" value="{{ $profile_address }}"> -->

                                                                        <textarea class="userInput" name="surveyer_address" class="form-control border-info placeicon fas" rows="3"> {{$profile_address }}</textarea>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Zone
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_zone" type="text" class="form-control border-info placeicon fas" value="{{ $profile_zone }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="pillsontact" role="tabpanel" aria-labelledby="pills-contact-tab">
                                                        <div class="row">
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        School
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_school" type="text" class="form-control border-info placeicon fas" value="">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        College
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_college" type="text" class="form-control border-info placeicon fas" value="">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        University
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_university" type="text" class="form-control border-info placeicon fas" value="">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="pillswork" role="tabpanel" aria-labelledby="pills-work-tab">
                                                        <div class="row">
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Company Name
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_company_name" type="text" class="form-control border-info placeicon fas" value="">

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Designation
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_company_designation" type="text" class="form-control border-info placeicon fas" value="">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="tab-pane fade" id="pillsfamily" role="tabpanel" aria-labelledby="pills-family-tab">
                                                        <div class="row">
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Family Member
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_family_member" type="text" class="form-control border-info placeicon fas" value="">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Family details
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <!-- <input class="userInput" name="surveyer_family_details" type="text" class="form-control border-info placeicon fas" value=""> -->
                                                                        <textarea  class="userInput" name="surveyer_family_details" type="text" class="form-control border-info placeicon fas" value=""  rows="3"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="updateBtn">
                                        <button type="submit" name="" class="btn">Update Profile</button>
                                    </div>
                                </form>
                            </div>
                            <div class="tab-pane fade" id="pills-history" role="tabpanel" aria-labelledby="pills-history-tab">
                                <div class="historyInfoContent">
                                    <div class="tab-content" id="pills-tabContent">
                                        <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                                            @php
                                            if(Session::get('user_role')=='surveyer' && $toDoHistory_all_content!=''){
                                            //print_r($toDoHistory_all_content);
                                            @endphp

                                            @foreach($toDoHistory_all_content as $datas[0])
                                            <div style="background-color: #F8F2F3;border-radius: 10px;" class="row">
                                                <div class="col-md-12 col-sm-6 col-12">
                                                    <div style="margin-top: 20px;margin-bottom: 20px;" class="historyItem formInfo d-flex align-items-center">
                                                        <div class="inputLabel">
                                                            <img class="rounded-circle" alt="100x100" src="http://cms.surveylancer.com/{{ $datas[0]->campaign_image }}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="historyContent">
                                                            <h5 style="color:#CE367F;"><b>{{ $datas[0]->campaign_title }}</b></h5>

                                                            <h6> Duration: {{ $datas[0]->campaign_start_date }} to {{ $datas[0]->campaign_end_date }}</h6>
                                                            <h6> Category: <span style="color: #FFB925;">{{ $datas[0]->category_name }}</span> </h6>
                                                            <h6> Submission Date: {{ $datas[0]->campaign_start_date }} </h6>
                                                            <div class="viewBtn">
                                                                <button type="button" data-mobile="{{Session::get('user_mobile')}}" data-campain="{{$datas[0]->id}}" data-role="11" class="btn myModalBtn">View Details</button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            @endforeach

                                            @php

                                            }
                                            @endphp

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="pills-rewards" role="tabpanel" aria-labelledby="pills-history-tab">
                                <div class="historyInfoContent">
                                    <div class="tab-content" id="pills-tabContent">
                                        <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                                            @php
                                            if($LancerHistory_all_content!='There are no participate campaign info'){
                                            @endphp

                                            @foreach($LancerHistory_all_content as $data[0])
                                            <div style="background-color: #F8F2F3;border-radius: 10px;" class="row">
                                                <div class="col-md-12 col-sm-6 col-12">
                                                    <div style="margin-top: 20px;margin-bottom: 20px;" class="historyItem formInfo d-flex align-items-center">
                                                        <div class="inputLabel">
                                                            <img class="rounded-circle" alt="100x100" src="http://cms.surveylancer.com/{{ $data[0]->campaign_image }}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="historyContent">
                                                            <h5 style="color:#CE367F;"><b>{{ $data[0]->campaign_title }}</b></h5>
                                                            <h6> Duration: {{ $data[0]->campaign_start_date }} to {{ $data[0]->campaign_end_date }}</h6>
                                                            <h6> Category: <span style="color: #FFB925;">{{ $data[0]->category_name }}</span> </h6>
                                                            <h6> Submission Date: {{ $data[0]->updated_at }}</h6>
                                                            <div class="viewBtn">
                                                                <button  type="button" data-mobile="{{Session::get('user_mobile')}}" data-campain="{{$data[0]->campaign_id}}" data-role="12" class="btn myModalBtn">View Details</button>
                                                            </div>



                                                            <!-- The Modal -->

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>


                                            @endforeach

                                            @php
                                            }
                                            @endphp






                                            <!-- Modal -->




                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Notification Section START-->
                            <div class="tab-pane fade" id="pills-notification" role="tabpanel" aria-labelledby="pills-notification-tab">
                                <div class="historyInfoContent">
                                    <div class="tab-content" id="pills-tabContent">
                                        <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">






                                            @foreach($PushHistory_all_content as $data[0])


                                            <div style="background-color: #F8F2F3;border-radius: 10px;" class="row">
                                                <div class="col-md-12 col-sm-6 col-12">
                                                    <div style="margin-top: 20px;margin-bottom: 20px;" class="historyItem formInfo d-flex align-items-center">
                                                        <div class="inputLabel">
                                                            <img class="rounded-circle" alt="100x100" src="http://cms.surveylancer.com/{{ $data[0]->push_image }}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="">
                                                            <h5 style="color:#CE367F;"><b>{{ $data[0]->push_title }}</b></h5>
                                                            <h6> Date: {{ $data[0]->created_at }}</h6>
                                                            <!-- <h6 > Category: <span style="color: #FFB925;">{{ $data[0]->push_title }}</span> </h6>
                                                            <h6 > Submission Date: {{ $data[0]->push_title }}</h6> -->
                                                            <!-- <button  type="button" data-mobile="{{Session::get('user_mobile')}}" data-campain="{{$data[0]->push_title}}" data-role="12" class="btn myModalBtn" >View Details</button> -->
                                                            @php
                                                            $campaign_id=$data[0]->push_campaign_id;

                                                            @endphp
                                                            <div class="viewBtn">
                                                                <a href='{{url("/ParticipateAdd_Assign/$campaign_id")}}' type="button"  class="btn">Start Survey</a>
                                                            </div>


                                                            <!-- The Modal -->

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>


                                            @endforeach


                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- Notification Section END-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $(".myModalBtn").click(function() {
            var mobile = jQuery(this).data('mobile');
            var campain = jQuery(this).data('campain');
            var role = jQuery(this).data('role');

            $.ajax({
                url: '/show-detailse',
                type: "POST",
                // dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: {
                    mobile: mobile,
                    campain: campain,
                    role: role
                },
                success: function(response) {
                    //alert('hi');
                    $('.show_table').html(response);
                    $('.myModal').modal();
                },

            });


            //  $(".myModal").modal();
        });
    });
</script>

<script type="text/javascript">
    $('#postal_img_large').change(function () {
            let reader = new FileReader();
            reader.onload = (e) => {
                $('#image_preview_postal_img_large').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);

        });
</script>

@endsection
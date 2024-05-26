@extends('frontend.layouts.CommonApp')
@section('title', 'Profile')
@section('content')
<!-- Page Content -->

    @if(isset($profile))
        @if( \Auth::check()&& \Auth::user()->user_role=='surveyer')
            @php
                $p_image=    $profile['surveyerinfo']->surveyer_profile_image;
                $p_name=     $profile['surveyerinfo']->surveyer_name;
                $p_mobile=   $profile['surveyerinfo']->surveyer_mobile;
                $p_gender=   $profile['surveyerinfo']->participate_gender;
                $p_age=      $profile['surveyerinfo']->participate_age;
                $p_dob=      $profile['surveyerinfo']->participate_date_of_birth;
                $p_religion= $profile['surveyerinfo']->participate_religion;
                $p_job=      $profile['surveyerinfo']->participate_occupation;
                $p_email=    $profile['surveyerinfo']->surveyer_email;
                $p_district= $profile['surveyerinfo']->surveyer_district;
                $p_nid=      $profile['surveyerinfo']->surveyer_nid;
                $p_postCode= $profile['surveyerinfo']->surveyer_post_code;
                $p_address=  $profile['surveyerinfo']->surveyer_address;
                $p_zone=     $profile['surveyerinfo']->surveyer_zone;
                $p_school=   $profile['surveyerinfo']->participate_school;
                $p_college=  $profile['surveyerinfo']->participate_collage;
                $p_versity=  $profile['surveyerinfo']->participate_university;
                $p_company=  $profile['surveyerinfo']->participate_company;
                $p_employ=   $profile['surveyerinfo']->participate_designation;
                $p_member=   $profile['surveyerinfo']->participate_family_member;
                $p_details=  $profile['surveyerinfo']->participate_family_details;
            @endphp
        @else

            @php

                $p_image=    $profile['participateinfo']->participate_profile_image;
                $p_name=     $profile['participateinfo']->participate_name;
                $p_mobile=   $profile['participateinfo']->participate_mobile;
                $p_gender=   $profile['participateinfo']->participate_gender;
                $p_age=      $profile['participateinfo']->participate_age;
                $p_dob=      $profile['participateinfo']->participate_date_of_birth;
                $p_religion= $profile['participateinfo']->participate_religion;
                $p_job=      $profile['participateinfo']->participate_occupation;
                $p_email=    $profile['participateinfo']->participate_email;
                $p_district= $profile['participateinfo']->participate_district;
                $p_nid=      $profile['participateinfo']->participate_nid;
                $p_postCode= $profile['participateinfo']->participate_post_code;
                $p_address=  $profile['participateinfo']->participate_address;
                $p_zone=     $profile['participateinfo']->participate_zone;
                $p_school=   $profile['participateinfo']->participate_school;
                $p_college=  $profile['participateinfo']->participate_collage;
                $p_versity=  $profile['participateinfo']->participate_university;
                $p_company=  $profile['participateinfo']->participate_company;
                $p_employ=   $profile['participateinfo']->participate_designation;
                $p_member=   $profile['participateinfo']->participate_family_member;
                $p_details=  $profile['participateinfo']->participate_family_details;
            @endphp

        @endif

        @php
            $all_upzilas_bk = \App\Model\District::where('districts.district_name','LIKE',$p_district)
            ->leftJoin('upazilas','districts.id','=','upazilas.district_id')
            ->select('upazilas.upazila_name')->get();

            $get_district = \DB::table('districts')->where('district_name','LIKE',$p_district)->first();
            $all_upzilas = \DB::table('postcodes')->where('district_id',$get_district->id)->orderBy('postOffice')->get();

            $all_zipcodes=  \App\Model\District::where('districts.district_name','LIKE',$p_district)
            ->leftJoin('postcodes','districts.id','=','postcodes.district_id')
            ->select('postcodes.postCode')->get();

        @endphp

    @endif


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

<!-- doubleSecondBracket #url('profileImageUpdated') doubleSecondBracket -->
                        <form class="form-horizontal" role="form" method="POST" action="{{url('/profile/image/upload')}}" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="imgBox">
                                @if(\Auth::check() )

                                    @if(isset($p_image))
                                    <img id="image_preview_postal_img_large" src="{{ $p_image }}" alt="img">
                                    @else
                                    <img id="image_preview_postal_img_large" src="{{asset('frontend/image/blank-user-profile-picture.jpg')}}" alt="img">
                                    @endif

                                @endif
                                <label for="postal_img_large" class="uploadImg">
                                    <i id="file" class="fa fa-camera"></i>

                                    <div id="hide"></div>
                                    <input id="postal_img_large" type="file" name="image_url" required="">

                                    {{--<script src="http://code.jquery.com/jquery-1.8.2.min.js"></script>--}}
                                    <script type="text/javascript">
                                        $(document).ready(function() {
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
                                        });

                                    </script>



                                </label>

                                <input type="hidden" name="mobile" value="{{Session::get('user_mobile')}}">
                                <input type="hidden" name="surveyer_type" value="{{Session::get('user_role')}}">


                            </div>
                            <!-- <br>  </p> -->
                            <div class="picsaveBtn text-center hide">
                                <button type="submit" name="" class="btn">Save Photo</button>
                            </div>

                        </form>
                    </div>
                    <h3 class="userName">{{ ucfirst(isset($p_name) ? $p_name: '') }}</h3>
                    <p class="phone">{{ isset($p_mobile) ? $p_mobile: '' }}

                        <div class="progress">
                            <div class="progress-bar bg-info" role="progressbar" style="width: {{\Auth::check() && isset(\Auth::user()->profile_complete_percent)? \Auth::user()->profile_complete_percent : ''}}%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="proComplete">
                            Profile Complete {{\Auth::check() && isset(\Auth::user()->profile_complete_percent)? \Auth::user()->profile_complete_percent : ''}}%</p>
                        <div class="userInfoTab">
                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true"><i class="far fa-user-circle"></i> Profile ({{ (\Auth::check()&& \Auth::user()->user_role=='surveyer') ? 'Surveyer': 'Participate' }})</a>
                                </li>
                                @if(\Auth::check() && \Auth::user()->user_role=='surveyer')

                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="pills-history-tab" data-toggle="pill" href="#pills-history" role="tab" aria-controls="pills-profile" aria-selected="false"><i class="fa fa-history"></i> History-ToDo</a>
                                    </li>
                                @endif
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
                                <form class="form-horizontal" role="form" method="POST" action="{{ url('/profile') }}">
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
                                                </ul>
                                            </div>


                                            <div class="historyInfoContent">
                                                <div class="tab-content" id="pills-tabContent">

                                                    <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                                                        <div class="row">
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Name
                                                                    </div>
                                                                    <!-- aita nicher class form-control userInput -->
                                                                    <div class="userInputField">
                                                                        <input onkeypress="submitButtonEnable()" class="userInput" name="surveyer_name" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst(isset($p_name) ? $p_name: '') }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Gender
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <select onchange="submitButtonEnable()" name="surveyer_gender" id="cars" class="userInput form-control border-info placeicon" >

                                                                          <option value="">Select Your Gender</option>
                                                                          <option {{ (isset($p_gender)&& strtolower($p_gender) == 'male')?'selected' :''}} value="male">Male</option>
                                                                          <option {{ (isset($p_gender)&& strtolower($p_gender) == 'female')?'selected' :''}} value="female">Female</option>
                                                                          <option {{ (isset($p_gender) && strtolower($p_gender) == 'others')?'selected' :''}} value="others">Others</option>

                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Age
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <select onchange="submitButtonEnable()" name="surveyer_age" id="cars" class="userInput form-control border-info placeicon" >
                                                                          <option value="">&nbsp;Select Age</option>
                                                                          <option {{ (isset($p_age) && $p_age == '0-18')?'selected' :''}} value="0-18">0-18</option>
                                                                          <option {{ (isset($p_age) && $p_age == '19-25')?'selected' :''}} value="19-25">19-25</option>
                                                                          <option {{ (isset($p_age) && $p_age == '26-35')?'selected' :''}} value="26-35">26-35</option>
                                                                          <option {{ (isset($p_age) && $p_age == '36-50')?'selected' :''}} value="36-50">36-50</option>
                                                                          <option {{ (isset($p_age) && $p_age == '51-100')?'selected' :''}} value="51-100">51-100</option>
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
                                                                        <select onchange="submitButtonEnable()" name="surveyer_religion" id="cars" class="userInput form-control border-info placeicon" >

                                                                            <option value="">&nbsp;Select Your Religion</option>
                                                                            <option {{ (isset($p_religion) && strtolower($p_religion) == 'islam')?'selected' :''}} value="islam">Islam</option>

                                                                            <option {{ (isset($p_religion) && strtolower($p_religion) == 'christianity')?'selected' :''}} value="christianity">Christianity</option>

                                                                            <option {{ (isset($p_religion) && strtolower($p_religion)  == 'hinduism')?'selected' :''}} value="hinduism">Hinduism</option>
                                                                            <option {{ (isset($p_religion) && strtolower($p_religion)  == 'buddhism')?'selected' :''}} value="buddhism">Buddhism</option>
                                                                            <option {{ (isset($p_religion) && strtolower($p_religion) == 'others')?'selected' :''}} value="others">Others</option>

                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                    Occupation
                                                                    </div>
                                                                    <div class="userInputField">

                                                                    <select onchange="submitButtonEnable()" name="surveyer_occupation" id="cars" class="userInput form-control border-info placeicon" >
                                                                        <option value="">&nbsp;Select Occupation</option>
    <option {{ (isset($p_job) && $p_job == 'Accountant')?'selected' :''}}  value="Accountant">Accountant</option>
    <option {{ (isset($p_job) && $p_job == 'Actor')?'selected' :''}}  value="Actor">Actor</option>
    <option {{ (isset($p_job) && $p_job == 'Architect')?'selected' :''}}  value="Architect">Architect</option>
    <option {{ (isset($p_job) && $p_job == 'Artist')?'selected' :''}}  value="Artist">Artist</option>
    <option {{ (isset($p_job) && $p_job == 'Banker')?'selected' :''}}  value="Banker">Banker</option>
    <option {{ (isset($p_job) && $p_job == 'Beautician')?'selected' :''}}  value="Beautician">Beautician</option>
    <option {{ (isset($p_job) && $p_job == 'Broker')?'selected' :''}}  value="Broker">Broker</option>
    <option {{ (isset($p_job) && $p_job == 'Business')?'selected' :''}}  value="Business">Business/Entrepreneure</option>
    <option {{ (isset($p_job) && $p_job == 'Chef')?'selected' :''}}  value="Chef">Chef</option>
    <option {{ (isset($p_job) && $p_job == 'Copywriter')?'selected' :''}}  value="Copywriter">Copywriter</option>
    <option {{ (isset($p_job) && $p_job == 'Customer Care Officer')?'selected' :''}}  value="Customer Care Officer">Customer Care Officer</option>
    <option {{ (isset($p_job) && $p_job == 'Dancer')?'selected' :''}}  value="Dancer">Dancer</option>
    <option {{ (isset($p_job) && $p_job == 'Dentist')?'selected' :''}}  value="Dentist">Dentist</option>
    <option {{ (isset($p_job) && $p_job == 'Designer')?'selected' :''}}  value="Designer">Designer</option>
    <option {{ (isset($p_job) && $p_job == 'Director')?'selected' :''}}  value="Director">Director</option>
    <option {{ (isset($p_job) && $p_job == 'Doctor')?'selected' :''}}  value="Doctor">Doctor</option>
    <option {{ (isset($p_job) && $p_job == 'Engineer')?'selected' :''}}  value="Engineer">Engineer</option>
    <option {{ (isset($p_job) && $p_job == 'Event Manager')?'selected' :''}}  value="Event Manager">Event Manager</option>
    <option {{ (isset($p_job) && $p_job == 'Fashion Designer')?'selected' :''}}  value="Fashion Designer">Fashion Designer</option>
    <option {{ (isset($p_job) && $p_job == 'Freelancer')?'selected' :''}}  value="Freelancer">Freelancer</option>
    <option {{ (isset($p_job) && $p_job == 'Govt Service')?'selected' :''}}  value="Govt_Service">Govt Service</option>
    <option {{ (isset($p_job) && $p_job == 'House_wife')?'selected' :''}}  value="House_wife">House wife</option>
    <option {{ (isset($p_job) && $p_job == 'Instructor')?'selected' :''}}  value="Instructor">Instructor</option>
    <option {{ (isset($p_job) && $p_job == 'IT Specialist')?'selected' :''}}  value="IT Specialist">IT Specialist</option>
    <option {{ (isset($p_job) && $p_job == 'Journalist')?'selected' :''}}  value="Journalist">Journalist</option>
    <option {{ (isset($p_job) && $p_job == 'Lawyer')?'selected' :''}}  value="Lawyer">Lawyer</option>
    <option {{ (isset($p_job) && $p_job == 'Librarian')?'selected' :''}}  value="Librarian">Librarian</option>
    <option {{ (isset($p_job) && $p_job == 'Mechanic')?'selected' :''}}  value="Mechanic">Mechanic</option>
    <option {{ (isset($p_job) && $p_job == 'Merchandiser')?'selected' :''}}  value="Merchandiser">Merchandiser</option>
    <option {{ (isset($p_job) && $p_job == 'Musician')?'selected' :''}}  value="Musician">Musician</option>
    <option {{ (isset($p_job) && $p_job == 'News Presenter')?'selected' :''}}  value="News Presenter">News Presenter</option>
    <option {{ (isset($p_job) && $p_job == 'NGO')?'selected' :''}}  value="NGO">NGO</option>
    <option {{ (isset($p_job) && $p_job == 'Nurse')?'selected' :''}}  value="Nurse">Nurse</option>
    <option {{ (isset($p_job) && $p_job == 'Pharmacist')?'selected' :''}}  value="Pharmacist">Pharmacist</option>
    <option {{ (isset($p_job) && $p_job == 'Photographer')?'selected' :''}}  value="Photographer">Photographer</option>
    <option {{ (isset($p_job) && $p_job == 'Plumber')?'selected' :''}}  value="Plumber">Plumber</option>
    <option {{ (isset($p_job) && $p_job == 'Radio Jockey')?'selected' :''}}  value="Radio Jockey">Radio Jockey</option>
    <option {{ (isset($p_job) && $p_job == 'Researcher')?'selected' :''}}  value="Researcher">Researcher</option>
    <option {{ (isset($p_job) && $p_job == 'Sailor')?'selected' :''}}  value="Sailor">Sailor</option>
    <option {{ (isset($p_job) && $p_job == 'Salesman')?'selected' :''}}  value="Salesman">Salesman/Clerk</option>
    <option {{ (isset($p_job) && $p_job == 'Scientist')?'selected' :''}}  value="Scientist">Scientist</option>
    <option {{ (isset($p_job) && $p_job == 'Shopkeeper')?'selected' :''}}  value="Shopkeeper">Shopkeeper</option>
    <option {{ (isset($p_job) && $p_job == 'Sports Person')?'selected' :''}}  value="Sports Person">Sports Person</option>
    <option {{ (isset($p_job) && $p_job == 'Student')?'selected' :''}}  value="Student">Student</option>
    <option {{ (isset($p_job) && $p_job == 'Teacher')?'selected' :''}}  value="Teacher">Teacher</option>
    <option {{ (isset($p_job) && $p_job == 'Video Jockey')?'selected' :''}}  value="Video Jockey">Video Jockey</option>
    <option {{ (isset($p_job) && $p_job == 'Writer')?'selected' :''}}  value="Writer">Writer</option>
    <option {{ (isset($p_job) && $p_job == 'Skilled Worker')?'selected' :''}}  value="Skilled Worker">Skilled Worker</option>
    <option {{ (isset($p_job) && $p_job == 'Supervisor/Foreman')?'selected' :''}}  value="Supervisor/Foreman">Supervisor/Foreman</option>
    <option {{ (isset($p_job) && $p_job == 'House/Land Rent income')?'selected' :''}}  value="House/Land Rent income">House/Land Rent income</option>
    <option {{ (isset($p_job) && $p_job == 'Officer Executive')?'selected' :''}}  value="Officer Executive">Officer/Jr. Executive</option>
    <option {{ (isset($p_job) && $p_job == 'Senior Officer')?'selected' :''}}  value="Senior Officer">Senior Officer</option>
    <option {{ (isset($p_job) && $p_job == 'Management High Official')?'selected' :''}}  value="Management High Official">Management High Official</option>
    <option {{ (isset($p_job) && $p_job == 'Government Employee')?'selected' :''}}  value="Government Employee">Government Employee</option>
    <option {{ (isset($p_job) && $p_job == 'Self Employed')?'selected' :''}}  value="Self Employed">Self Employed (Doctor/Engineer/Lawyer)</option>
    <option {{ (isset($p_job) && $p_job == 'Agricluture/Farming')?'selected' :''}}  value="Agricluture/Farming">Agricluture/Farming</option>
    <option {{ (isset($p_job) && $p_job == 'Unemployed')?'selected' :''}}  value="Unemployed">Unemployed</option>

                                                                    </select>


                                                                    </div>
                                                                </div>
                                                            </div>

                                                            @if(Session::get('user_role')=='surveyer')
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        NID
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input onkeypress="submitButtonEnable()" class="userInput" name="surveyer_nid" type="text" class="form-control border-info placeicon fas" value="{{ isset($p_nid) ? $p_nid: '' }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @endif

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
                                                                        <input class="userInput" name="surveyer_mobile" type="text" class="form-control border-info placeicon fas" value="{{ isset($p_mobile) ? $p_mobile: '' }}" readonly>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Email
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" onkeypress="submitButtonEnable()" name="surveyer_email" type="email" class="form-control border-info placeicon fas" value="{{ isset($p_email) ? $p_email: '' }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        District
                                                                    </div>
                                                                    <div class="userInputField">

                                                                        <select name="surveyer_district" id="district"
                                                                                onchange="getSubDistrictCodeForProfile(this.value)"
                                                                                class="userInput form-control border-info placeicon">
                                                                            <option value="0">Select District</option>
                                                                            @if(!empty($all_district))
                                                                                @foreach($all_district as $key =>$list)
                                                                                    <option {{ (isset($p_district) && $p_district == $list->district_name)?'selected' :''}} value="{{$list->id}}">{{ucfirst($list->district_name)}}</option>
                                                                                @endforeach
                                                                            @endif

                                                                        </select>


                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="col-md-12 col-sm-12 col-12" id="postalCode">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Police Station
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        {{--<select name="surveyer_zone" id="postal_code_select" class="userInput form-control border-info placeicon" onchange="getZipCodeForProfile(this.value)">--}}
                                                                        <select onchange="submitButtonEnable()" name="surveyer_zone" id="postal_code_select" class="userInput form-control border-info placeicon">
                                                                            <option value="">Select Police Station</option>
                                                                            @if(!empty($all_upzilas))
                                                                                @foreach($all_upzilas as $key =>$list)
                                                                                    <option {{ (isset($p_postCode) && $p_postCode == $list->postCode)?'selected' :''}} value="{{$list->postCode}}">{{ucfirst($list->postOffice)}}({{$list->postCode}})</option>
                                                                                @endforeach
                                                                            @endif

                                                                        </select>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            {{--<div class="col-md-12 col-sm-12 col-12" id="zipcode">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">Zip Code</div>
                                                                    <div id ="zipcodeInput" class="userInputField">
                                                                        <select name="surveyer_post_code" id="postal_code_select" class="userInput form-control border-info placeicon">
                                                                            <option value="">Select ZipCode</option>
                                                                            @if(!empty($all_zipcodes))
                                                                                @foreach($all_zipcodes as $key =>$list)
                                                                                    <option {{ (isset($p_postCode) && $p_postCode == $list->postCode)?'selected' :''}} value="{{$list->postCode}}">{{$list->postCode}}</option>
                                                                                @endforeach
                                                                            @endif

                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>--}}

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
                                                                        <input class="userInput" onkeypress="submitButtonEnable()" name="surveyer_school" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst(isset($p_school) ? $p_school: '') }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        College
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" onkeypress="submitButtonEnable()" name="surveyer_collage" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst(isset($p_college) ? $p_college: '') }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        University
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" onkeypress="submitButtonEnable()" name="surveyer_university" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst(isset($p_versity) ? $p_versity: '') }}">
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
                                                                        <input class="userInput" onkeypress="submitButtonEnable()" name="surveyer_company_name" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst(isset($p_company) ? $p_company: '') }}">

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Designation
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" onkeypress="submitButtonEnable()" name="surveyer_company_designation" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst(isset($p_employ) ? $p_employ: '') }}">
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
                                                                        <input class="userInput" onkeypress="submitButtonEnable()" name="surveyer_family_member" type="text" class="form-control border-info placeicon fas" value="{{ isset($p_member) ? $p_member: '' }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Family details
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" onkeypress="submitButtonEnable()" name="surveyer_family_details" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst(isset($p_details) ? $p_details: '') }}">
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
                                        <button type="submit" disabled="disabled" id="btnProfile" name="" class="btn">Update Profile</button>
                                    </div>
                                </form>
                            </div>
                        
                        @if(isset($assign_history))
                            <div class="tab-pane fade" id="pills-history" role="tabpanel" aria-labelledby="pills-history-tab">
                                <div class="historyInfoContent whiteoverlay">
                                    <div class="tab-content" id="pills-tabContent">
                                        <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">

                                        @if(count($assign_history)>0)

                                            @foreach($assign_history as $datas)
                                            <div style="background-color: #F8F2F3;border-radius: 10px;" class="singleItem row">
                                                <div class="col-md-12 col-sm-6 col-12">
                                                    <div style="margin-top: 20px;margin-bottom: 20px;" class="historyItem formInfo d-flex align-items-center">
                                                        <div class="inputLabel">
                                                            <img class="rounded-circle" alt="100x100" src="{{ $datas->campaign_image }}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="historyContent">
                                                            <h5 style="color:#CE367F;"><b>{{ $datas->campaign_title }}</b></h5>

                                                            <h6> Duration: {{ $datas->campaign_start_date }} to {{ $datas->campaign_end_date }}</h6>
                                                            <h6> Category: <span style="color: #FFB925;">{{ $datas->category_name }}</span> </h6>
                                                            <h6> Submission Date: {{ $datas->campaign_start_date }} </h6>
                                                            <div class="viewBtn">
                                                                <button type="button" data-mobile="{{\Auth::check()?\Auth::user()->user_mobile:''}}" data-campain="{{$datas->id}}" data-view_type="assign-history" class="btn myModalBtn">View Details</button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            @endforeach
                                            @else
                                                <div style="background-color: #F8F2F3;border-radius: 10px;" class="singleItem row">
                                                    <div class="col-md-12 col-sm-6 col-12">
                                                        <div style="margin-top: 20px;margin-bottom: 20px;" class="historyItem formInfo d-flex align-items-center">

                                                            <div class="historyContent">
                                                                <h5 style="color:#CE367F;"><b>You have no History-ToDo</b></h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                        @endif

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if(isset($History))
                            <div class="tab-pane fade" id="pills-rewards" role="tabpanel" aria-labelledby="pills-history-tab">
                                <div class="historyInfoContent whiteoverlay">
                                    <div class="tab-content" id="pills-tabContent">
                                        <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">

                                        @if(count($History)>0)

                                            @foreach($History as $data)
                                            <div style="background-color: #F8F2F3;border-radius: 10px;" class="singleItem row">
                                                <div class="col-md-12 col-sm-6 col-12">
                                                    <div style="margin-top: 20px;margin-bottom: 20px;" class="historyItem formInfo d-flex align-items-center">
                                                        <div class="inputLabel">
                                                            <img class="rounded-circle" alt="100x100" src="{{ $data->campaign_image }}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="historyContent">
                                                            <h5 style="color:#CE367F;"><b>{{ $data->campaign_title }}</b></h5>
                                                            <h6> Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</h6>
                                                            <h6> Category: <span style="color: #FFB925;">{{ $data->category_name }}</span> </h6>
                                                            <h6> Submission Date: {{ $data->updated_at }}</h6>
                                                            <div class="viewBtn">
                                                                <button  type="button" data-mobile="{{\Auth::check()?\Auth::user()->user_mobile:''}}" data-campain="{{$data->campaign_id}}" data-view_type="history" class="btn myModalBtn">View Details</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>


                                            @endforeach
                                        @else
                                            <div class="col-12">
                                                <p class="mb-5 note">You have no Campaign history.</p>
                                            </div>
                                        @endif





                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="col-12">
                                <p class="mb-5 note">You have no Campaign history.</p>
                            </div>
                        
                        @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




<script src="{{asset('/frontend/js/jquery-3.5.1.min.js')}}"></script>
<script src="{{asset('/frontend/js/axios.min.js')}}"></script>

<script>
    $(document).ready(function() {
        $(".myModalBtn").click(function() {
            var mobile = jQuery(this).data('mobile');
            var campaign = jQuery(this).data('campain');
            var view_type = jQuery(this).data('view_type');

            $.ajax({
                url: '{{url('/survey/show-details')}}',
                type: "POST",
                // dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                data: {
                    mobile: mobile,
                    campaign: campaign,
                    view_type: view_type
                },
                success: function(response) {
                    //alert('hi');

                console.log(response);

                    $('.show_table').html(response);
                    $('.myModal').modal();
                },

            });


            //  $(".myModal").modal();
        });
    });


    function submitButtonEnable() {
        $("#btnProfile").attr("disabled", false);
    }
    $("#district").on('change', submitButtonEnable);


    function getSubDistrictCodeForProfile(value) {

            console.log(value);
            document.getElementById('district');

            var site_url = '{{url('/')}}';
            console.log(site_url);
            axios.get(site_url+'/get-upozila-ForProfile/'+value)
                .then(function (response) {
                    // handle success
                    console.log(response);
                    if(response){
                        document.getElementById('postalCode').innerHTML = response.data;
                        // document.getElementById('zipcodeInput').innerHTML = '<input class="userInput" name="surveyer_post_code" type="text" class="form-control border-info placeicon fas" value="" readonly>';
                    }
                })
                .catch(function (error) {
                    // handle error
                    console.log(error);
                })
                .then(function () {
                    // always executed
                });
    }

    function getZipCodeForProfile(value) {

            console.log(value);
            var site_url = '{{url('/')}}';
            console.log(site_url);
            var district = document.getElementById('district').value;


            axios.get(site_url+'/get-zip-code-ForProfile/'+value+'/'+district)
                .then(function (response) {
                    // handle success
                    if(response){


                        document.getElementById('zipcode').innerHTML = response.data;

                    }
                })
                .catch(function (error) {
                    // handle error
                    console.log(error);
                })
                .then(function () {
                    // always executed
                });
        }
</script>

<script type="text/javascript">
    $('#postal_img_large').change(function () {
            let reader = new FileReader();
            reader.onload = (e) => {
                $('#image_preview_postal_img_large').attr('src', e.target.result);
                console.log('ssss');
                $('.picsaveBtn').removeClass('hide');
            }
            reader.readAsDataURL(this.files[0]);

        });
</script>

@endsection

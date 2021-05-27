@extends('frontend.layouts.CommonApp')
@section('title', 'Profile')
@section('content')
<!-- Page Content -->

@if(is_object($profile))
    @if(isset($profile))
        @if(Session::get('user_role')=='surveyer')
            @php
                $p_image=    $profile->surveyerinfo->surveyer_profile_image;
                $p_name=     $profile->surveyerinfo->surveyer_name;
                $p_mobile=   $profile->surveyerinfo->surveyer_mobile;
                $p_gender=   $profile->surveyerinfo->participate_gender;
                $p_age=      $profile->surveyerinfo->participate_age;
                $p_religion= $profile->surveyerinfo->participate_religion;
                $p_job=      $profile->surveyerinfo->participate_occupation;
                $p_email=    $profile->surveyerinfo->surveyer_email;
                $p_district= $profile->surveyerinfo->surveyer_district;
                $p_nid=      $profile->surveyerinfo->surveyer_nid;
                $p_postCode= $profile->surveyerinfo->surveyer_post_code;
                $p_address=  $profile->surveyerinfo->surveyer_address;
                $p_zone=     $profile->surveyerinfo->surveyer_zone;
                $p_school=   $profile->surveyerinfo->participate_school;
                $p_college=  $profile->surveyerinfo->participate_collage;
                $p_versity=  $profile->surveyerinfo->participate_university;
                $p_company=  $profile->surveyerinfo->participate_company;
                $p_employ=   $profile->surveyerinfo->participate_designation;
                $p_member=   $profile->surveyerinfo->participate_family_member;
                $p_details=  $profile->surveyerinfo->participate_family_details; 
            @endphp
        @else

            @php
                $p_image=    $profile->participateinfo->participate_profile_image;
                $p_name=     $profile->participateinfo->participate_name;
                $p_mobile=   $profile->participateinfo->participate_mobile;
                $p_gender=   $profile->participateinfo->participate_gender;
                $p_age=      $profile->participateinfo->participate_date_of_birth;
                $p_religion= $profile->participateinfo->participate_religion;
                $p_job=      $profile->participateinfo->participate_occupation;
                $p_email=    $profile->participateinfo->participate_email;
                $p_district= $profile->participateinfo->participate_district;
                $p_nid=      $profile->participateinfo->participate_nid;
                $p_postCode= $profile->participateinfo->participate_post_code;
                $p_address=  $profile->participateinfo->participate_address;
                $p_zone=     $profile->participateinfo->participate_zone;
                $p_school=   $profile->participateinfo->participate_school;
                $p_college=  $profile->participateinfo->participate_collage;
                $p_versity=  $profile->participateinfo->participate_university;
                $p_company=  $profile->participateinfo->participate_company;
                $p_employ=   $profile->participateinfo->participate_designation; 
                $p_member=   $profile->participateinfo->participate_family_member; 
                $p_details=  $profile->participateinfo->participate_family_details; 
            @endphp
        @endif    

    @endif
@else
 @php
        header("Location: " . URL::to('/'), true, 302);
        exit();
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
                        <form class="form-horizontal" role="form" method="POST" action="https://cms.surveylancer.com/api/v2/webUserImageUpload" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="imgBox">
                                @if((Session::get('user_role')=='surveyer') || (Session::get('user_role')=='participate') )
                                    @if($p_image)
                                    <img id="image_preview_postal_img_large" src="{{ $p_image }}" alt="img">
                                    @endif
                                    @if(!$p_image)
                                    <img id="image_preview_postal_img_large" src="{{asset('frontend/image/blank-user-profile-picture.jpg')}}" alt="img">
                                    @endif
                                @endif
                                <label for="postal_img_large" class="uploadImg">
                                    <i id="file" class="fa fa-camera"></i>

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
                    <h3 class="userName">{{ ucfirst($p_name) }}</h3>
                    <p class="phone">{{ $p_mobile }}
                        <!-- <br> {{Session::get('user_mobile')}} {{Session::get('user_role')}}</p> -->
                        <div class="progress">
                            <div class="progress-bar bg-info" role="progressbar" style="width: {{isset($profile->profile_complete_percent) ? $profile->profile_complete_percent : ''}}%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="proComplete">
                            Profile Complete {{isset($profile->profile_complete_percent)? $profile->profile_complete_percent : ''}}%</p>
                        <div class="userInfoTab">
                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true"><i class="far fa-user-circle"></i> Profile</a>
                                </li>
                                @if(Session::get('user_role')=='surveyer')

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
                                                                        <input class="userInput" name="surveyer_name" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst($p_name) }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Gender
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <select name="surveyer_gender" id="cars" class="userInput form-control border-info placeicon" >

                                                                          <option value="">Select Your Gender</option>
                                                                          <option {{ ($p_gender == 'Male')?'selected' :''}} value="Male">Male</option>
                                                                          <option {{ ($p_gender == 'Female')?'selected' :''}} value="Female">Female</option>
                                                                          <option {{ ($p_gender == 'Others')?'selected' :''}} value="Others">Others</option>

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
                                                                        <select name="surveyer_age" id="cars" class="userInput form-control border-info placeicon" >
                                                                          <option value="">&nbsp;Select Age</option>
                                                                          <option {{ ($p_age == '0-18')?'selected' :''}} value="0-18">0-18</option>
                                                                          <option {{ ($p_age == '19-25')?'selected' :''}} value="19-25">19-25</option>
                                                                          <option {{ ($p_age == '26-35')?'selected' :''}} value="26-35">26-35</option>
                                                                          <option {{ ($p_age == '36-50')?'selected' :''}} value="36-50">36-50</option>
                                                                          <option {{ ($p_age == '51-100')?'selected' :''}} value="50-100">51-100</option>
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
                                                                        <select name="surveyer_religion" id="cars" class="userInput form-control border-info placeicon" >

                                                                            <option value="">&nbsp;Select Your Religion</option>

                                                                            <option {{ ($p_religion == 'islam')?'selected' :''}} value="islam">Islam</option>

                                                                            <option {{ ($p_religion == 'christianity')?'selected' :''}} value="christianity">Christianity</option>

                                                                            <option {{ ($p_religion == 'Hinduism')?'selected' :''}} value="Hinduism">Hinduism</option>
                                                                            <option {{ ($p_religion == 'buddhism')?'selected' :''}} value="buddhism">Buddhism</option>
                                                                            <option {{ ($p_religion == 'others')?'selected' :''}} value="others">Others</option>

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

                                                                    <select name="surveyer_occupation" id="cars" class="userInput form-control border-info placeicon" >
                                                                        <option value="">&nbsp;Select Occupation</option>

                                                                            <option {{ ($p_job == 'Accountant')?'selected' :''}}  value="Accountant">Accountant</option>
                                                                            <option {{ ($p_job == 'Actor')?'selected' :''}}  value="Actor">Actor</option>
                                                                            <option {{ ($p_job == 'Architect')?'selected' :''}}  value="Architect">Architect</option>
                                                                            <option {{ ($p_job == 'Artist')?'selected' :''}}  value="Artist">Artist</option>
                                                                            <option {{ ($p_job == 'Banker')?'selected' :''}}  value="Banker">Banker</option>
                                                                            <option {{ ($p_job == 'Beautician')?'selected' :''}}  value="Beautician">Beautician</option>
                                                                            <option {{ ($p_job == 'Broker')?'selected' :''}}  value="Broker">Broker</option>
                                                                            <option {{ ($p_job == 'Business')?'selected' :''}}  value="Business">Business/Entrepreneure</option>
                                                                            <option {{ ($p_job == 'Chef')?'selected' :''}}  value="Chef">Chef</option>
                                                                            <option {{ ($p_job == 'Copywriter')?'selected' :''}}  value="Copywriter">Copywriter</option>
                                                                            <option {{ ($p_job == 'Customer_Care_Officer')?'selected' :''}}  value="Customer_Care_Officer">Customer Care Officer</option>
                                                                            <option {{ ($p_job == 'Dancer')?'selected' :''}}  value="Dancer">Dancer</option>
                                                                            <option {{ ($p_job == 'Dentist')?'selected' :''}}  value="Dentist">Dentist</option>
                                                                            <option {{ ($p_job == 'Designer')?'selected' :''}}  value="Designer">Designer</option>
                                                                            <option {{ ($p_job == 'Director')?'selected' :''}}  value="Director">Director</option>
                                                                            <option {{ ($p_job == 'Doctor')?'selected' :''}}  value="Doctor">Doctor</option>
                                                                            <option {{ ($p_job == 'Engineer')?'selected' :''}}  value="Engineer">Engineer</option>
                                                                            <option {{ ($p_job == 'Event_Manager')?'selected' :''}}  value="Event_Manager">Event Manager</option>
                                                                            <option {{ ($p_job == 'Fashion_Designer')?'selected' :''}}  value="Fashion_Designer">Fashion Designer</option>
                                                                            <option {{ ($p_job == 'Freelancer')?'selected' :''}}  value="Freelancer">Freelancer</option>
                                                                            <option {{ ($p_job == 'Govt_Service')?'selected' :''}}  value="Govt_Service">Govt Service</option>
                                                                            <option {{ ($p_job == 'House_wife')?'selected' :''}}  value="House_wife">House wife</option>
                                                                            <option {{ ($p_job == 'Instructor')?'selected' :''}}  value="Instructor">Instructor</option>
                                                                            <option {{ ($p_job == 'IT_Specialist')?'selected' :''}}  value="IT_Specialist">IT Specialist</option>
                                                                            <option {{ ($p_job == 'Journalist')?'selected' :''}}  value="Journalist">Journalist</option>
                                                                            <option {{ ($p_job == 'Lawyer')?'selected' :''}}  value="Lawyer">Lawyer</option>
                                                                            <option {{ ($p_job == 'Librarian')?'selected' :''}}  value="Librarian">Librarian</option>
                                                                            <option {{ ($p_job == 'Mechanic')?'selected' :''}}  value="Mechanic">Mechanic</option>
                                                                            <option {{ ($p_job == 'Merchandiser')?'selected' :''}}  value="Merchandiser">Merchandiser</option>
                                                                            <option {{ ($p_job == 'Musician')?'selected' :''}}  value="Musician">Musician</option>
                                                                            <option {{ ($p_job == 'News_Presenter')?'selected' :''}}  value="News_Presenter">News Presenter</option>
                                                                            <option {{ ($p_job == 'NGO')?'selected' :''}}  value="NGO">NGO</option>
                                                                            <option {{ ($p_job == 'Nurse')?'selected' :''}}  value="Nurse">Nurse</option>
                                                                            <option {{ ($p_job == 'Pharmacist')?'selected' :''}}  value="Pharmacist">Pharmacist</option>
                                                                            <option {{ ($p_job == 'Photographer')?'selected' :''}}  value="Photographer">Photographer</option>
                                                                            <option {{ ($p_job == 'Plumber')?'selected' :''}}  value="Plumber">Plumber</option>
                                                                            <option {{ ($p_job == 'Radio_Jockey')?'selected' :''}}  value="Radio_Jockey">Radio Jockey</option>
                                                                            <option {{ ($p_job == 'Researcher')?'selected' :''}}  value="Researcher">Researcher</option>
                                                                            <option {{ ($p_job == 'Sailor')?'selected' :''}}  value="Sailor">Sailor</option>
                                                                            <option {{ ($p_job == 'Salesman')?'selected' :''}}  value="Salesman">Salesman/Clerk</option>
                                                                            <option {{ ($p_job == 'Scientist')?'selected' :''}}  value="Scientist">Scientist</option>
                                                                            <option {{ ($p_job == 'Shopkeeper')?'selected' :''}}  value="Shopkeeper">Shopkeeper</option>
                                                                            <option {{ ($p_job == 'Sports_Person')?'selected' :''}}  value="Sports_Person">Sports Person</option>
                                                                            <option {{ ($p_job == 'student')?'selected' :''}}  value="student">Student</option>
                                                                            <option {{ ($p_job == 'Teacher')?'selected' :''}}  value="Teacher">Teacher</option>
                                                                            <option {{ ($p_job == 'Video_Jockey')?'selected' :''}}  value="Video_Jockey">Video Jockey</option>
                                                                            <option {{ ($p_job == 'Writer')?'selected' :''}}  value="Writer">Writer</option>
                                                                            <option {{ ($p_job == 'Skilled_Worker')?'selected' :''}}  value="Skilled_Worker">Skilled Worker</option>
                                                                            <option {{ ($p_job == 'Supervisor_Foreman')?'selected' :''}}  value="Supervisor_Foreman">Supervisor/Foreman</option>
                                                                            <option {{ ($p_job == 'House_Land_Rent_income')?'selected' :''}}  value="House_Land_Rent_income">House/Land Rent income</option>
                                                                            <option {{ ($p_job == 'Officer_Executive')?'selected' :''}}  value="Officer_Executive">Officer/Jr. Executive</option>
                                                                            <option {{ ($p_job == 'Senior_Officer')?'selected' :''}}  value="Senior_Officer">Senior Officer</option>
                                                                            <option {{ ($p_job == 'Management_High_Official')?'selected' :''}}  value="Management_High_Official">Management_High_Official</option>
                                                                            <option {{ ($p_job == 'Government_Employee')?'selected' :''}}  value="Government_Employee">Government Employee</option>
                                                                            <option {{ ($p_job == 'Self_Employed')?'selected' :''}}  value="Self_Employed">Self Employed (Doctor/Engineer/Lawyer)</option>
                                                                            <option {{ ($p_job == 'Agricluture_Farming')?'selected' :''}}  value="Agricluture_Farming">Agricluture/Farming</option>
                                                                            <option {{ ($p_job == 'Unemployed')?'selected' :''}}  value="Unemployed">Unemployed</option>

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
                                                                        <input class="userInput" name="surveyer_nid" type="text" class="form-control border-info placeicon fas" value="{{ $p_nid }}">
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
                                                                        <input class="userInput" name="surveyer_mobile" type="text" class="form-control border-info placeicon fas" value="{{ $p_mobile }}" readonly>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Email
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_email" type="text" class="form-control border-info placeicon fas" value="{{ $p_email }}">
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
                                                        <option value="">Select District</option>

                                                        <!-- @if(!empty($districts))
                                                            @foreach($districts as $district)
                                                                <option
                                                                    value="{{$district->id}}">{{$district->name}}</option>
                                                            @endforeach
                                                        @endif -->

                                                        @if(!empty($all_district))
                                                        @foreach($all_district as $key =>$list)
                                                            <option {{ ($p_district == $list)?'selected' :''}} value="{{$list}}">{{$list}}</option>
                                                        @endforeach
                                                        @endif

                                                    </select>


                                                                    </div>
                                                                </div>
                                                            </div>

                                
                                                            <div class="col-md-12 col-sm-12 col-12" id="postalCode">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Upazila
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_address" type="text" class="form-control border-info placeicon fas" value="{{ $p_address }}" readonly>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12" id="zipcode">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Zip code
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_post_code" type="text" class="form-control border-info placeicon fas" value="{{ $p_postCode }}" readonly>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Address
                                                                    </div>
                                                                    <div class="userInputField">

                                                                        <textarea class="userInput" name="surveyer_address" class="form-control border-info placeicon fas" rows="3"> {{$p_address }}</textarea>

                                                                    </div>
                                                                </div>
                                                            </div> -->
                                                            <!-- <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Zone
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_zone" type="text" class="form-control border-info placeicon fas" value="{{ $p_zone }}">
                                                                    </div>
                                                                </div>
                                                            </div> -->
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
                                                                        <input class="userInput" name="surveyer_school" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst($p_school) }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        College
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_collage" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst($p_college) }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        University
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_university" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst($p_versity) }}">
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
                                                                        <input class="userInput" name="surveyer_company_name" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst($p_company) }}">

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Designation
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_company_designation" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst($p_employ) }}">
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
                                                                        <input class="userInput" name="surveyer_family_member" type="text" class="form-control border-info placeicon fas" value="{{ $p_member}}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12 col-sm-12 col-12">
                                                                <div class="formInfo d-flex align-items-center">
                                                                    <div class="inputLabel">
                                                                        Family details
                                                                    </div>
                                                                    <div class="userInputField">
                                                                        <input class="userInput" name="surveyer_family_details" type="text" class="form-control border-info placeicon fas" value="{{ ucfirst($p_details) }}">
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
                        @if(isset($assign_history))
                            <div class="tab-pane fade" id="pills-history" role="tabpanel" aria-labelledby="pills-history-tab">
                                <div class="historyInfoContent whiteoverlay">
                                    <div class="tab-content" id="pills-tabContent">
                                        <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                                        
                                        @if(count($assign_history->all_content)>0)

                                            @foreach($assign_history->all_content as $datas)
                                            <div style="background-color: #F8F2F3;border-radius: 10px;" class="singleItem row">
                                                <div class="col-md-12 col-sm-6 col-12">
                                                    <div style="margin-top: 20px;margin-bottom: 20px;" class="historyItem formInfo d-flex align-items-center">
                                                        <div class="inputLabel">
                                                            <img class="rounded-circle" alt="100x100" src="https://cms.surveylancer.com/{{ $datas->campaign_image }}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="historyContent">
                                                            <h5 style="color:#CE367F;"><b>{{ $datas->campaign_title }}</b></h5>

                                                            <h6> Duration: {{ $datas->campaign_start_date }} to {{ $datas->campaign_end_date }}</h6>
                                                            <h6> Category: <span style="color: #FFB925;">{{ $datas->category_name }}</span> </h6>
                                                            <h6> Submission Date: {{ $datas->campaign_start_date }} </h6>
                                                            <div class="viewBtn">
                                                                <button type="button" data-mobile="{{Session::get('user_mobile')}}" data-campain="{{$datas->id}}" data-role="11" class="btn myModalBtn">View Details</button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            @endforeach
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

                                        @if($History->campaign_participate_info!='There are no participate campaign info')

                                            @foreach($History->campaign_participate_info as $data)
                                            <div style="background-color: #F8F2F3;border-radius: 10px;" class="singleItem row">
                                                <div class="col-md-12 col-sm-6 col-12">
                                                    <div style="margin-top: 20px;margin-bottom: 20px;" class="historyItem formInfo d-flex align-items-center">
                                                        <div class="inputLabel">
                                                            <img class="rounded-circle" alt="100x100" src="https://cms.surveylancer.com/{{ $data->campaign_image }}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="historyContent">
                                                            <h5 style="color:#CE367F;"><b>{{ $data->campaign_title }}</b></h5>
                                                            <h6> Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</h6>
                                                            <h6> Category: <span style="color: #FFB925;">{{ $data->category_name }}</span> </h6>
                                                            <h6> Submission Date: {{ $data->updated_at }}</h6>
                                                            <div class="viewBtn">
                                                                <button  type="button" data-mobile="{{Session::get('user_mobile')}}" data-campain="{{$data->campaign_id}}" data-role="12" class="btn myModalBtn">View Details</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>


                                            @endforeach
                                        @else
                                            <div class="col-12">
                                                <p class="mb-5 note">You have no Campain history.</p>
                                            </div>
                                        @endif





                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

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


    function getSubDistrictCodeForProfile(value) {

            console.log(value);
            document.getElementById('district');


            axios.get(`/get-upozila-ForProfile/${value}`)
                .then(function (response) {
                    // handle success
                    if(response){

                        document.getElementById('postalCode').innerHTML = response.data;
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

            let district = document.getElementById('district').value;


            axios.get(`/get-zip-code-ForProfile/${value}/${district}`)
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
            }
            reader.readAsDataURL(this.files[0]);

        });
</script>

@endsection
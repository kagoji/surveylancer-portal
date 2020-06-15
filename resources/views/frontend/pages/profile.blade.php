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
    }
 
@endphp
<!-- class="profileMainContent" -->
<div class="rewardsContent">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4 col-sm-12 col-12">
                <div class="progileInfo">
                    <div class="profileImg">
                        <div class="imgBox">
                            @if($profile_image)
                            <img src="{{ $profile_image }}" alt="img">
                            @endif
                            <label for="uploadImg" class="uploadImg">
                                <i class="fa fa-camera"></i>
                                <input type="file" id="uploadImg">
                            </label>
                        </div>
                    </div>
                    <h3 class="userName">{{ $profile_name }}</h3>
                    <p class="phone">{{ $profile_mobile }}
                        <!-- <br> {{Session::get('user_mobile')}} {{Session::get('user_role')}}</p> -->
                    <div class="progress">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 85%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="proComplete">Profile Complete 85%</p>
                    <div class="userInfoTab">
                        <ul class="nav nav-pills" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true"><i class="far fa-user-circle"></i> Profile</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-history-tab" data-toggle="pill" href="#pills-history" role="tab" aria-controls="pills-profile" aria-selected="false"><i class="fa fa-history"></i> History-ToDo</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-rewards-tab" data-toggle="pill" href="#pills-rewards" role="tab" aria-controls="pills-profile" aria-selected="false"><i class="fa fa-gift"></i> History-Lancer</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-notification-tab" data-toggle="pill" href="#pills-notification" role="tab" aria-controls="pills-contact" aria-selected="false"><i class="fas fa-bell"></i> Notification</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-8 col-sm-12 col-12">
                <div class="profileBodyContent">
                    <div class="userTabMainContent">
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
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
                                                <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                                                    <div class="row">
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Name
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    {{ $profile_name }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Gender
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    {{ $profile_gender }}
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Blood
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    AB+
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Nation
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    Bangladesh
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Age
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    {{ $profile_age }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Religion
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    {{ $profile_religion }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Job
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    {{ $profile_occupation }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    NID
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    4170321654
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="pillsrofile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                                    <div class="row">
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Mobile
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    {{ $profile_mobile }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Email
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    {{ $profile_email }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    District
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    {{ $profile_district }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Postcode
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    1234
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="pillsontact" role="tabpanel" aria-labelledby="pills-contact-tab">
                                                    <div class="row">
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    School
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    Dhanmondi School
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    College
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    Dhanmondi College
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    University
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    Dhaka University
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="pillswork" role="tabpanel" aria-labelledby="pills-work-tab">
                                                    <div class="row">
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Company Name
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    Survey Lancer
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Designation
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    Surveyer
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="pillsfamily" role="tabpanel" aria-labelledby="pills-family-tab">
                                                    <div class="row">
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Family Member
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    5
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Family details
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    none
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-history" role="tabpanel" aria-labelledby="pills-history-tab">
                                <div class="historyInfoContent">
                                    <div class="tab-content" id="pills-tabContent">
                                        <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                                            @php
                                             if(Session::get('user_role')=='surveyer'){
                                            @endphp
                                            @foreach($toDoHistory_all_content as $data[0])
                                            <div style="background-color: #F8F2F3;border-radius: 10px;" class="row">
                                                <div class="col-md-12 col-sm-6 col-12">
                                                    <div style="margin-top: 20px;margin-bottom: 20px;" class="formInfo d-flex align-items-center">
                                                        <div style="" class="inputLabel">
                                                            <img style="width: 160px;height: 160px;" class="rounded-circle" alt="100x100" src="http://cms.surveylancer.com/{{ $data[0]->campaign_image }}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="">
                                                            <h5 style="color:#CE367F;"><b>{{ $data[0]->campaign_title }}</b></h5>
                                                            <h6 style=""> Duration: {{ $data[0]->campaign_start_date }} to {{ $data[0]->campaign_end_date }}</h6>
                                                            <h6 style=""> Category: <span style="color: #FFB925;">{{ $data[0]->category_name }}</span> </h6>
                                                            <h6 style=""> Submission Date: 25 Feb 2020 </h6>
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
                                            @foreach($LancerHistory_all_content as $data[0])
                                            <div style="background-color: #F8F2F3;border-radius: 10px;" class="row">
                                                <div class="col-md-12 col-sm-6 col-12">
                                                    <div style="margin-top: 20px;margin-bottom: 20px;" class="formInfo d-flex align-items-center">
                                                        <div style="" class="inputLabel">
                                                            <img style="width: 160px;height: 160px;" class="rounded-circle" alt="100x100" src="http://cms.surveylancer.com/{{ $data[0]->campaign_image }}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="">
                                                            <h5 style="color:#CE367F;"><b>{{ $data[0]->campaign_title }}</b></h5>
                                                            <h6 style=""> Duration: {{ $data[0]->campaign_start_date }} to {{ $data[0]->campaign_end_date }}</h6>
                                                            <h6 style=""> Category: <span style="color: #FFB925;">{{ $data[0]->category_name }}</span> </h6>
                                                            <h6 style=""> Submission Date: {{ $data[0]->updated_at }}</h6>
                                
                                
                                    <!-- <button style="background: #CE367F;margin:  15px;" type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">View</button> -->
                                      <!-- The Modal -->
                                      
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                                @endforeach


  <div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Modal Header</h4>
      </div>
      <div class="modal-body">
        <p>Some text in the modal.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<script type="text/javascript">
     $(window).load(function(){        
   $('#myModal').modal('show');
    }); 
</script>


                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Notification Section START-->
                            <div class="tab-pane fade" id="pills-notification" role="tabpanel" aria-labelledby="pills-notification-tab">
                                <div class="historyInfoContent">
                                    <div class="tab-content" id="pills-tabContent">
                                        <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                                            <div style="background-color: #F8F2F3;border-radius: 10px;" class="row">
                                                <div class="col-md-12 col-sm-6 col-12">
                                                    <div style="margin-top: 20px;margin-bottom: 20px;" class="formInfo d-flex align-items-center">
                                                        <div style="" class="inputLabel">
                                                            <img class="rounded-circle" alt="100x100" src="{{asset('frontend/image/messi_small.png')}}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="">
                                                            <h6 style=""> New Survey Arrival! </h6>
                                                            <h5 style="color:#CE367F;"><b>Best Player in World?</b></h5>
                                                            <h6 style=""> Category: <span style="color: #FFB925;">Food</span> </h6>
                                                            <h6 style=""> Submission Date: 25 Feb 2020 </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div style="background-color: #F8F2F3;border-radius: 10px;margin-top: 15px;" class="row">
                                                <div class="col-md-12 col-sm-6 col-12">
                                                    <div style="margin-top: 20px;margin-bottom: 20px;" class="formInfo d-flex align-items-center">
                                                        <div style="" class="inputLabel">
                                                            <img class="rounded-circle" alt="100x100" src="{{asset('frontend/image/messi_small.png')}}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="">
                                                            <h6 style=""> New Survey Arrival! </h6>
                                                            <h5 style="color:#CE367F;"><b>Best Player in World?</b></h5>
                                                            <h6 style=""> Category: <span style="color: #FFB925;">Food</span> </h6>
                                                            <h6 style=""> Submission Date: 25 Feb 2020 </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div style="background-color: #F8F2F3;border-radius: 10px;margin-top: 15px;" class="row">
                                                <div class="col-md-12 col-sm-6 col-12">
                                                    <div style="margin-top: 20px;margin-bottom: 20px;" class="formInfo d-flex align-items-center">
                                                        <div style="" class="inputLabel">
                                                            <img class="rounded-circle" alt="100x100" src="{{asset('frontend/image/messi_small.png')}}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="">
                                                            <h6 style=""> New Survey Arrival! </h6>
                                                            <h5 style="color:#CE367F;"><b>Best Player in World?</b></h5>
                                                            <h6 style=""> Category: <span style="color: #FFB925;">Food</span> </h6>
                                                            <h6 style=""> Submission Date: 25 Feb 2020 </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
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



@endsection
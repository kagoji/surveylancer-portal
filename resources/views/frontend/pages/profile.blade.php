@extends('frontend.layouts.CommonApp')
@section('title', 'Profile')
@section('content')
<!-- Page Content -->


<!-- class="profileMainContent" -->
<div class="rewardsContent">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4 col-sm-12 col-12">
                <div class="progileInfo">
                    <div class="profileImg">
                        <div class="imgBox">
                            @if($profileData->surveyer_profile_image)
                            <img src="{{ $profileData->surveyer_profile_image }}" alt="img">
                            @endif
                            <label for="uploadImg" class="uploadImg">
                                <i class="fa fa-camera"></i>
                                <input type="file" id="uploadImg">
                            </label>
                        </div>
                    </div>
                    <h3 class="userName">{{ $profileData->surveyer_name }}</h3>
                    <p class="phone">{{ $profileData->surveyer_mobile }}
                        <!-- <br> {{Session::get('user_mobile')}} --></p>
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
                                <a class="nav-link" id="pills-history-tab" data-toggle="pill" href="#pills-history" role="tab" aria-controls="pills-profile" aria-selected="false"><i class="fa fa-history"></i> History</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-rewards-tab" data-toggle="pill" href="#pills-rewards" role="tab" aria-controls="pills-profile" aria-selected="false"><i class="fa fa-gift"></i> Rewards</a>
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
                                                                    {{ $profileData->surveyer_name }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Gender
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    {{ $profileData->participate_gender }}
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
                                                                    {{ $profileData->participate_age }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Religion
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    {{ $profileData->participate_religion }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div style="width: 140px;text-align:center;" class="inputLabel">
                                                                    Job
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    {{ $profileData->participate_occupation }}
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
                                                    <h1>Contact</h1>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Atque odio voluptatem harum libero non autem impedit animi culpa nihil ea vero expedita officia sit ex, praesentium obcaecati ducimus natus necessitatibus sint accusamus nostrum dolorum voluptatibus. Debitis omnis culpa perferendis alias quae delectus? Maiores sapiente ut molestias dolore mollitia provident, ab tempora a itaque explicabo aliquid ad nobis, quam amet quaerat, asperiores laborum nesciunt et voluptas? Magnam quidem natus aspernatur beatae eveniet nisi ea molestiae delectus, ipsum placeat, voluptatum qui reprehenderit enim. Alias facilis dicta, ipsa ea nisi sequi, beatae, distinctio et minus repellat recusandae quos officia mollitia sed voluptatum iure!
                                                </div>
                                                <div class="tab-pane fade" id="pillsontact" role="tabpanel" aria-labelledby="pills-contact-tab">
                                                    <h1>Education</h1> Lorem ipsum dolor sit amet consectetur, adipisicing elit. Necessitatibus consectetur excepturi odit fugit optio, et ratione esse dolorum architecto ullam ea odio rerum illo sapiente quaerat quam minima magnam. Impedit nesciunt ab dignissimos? Dignissimos eos nulla culpa quam nostrum sed atque cupiditate mollitia inventore ex! Consequuntur, reiciendis! Ullam, ab! Eos?
                                                </div>
                                                <div class="tab-pane fade" id="pillswork" role="tabpanel" aria-labelledby="pills-work-tab">
                                                    <h1>Work</h1> Lorem ipsum dolor sit amet consectetur, adipisicing elit. Necessitatibus consectetur excepturi odit fugit optio, et ratione esse dolorum architecto ullam ea odio rerum illo sapiente quaerat quam minima magnam. Impedit nesciunt ab dignissimos? Dignissimos eos nulla culpa quam nostrum sed atque cupiditate mollitia inventore ex! Consequuntur, reiciendis! Ullam, ab! Eos?
                                                </div>
                                                <div class="tab-pane fade" id="pillsfamily" role="tabpanel" aria-labelledby="pills-family-tab">
                                                    <h1>Family</h1> Lorem ipsum dolor sit amet consectetur, adipisicing elit. Necessitatibus consectetur excepturi odit fugit optio, et ratione esse dolorum architecto ullam ea odio rerum illo sapiente quaerat quam minima magnam. Impedit nesciunt ab dignissimos? Dignissimos eos nulla culpa quam nostrum sed atque cupiditate mollitia inventore ex! Consequuntur, reiciendis! Ullam, ab! Eos?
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
                                            <div style="background-color: #F8F2F3;border-radius: 10px;" class="row">
                                                <div class="col-md-12 col-sm-6 col-12">
                                                    <div style="margin-top: 20px;margin-bottom: 20px;" class="formInfo d-flex align-items-center">
                                                        <div style="" class="inputLabel">
                                                            <img class="rounded-circle" alt="100x100" src="{{asset('frontend/image/cha_small.png')}}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="">
                                                            <h5 style="color:#CE367F;"><b>Best Coffee in Dhaka City?</b></h5>
                                                            <h6 style=""> Duration: 21 - 29 May, 2020 </h6>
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
                                                            <img class="rounded-circle" alt="100x100" src="{{asset('frontend/image/burger_small.png')}}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="">
                                                            <h5 style="color:#CE367F;"><b>Best Burger in Dhaka City?</b></h5>
                                                            <h6 style=""> Duration: 21 - 29 May, 2020 </h6>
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
                                                            <img class="rounded-circle" alt="100x100" src="{{asset('frontend/image/cha_small.png')}}" data-holder-rendered="true">
                                                        </div>
                                                        <div class="">
                                                            <h5 style="color:#CE367F;"><b>Best Coffee in Dhaka City?</b></h5>
                                                            <h6 style=""> Duration: 21 - 29 May, 2020 </h6>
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
                            <div class="tab-pane fade" id="pills-rewards" role="tabpanel" aria-labelledby="pills-rewards-tab">
                                <div class="rewardItemWrap">
                        <div class="row">
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="rewardItem">
                                    <div class="reIcon">
                                        <img src="{{asset('frontend/image/47.Data-01.png')}}" alt="img" class="img-fluid">
                                    </div>
                                    <p class="text-center">1 GB internet data</p>
                                    <p class="text-center"> <span class="rightText"> 500 </span></p>
                                    <a href="#" class="claim">Claim</a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="rewardItem">
                                    <div class="reIcon">
                                        <img src="{{asset('frontend/image/48.T-shirt-01.png')}}" alt="img" class="img-fluid">
                                    </div>
                                    <p class="text-center">Polo T-Shirt</p>
                                    <p class="text-center"> <span class="rightText"> 1200 </span></p>
                                    <a href="#" class="claim">Claim</a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="rewardItem">
                                    <div class="reIcon">
                                        <img src="{{asset('frontend/image/49.Mug-01.png')}}" alt="img" class="img-fluid">
                                    </div>
                                    <p class="text-center">Coffee Mug</p>
                                    <p class="text-center"> <span class="rightText"> 900 </span></p>
                                    <a href="#" class="claim">Claim</a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="rewardItem">
                                    <div class="reIcon">
                                        <img src="{{asset('frontend/image/50.Clock-01.png')}}" alt="img" class="img-fluid">
                                    </div>
                                    <p class="text-center">Alarm Clock</p>
                                    <p class="text-center"> <span class="rightText"> 600 </span></p>
                                    <a href="#" class="claim">Claim</a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="rewardItem">
                                    <div class="reIcon">
                                        <img src="{{asset('frontend/image/51.Purse-01.png')}}" alt="img" class="img-fluid">
                                    </div>
                                    <p class="text-center">Women Purse</p>
                                    <p class="text-center"> <span class="rightText"> 700 </span></p>
                                    <a href="#" class="claim">Claim</a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="rewardItem">
                                    <div class="reIcon">
                                        <img src="{{asset('frontend/image/51.Football-01.png')}}" alt="img" class="img-fluid">
                                    </div>
                                    <p class="text-center">Football</p>
                                    <p class="text-center"> <span class="rightText"> 500 </span></p>
                                    <a href="#" class="claim">Claim</a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="rewardItem">
                                    <div class="reIcon">
                                        <img src="{{asset('frontend/image/48.T-shirt-01.png')}}" alt="img" class="img-fluid">
                                    </div>
                                    <p class="text-center">Mens Shirt</p>
                                    <p class="text-center"> <span class="rightText"> 800 </span></p>
                                    <a href="#" class="claim">Claim</a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="rewardItem">
                                    <div class="reIcon">
                                        <img src="{{asset('frontend/image/47.Data-01.png')}}" alt="img" class="img-fluid">
                                    </div>
                                    <p class="text-center">5 GB internet</p>
                                    <p class="text-center"> <span class="rightText"> 750 </span></p>
                                    <a href="#" class="claim">Claim</a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="rewardItem">
                                    <div class="reIcon">
                                        <img src="{{asset('frontend/image/50.Clock-01.png')}}" alt="img" class="img-fluid">
                                    </div>
                                    <p class="text-center">World Clock</p>
                                    <p class="text-center"> <span class="rightText"> 400 </span></p>
                                    <a href="#" class="claim">Claim</a>
                                </div>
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
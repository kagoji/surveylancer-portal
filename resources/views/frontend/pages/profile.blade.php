@extends('frontend.layouts.CommonApp')
@section('title', 'Profile')
@section('content')
<!-- Page Content -->



<div class="profileMainContent">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4 col-sm-12 col-12">
                <div class="progileInfo">
                    <div class="profileImg">
                        <div class="imgBox">
                            <img src="{{asset('frontend/image/me.jpg')}}" alt="img">
                            <label for="uploadImg" class="uploadImg">
                                <i class="fa fa-camera"></i>
                                <input type="file" id="uploadImg">
                            </label>
                        </div>
                    </div>
                    <h3 class="userName">Rifat Hasan</h3>
                    <p class="phone">01679647589</p>
                    <div class="progress">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <p class="proComplete">Profile Complete 85%</p>
                    <div class="userInfoTab">
                        <ul class="nav nav-pills" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true"><i class="fa fa-camera"></i> History</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false"><i class="fa fa-camera"></i> History</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false"><i class="fa fa-camera"></i> History</a>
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
                                                            <p>Basic info</p>
                                                            <div class="icon">
                                                                <i class="fas fa-phone-volume"></i>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pillsontact" role="tab" aria-controls="pills-contact" aria-selected="false">
                                                        <div class="item">
                                                            <p>Basic info</p>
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
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div class="inputLabel">
                                                                    Name
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    Rifat Hasan
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div class="inputLabel">
                                                                    Name
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    Rifat Hasan
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div class="inputLabel">
                                                                    Name
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    Rifat Hasan
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div class="inputLabel">
                                                                    Name
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    Rifat Hasan
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div class="inputLabel">
                                                                    Name
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    Rifat Hasan
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div class="inputLabel">
                                                                    Name
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    Rifat Hasan
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-12">
                                                            <div class="formInfo d-flex align-items-center">
                                                                <div class="inputLabel">
                                                                    Name
                                                                </div>
                                                                <div class="form-control userInput">
                                                                    Rifat Hasan
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="pillsrofile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                                    Lorem ipsum dolor sit amet, consectetur adipisicing elit. Atque odio voluptatem harum libero non autem impedit animi culpa nihil ea vero expedita officia sit ex, praesentium obcaecati ducimus natus necessitatibus sint accusamus nostrum dolorum voluptatibus. Debitis omnis culpa perferendis alias quae delectus? Maiores sapiente ut molestias dolore mollitia provident, ab tempora a itaque explicabo aliquid ad nobis, quam amet quaerat, asperiores laborum nesciunt et voluptas? Magnam quidem natus aspernatur beatae eveniet nisi ea molestiae delectus, ipsum placeat, voluptatum qui reprehenderit enim. Alias facilis dicta, ipsa ea nisi sequi, beatae, distinctio et minus repellat recusandae quos officia mollitia sed voluptatum iure!
                                                </div>
                                                <div class="tab-pane fade" id="pillsontact" role="tabpanel" aria-labelledby="pills-contact-tab">
                                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Necessitatibus consectetur excepturi odit fugit optio, et ratione esse dolorum architecto ullam ea odio rerum illo sapiente quaerat quam minima magnam. Impedit nesciunt ab dignissimos? Dignissimos eos nulla culpa quam nostrum sed atque cupiditate mollitia inventore ex! Consequuntur, reiciendis! Ullam, ab! Eos?
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ullam blanditiis, iure quidem non placeat deserunt atque error nostrum molestiae cumque neque quibusdam ad possimus sequi ducimus? Deleniti amet iure quae vitae consectetur harum architecto qui soluta ipsa hic. Ipsum, molestias debitis officia saepe enim totam possimus omnis sint eaque similique.
                            </div>
                            <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nihil reiciendis iusto officiis at unde magni nemo, neque perferendis veritatis eveniet.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
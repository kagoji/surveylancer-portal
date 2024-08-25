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

    <script src="{{asset('/frontend/js/popper.min.js')}}"></script>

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
                        <h3 class="loginSubTitle" class="text-left">Do Survey and Earn Money from <span
                                style="color: #CE367F;">Survey Lancer</span></h3>
                        <div class="img">
                            <img class="img-fluid" src="{{asset('frontend/image/group_bangladesh.png')}}">
                        </div>
                    </div>
                </div>








                <div class="col-sm-6 col-12 loginFormContent">

                    <div>
                        <br><br>
                        <h2 style="color: #ffffff;text-align: center;"><strong>Sign Up</strong></h2>
                        <br><br>

                        @if(session('type'))
                            <?php $data_type = session('type') ?>
                        @else
                            <?php $data_type = 'sdssds' ?>
                        @endif

                        <div class="signUpTab">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <a class="nav-link active" id="Freelancer-tab" data-toggle="tab" href="#Freelancer"
                                       role="tab" aria-controls="Freelancer" aria-selected="true">Freelancer</a>
                                    <a class="nav-link" id="Surveyer-tab" data-toggle="tab" href="#Surveyer" role="tab"
                                       aria-controls="Surveyer" aria-selected="false">Surveyor</a>
                                </div>
                            </nav>
                        </div>

                        <div class="signUpTabContent">

                            <div class="tab-content" id="nav-tabContent"> 
                                <div class="tab-pane fade show active" id="Freelancer" role="tabpanel"
                                     aria-labelledby="Freelancer-tab">

                                    <form class="form-horizontal signUpForm" role="form" method="POST"
                                          action="{{ url('/survey-sign-up/participate/'.base64_encode($mobile)) }}">
                                        <!-- Select Items -->
                                        {{ csrf_field() }}

                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <!-- value="123456" -->
                                                <div class="inputField">
                                                    <label class="inputTitle">Mobile</label>

                                                    <input name="surveyer_mobile" type="text" placeholder="&#xf3cd;"
                                                           class="form-control border-info placeicon fas"
                                                           value="{{$mobile}}" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Password Input -->
                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <!-- value="123456" -->
                                                <div class="inputField">
                                                    <label class="inputTitle">Name</label>

                                                    <input name="surveyer_name" type="text" placeholder="&#xf2bd;" value="{{old('surveyer_name')}}"
                                                           class="form-control border-info placeicon fas" required  autocomplete="off">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <div class="inputField">
                                                    <label class="inputTitle">Email</label>

                                                    <input value="{{old('surveyer_email')}}" name="surveyer_email" type="text" placeholder="&#xf674;"
                                                           class="form-control border-info fas"  autocomplete="off">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Password Input -->
                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <!-- value="123456" -->
                                                <div class="inputField mb-0">
                                                    <label class="inputTitle">Password</label>
                                                    <!-- <input name="password" type="password" placeholder="Password&nbsp;&#xf06e;" class="form-control border-info fas" > -->

                                                    <input required id="myInput" type="password" class="form-control" name="password" autocomplete="off" value="{{old('password')}}">
                                                    <span style="color: #ffffff;margin-right: 15px;" type="checkbox"
                                                          onclick="myFunction()"
                                                          class="fa fa-fw fa-eye  field-icon toggle-password"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <!-- value="123456" -->
                                                <div class="inputField mb-0">
                                                    <label class="inputTitle">Confirm Password</label>
                                                    <!-- <input name="password" type="password" placeholder="Password&nbsp;&#xf06e;" class="form-control border-info fas" > -->

                                                    <input required id="myInputConfirm" type="password" class="form-control" name="confirm_password" autocomplete="off" value="{{old('confirm_password')}}">
                                                    <span style="color: #ffffff;margin-right: 15px;" type="checkbox"
                                                          onclick="myFunctionConfirm()"
                                                          class="fa fa-fw fa-eye  field-icon toggle-password"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <div class="inputField">
                                                    <label class="inputTitle">District</label>

                                                    <select name="participate_district" id="district"
                                                            onchange="getSubDistrictPostCode(this.value)"
                                                            class="form-control border-info fas" required>
                                                        <option value="">Select District</option>

                                                        @if(!empty($all_district))
                                                            @foreach($all_district as $key =>$list)
                                                                <option value="{{$list->district_name}}">{{$list->district_name}}</option>
                                                            @endforeach
                                                        @endif

                                                    </select>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row justify-content-center px-3 loginForm" style="display: none" id="postalCode">

                                        </div>
                                        <div class="form-group row justify-content-center px-3 loginForm" style="display: none" id="zipcode">
                                        </div>

                                        <!-- Log in Button -->
                                        <br>
                                        <div class="form-group row justify-content-center px-3">
                                            <div class="col-11 px-0">
                                                <button type="submit" name="" class="btn  form-control loginBtn">Sign Up</button>
                                            </div>
                                        </div>

                                        <div class="form-group row justify-content-center px-3">
                                            <div class="col-11">
                                                <div class="row">
                                                    <div class="col-12 px-0 text-center"><span class="donThave">Already have an account?&nbsp;&nbsp;<a
                                                                href="{{route('survey-login')}}"><b>Sign In</b></a></span>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row justify-content-center px-3">
                                            <div class="col-12 px-0 text-center"><span class="donThave"><a
                                                        href="/"><b><i class="flaticon-back"></i> Go Back</b></a></span>
                                            </div>
                                        </div>
                                    </form>

                                </div>


                                <div class="tab-pane fade" id="Surveyer" role="tabpanel" aria-labelledby="Surveyer-tab">
                                    <form class="form-horizontal signUpForm" role="form" method="POST"
                                          action="{{ url('/survey-sign-up/surveyer/'.base64_encode($mobile)) }}" autocomplete="off">
                                        <!-- Select Items -->
                                        {{ csrf_field() }}

                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <!-- value="123456" -->
                                                <div class="inputField">
                                                    <label class="inputTitle">Mobile</label>

                                                    <input name="surveyer_mobile" type="text" placeholder="&#xf3cd;"
                                                           class="form-control border-info placeicon fas"
                                                           value="{{$mobile}}" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Password Input -->
                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <!-- value="123456" -->
                                                <div class="inputField">
                                                    <label class="inputTitle">Name</label>

                                                    <input value="{{old('surveyer_name')}}" name="surveyer_name" type="text" placeholder="&#xf2bd;"
                                                           class="form-control border-info placeicon fas" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <!-- value="123456" -->
                                                <div class="inputField">
                                                    <label class="inputTitle">Email</label>

                                                    <input name="surveyer_email" type="text" placeholder="&#xf674;"
                                                           class="form-control border-info fas" required autocomplete="off" value="{{old('surveyer_email')}}">
                                                </div>
                                            </div>
                                        </div>


                                        <!-- Select Items -->
                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <div class="inputField">
                                                    <label class="inputTitle">Age</label>

                                                    <select name="surveyer_age" id="cars"
                                                            class="form-control border-info fas" required>
                                                        <option value="">&nbsp;Select Age</option>
                                                        <option value="0-18">0-18</option>
                                                        <option value="19-25">19-25</option>
                                                        <option value="26-35">26-35</option>
                                                        <option value="36-50">36-50</option>
                                                        <option value="50-100">50-100</option>
                                                    </select>

                                                </div>
                                            </div>
                                        </div>


                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <div class="inputField">
                                                    <label class="inputTitle">District</label>

                                                    <select name="surveyer_district" id="district"
                                                            onchange="getSubDistrictPostalCodeSurvy(this.value)"
                                                            class="form-control border-info fas" required>
                                                        <option value="">Select District</option>

                                                        @if(!empty($all_district))
                                                        @foreach($all_district as $key =>$list)
                                                        <option value="{{$list->district_name}}">{{$list->district_name}}</option>
                                                        @endforeach
                                                        @endif

                                                    </select>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row justify-content-center px-3 loginForm" style="display: none" id="postalCodeSur">

                                        </div>
                                        <div class="form-group row justify-content-center px-3 loginForm" style="display: none" id="zipcode">
                                        </div>



                                        <!-- <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <div class="inputField">
                                                    <label class="inputTitle">Postal Code</label>

                                                    <input name="surveyer_post_code" type="text"
                                                           class="form-control border-info fas" required>
                                                </div>
                                            </div>
                                        </div> -->

                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <!-- value="123456" -->
                                                <div class="inputField">
                                                    <label class="inputTitle">Address</label>

                                                    <input name="surveyer_address" type="text"
                                                           class="form-control border-info placeicon fas" value="{{old('surveyer_address')}}" required>
                                                    <!-- <textarea class="userInput" name="surveyer_address" class="form-control border-info placeicon fas" rows="3"></textarea> -->
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <!-- value="123456" -->
                                                <div class="inputField">
                                                    <label class="inputTitle">NID</label>

                                                    <input name="surveyer_nid" type="number"
                                                           class="form-control border-info fas" value="{{old('surveyer_nid')}}" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <!-- value="123456" -->
                                                <div class="inputField">
                                                    <label class="inputTitle">Gender</label>

                                                    <select name="surveyer_gender" id="cars"
                                                            class="form-control border-info fas" required>
                                                        <option value="">Select Gender</option>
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

                                                    <select name="surveyer_religion" id="cars"
                                                            class="form-control border-info fas" required>
                                                        <option value="">&nbsp;Select Religion</option>
                                                        <option
                                                            {{(old('participate_religion')== "islam") ? "selected" :''}} value="islam">
                                                            Islam
                                                        </option>
                                                        <option
                                                            {{(old('participate_religion')== "christianity") ? "selected" :''}} value="christianity">
                                                            Christianity
                                                        </option>
                                                        <option
                                                            {{(old('participate_religion')== "hinduism") ? "selected" :''}} value="hinduism">
                                                            Hinduism
                                                        </option>
                                                        <option
                                                            {{(old('participate_religion')== "buddhism") ? "selected" :''}} value="buddhism">
                                                            Buddhism
                                                        </option>

                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <!-- value="123456" -->
                                                <div class="inputField">
                                                    <label class="inputTitle">Occupation</label>

                                                    <select name="surveyer_occupation" id="cars"
                                                            class="form-control border-info fas" required>
                                                        <option value="">&nbsp;Select Occupation</option>
                                                        <option value="Accountant">Accountant</option>
                                                        <option value="Actor">Actor</option>
                                                        <option value="Architect">Architect</option>
                                                        <option value="Artist">Artist</option>
                                                        <option value="Banker">Banker</option>
                                                        <option value="Beautician">Beautician</option>
                                                        <option value="Broker">Broker</option>
                                                        <option value="Business">Business</option>
                                                        <option value="Chef">Chef</option>
                                                        <option value="Copywriter">Copywriter</option>
                                                        <option value="Customer_Care_Officer">Customer Care Officer
                                                        </option>
                                                        <option value="Dancer">Dancer</option>
                                                        <option value="Dentist">Dentist</option>
                                                        <option value="Designer">Designer</option>
                                                        <option value="Director">Director</option>
                                                        <option value="Doctor">Doctor</option>
                                                        <option value="Engineer">Engineer</option>
                                                        <option value="Event_Manager">Event Manager</option>
                                                        <option value="Fashion_Designer">Fashion Designer</option>
                                                        <option value="Freelancer">Freelancer</option>
                                                        <option value="Govt_Service">Govt. Service</option>
                                                        <option value="House_wife">House wife</option>
                                                        <option value="Instructor">Instructor</option>
                                                        <option value="IT_Specialist">IT Specialist</option>
                                                        <option value="Journalist">Journalist</option>
                                                        <option value="Lawyer">Lawyer</option>
                                                        <option value="Librarian">Librarian</option>
                                                        <option value="Mechanic">Mechanic</option>
                                                        <option value="Merchandiser">Merchandiser</option>
                                                        <option value="Musician">Musician</option>
                                                        <option value="News_Presenter">News Presenter</option>
                                                        <option value="NGO">NGO</option>
                                                        <option value="Nurse">Nurse</option>
                                                        <option value="Pharmacist">Pharmacist</option>
                                                        <option value="Photographer">Photographer</option>
                                                        <option value="Plumber">Plumber</option>
                                                        <option value="Radio_Jockey">Radio Jockey</option>
                                                        <option value="Researcher">Researcher</option>
                                                        <option value="Sailor">Sailor</option>
                                                        <option value="Salesman">Salesman</option>
                                                        <option value="Scientist">Scientist</option>
                                                        <option value="Shopkeeper">Shopkeeper</option>
                                                        <option value="Sports_Person">Sports Person</option>
                                                        <option value="student">Student</option>
                                                        <option value="Teacher">Teacher</option>
                                                        <option value="Video_Jockey">Video Jockey</option>
                                                        <option value="Writer">Writer</option>
                                                        <option value="student">Student</option>
                                                        <option value="teacher">Teacher</option>
                                                        <option value="business">Business</option>
                                                        <option value="govt-service">Govt. Service</option>
                                                        <option value="private-service">Private Service</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Password Input -->

                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <!-- value="123456" -->
                                                <div class="inputField mb-0">
                                                    <label class="inputTitle">Password</label>
                                                    <!-- <input name="password" type="password" placeholder="Password&nbsp;&#xf06e;" class="form-control border-info fas" > -->

                                                    <input required id="myInputSurveyer" type="password"
                                                           class="form-control" name="password" autocomplete="off" value="{{old('password')}}">
                                                    <span style="color: #ffffff;margin-right: 15px;" type="checkbox"
                                                          onclick="myFunctionSurveyer()"
                                                          class="fa fa-fw fa-eye  field-icon toggle-password"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row justify-content-center px-3 loginForm">
                                            <div class="col-11 px-0">
                                                <!-- value="123456" -->
                                                <div class="inputField mb-0">
                                                    <label class="inputTitle">Confirm Password</label>
                                                    <!-- <input name="password" type="password" placeholder="Password&nbsp;&#xf06e;" class="form-control border-info fas" > -->

                                                    <input required id="myInputSurveyerConfirm" type="password"
                                                           class="form-control" name="confirm_password" autocomplete="off" value="{{old('confirm_password')}}">
                                                    <span style="color: #ffffff;margin-right: 15px;" type="checkbox"
                                                          onclick="myFunctionSurveyerConfirm()"
                                                          class="fa fa-fw fa-eye  field-icon toggle-password"></span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Log in Button -->
                                        <br>
                                        <div class="form-group row justify-content-center px-3">
                                            <div class="col-11 px-0">
                                                <button type="submit" name="" class="btn  form-control loginBtn">Sign
                                                    Up
                                                </button>
                                            </div>
                                        </div>

                                        <div class="form-group row justify-content-center px-3">
                                            <div class="col-11">
                                                <div class="row">
                                                    <div class="col-12 px-0 text-center"><span class="donThave">Already have an account?&nbsp;&nbsp;<a
                                                                href="{{route('survey-login')}}"><b>Sign In</b></a></span>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row justify-content-center px-3">
                                            <div class="col-12 px-0 text-center"><span class="donThave"><a
                                                        href="/"><b><i class="flaticon-back"></i> Go Back</b></a></span>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>


            </div>
        </div>
    </div>

<script>
    var srv_data = '<?php echo $data_type; ?>';
    if(srv_data=='surveyer'){
        var element = document.getElementById("Freelancer-tab");
        var element2 = document.getElementById("Surveyer-tab");
        var element3 = document.getElementById("Freelancer");
        var element4 = document.getElementById("Surveyer");
        element.classList.remove("active");
        element3.classList.remove("active");
        element2.classList.add("active");
        element2.classList.add("show");
        element4.classList.add("active");
        element4.classList.add("show");
        // $('#nav-tab a[href="#Surveyer"]').tab('show');
        document.querySelector('[href="#Surveyer"]').click();

    }
    /*else{
        var element = document.getElementById("Freelancer-tab");
        var element2 = document.getElementById("Surveyer-tab");
        element2.classList.remove("actove");
        element.classList.add("actove");
    }
    var element = document.getElementById("Freelancer-tab");
    element.classList.remove("myClass");
    alert(Freelancer-tab);*/
</script>

@endsection

@section("js")

    <script src="{{asset('/frontend/js/axios.min.js')}}"></script>

    <script>

        function getZipCode(value) {

            console.log(value);

            var site_url = '{{url('/')}}';

            var district = document.getElementById('district').value;


            axios.get(site_url+'/get-zip-code/'+value+'/'+district)
                .then(function (response) {
                    // handle success
                    if(response){

                        document.getElementById('zipcode').style.display = 'flex';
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


        function getSubDistrictCode(value) {

            console.log(value);
            document.getElementById('district');
            var site_url = '{{url('/')}}';
            axios.get(site_url+'/get-upozila/'+value)
                .then(function (response) {
                    // handle success
                    if(response){

                        document.getElementById('postalCode').style.display = 'flex';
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

        function getSubDistrictPostalCodeSurvy(value) {

            console.log(value);
            document.getElementById('district');
            var site_url = '{{url('/')}}';
            axios.get(site_url+'/get-postcode/'+value)
                .then(function (response) {
                    // handle success
                    if(response){

                        document.getElementById('postalCodeSur').style.display = 'flex';
                        document.getElementById('postalCodeSur').innerHTML = response.data;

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


    function getSubDistrictPostCode(value) {

                console.log(value);
                document.getElementById('district');
                var site_url = '{{url('/')}}';
                axios.get(site_url+'/get-postcode/'+value)
                    .then(function (response) {
                        // handle success
                        if(response){

                            document.getElementById('postalCode').style.display = 'flex';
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

        function myFunction() {
            var x = document.getElementById("myInput");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
        
        function myFunctionConfirm() {
            var x = document.getElementById("myInputConfirm");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }

        function myFunctionSurveyer() {
            var x = document.getElementById("myInputSurveyer");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }

        function myFunctionSurveyerConfirm() {
            var x = document.getElementById("myInputSurveyerConfirm");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>



    <script src="{{asset('/frontend/js/jquery-3.2.1.slim.min.js')}}"></script>
    <script src="{{asset('/frontend/js/bootstrap-4.5.2.min.js')}}"></script>

    <!-- <script src="hide-show-fields-form.js"></script> -->
    <script type="text/javascript">
        $("#seeAnotherFieldGroup").change(function () {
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
        $(document).ready(function () {
            $('.mobile_verify').on('click', function () {
                window.location.href = '<?php echo e(url("/otp/verification")); ?>'; //  j route e pathaba
            });
    </script>

@endsection

@extends('frontend.layouts.CommonApp')
@section('title', 'Apply')
@section('content')
    <!-- Page Content -->

    <div class="chooseFormWrap secPad bgW">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 col-sm-6 col-12">
                    <div class="audienceLeftImg">
                        <img src="{{asset('frontend/image/ap1.png')}}" alt="img" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-6 col-sm-6 col-12">
                    <div class="audienceContent">
                        <div class="audienceContentInner pl-3  ">
                            <h4>Seamlessly collect and review applications</h4>
                            <p>Use branded, online portals to easily collect applications, coordinate reviews, and
                                capture the feedback you need to make decisions and drive your mission forward. Create a
                                process that's polished and painless.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="chooseFormWrap secPad bgW">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 col-sm-6 col-12">
                    <div class="audienceContent">
                        <div class="audienceContentInner pl-3">
                            <h4>Spend your time focusing on what matters most</h4>
                            <p>Integrate SurveyMonkey Apply into the way you work, automate the repetitive,
                                time-consuming tasks in your application and review process, and free up your time for
                                the things that matter most.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-sm-6 col-12">
                    <div class="audienceLeftImg">
                        <img src="{{asset('frontend/image/ap2.png')}}" alt="img" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="chooseFormWrap secPad bgW">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 col-sm-6 col-12">
                    <div class="audienceLeftImg">
                        <img src="{{asset('frontend/image/ap3.png')}}" alt="img" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-6 col-sm-6 col-12">
                    <div class="audienceContent">
                        <div class="audienceContentInner">
                            <h4>Work with a true partner</h4>
                            <p>You’re passionate about your mission - the people you work with should be too. Our entire
                                team, from engineering to support, is dedicated to your success. Take advantage of free
                                onboarding, unlimited support, and helpful training resources.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection

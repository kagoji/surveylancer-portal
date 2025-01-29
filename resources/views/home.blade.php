@extends('frontend.layouts.app')
@section('title', 'Home')
@section('content')
    <!-- Page Content -->

    @php

        $mobile=Session::get('user_mobile');
        $user_role=Session::get('user_role');


        $now=date('Y-m-d H:i:s');
        if(isset($_REQUEST['publisher_id'])){

            $publisher_id=$_REQUEST['publisher_id'];



            $_SESSION['publisher_id']=$publisher_id;

            $click_id=$publisher_id."_".click_id(10);
            $campaign_id=1;
            $publisher_msisdn=55;
            $click_status=0;


            $trafic_data['publisher_id']=$publisher_id;
            $trafic_data['click_id']=$click_id;
            $trafic_data['publisher_campaign_id'] = $campaign_id;
            $trafic_data['click_date']=$now;
            $trafic_data['click_status']=$click_status;
            $trafic_data['publisher_msisdn']=$publisher_msisdn;
            $trafic_data['created_at']=$now;
            $trafic_data['updated_at']=$now;

            //$trafic_data_insert = \DB::table('trafic_tbl')->insert($trafic_data);



            function click_id($length) {
              $key = '';
              $keys = array_merge(range(0, 9),range('a', 'z'),range(0, 9),range('A','Z'));

              for ($i = 0; $i < $length; $i++) {
                  $key .= $keys[array_rand($keys)];
              }
                return $key;
            }
        }
    @endphp

    <header>
        <style>
            .carousel-cap .h1,
            .carousel-cap h1 {
                margin-bottom: 20px;
            }
            @media(max-width:767px){
                .carousel-item .carousel-cap .btn {
                    width: 120px;
                    padding: 10px 15px;
                    font-size: 15px;
                }
            }
        </style>
        <div id="indicators" class="carousel slide" data-ride="carousel">

            <div class="carousel-inner" role="listbox">
                <!-- Slide One - Set the background image for this slide in the line below -->
                <?php
                foreach ($all_sliders as $all_slider){
                ?>

                <div class="carousel-item" style="background-image: url(<?= $all_slider->slider_web_image?>);">
                    <div class="carousel-cap">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <small style="color: #FFB925;font-size: 20px;" class="display-6"> <?= $all_slider->category_name?> </small>
                                    <h1 class="bannerTitle"><?= $all_slider->slider_title?></h1>
                                    <br>

                                    <a href='{{url( $all_slider->slider_url)}}' type="button" class="btn">Survey</a>


                                    @if(!\Auth::check())

                                        &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('survey-login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php } ?>

                {{--<div class="carousel-item active" style="background-image: url('https://surveylancer.com/frontend/image/hand_sanitizer.jpg')">
                    <div class="carousel-cap">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <small style="color: #FFB925;font-size: 20px;" class="display-6">HEALTH CARE</small>
                                    <h1 class="bannerTitle">আপনার পছন্দের স্যানিটাইজার</h1>
                                    <br>

                                    <a href='{{url("question/bWF6XzMx")}}' type="button" class="btn">Survey</a>


                                    @if(!\Auth::check())

                                        &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('survey-login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="carousel-item" style="background-image: url('https://surveylancer.com/frontend/image/tiktok_1.jpg');">
                    <div class="carousel-cap">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <small style="color: #FFB925;font-size: 20px;" class="display-6"> SOCIAL </small>
                                    <h1 class="bannerTitle">টিকটক নিয়ে আপনার মতামত</h1>
                                    <br>

                                    <a href='{{url("question/bWF6XzIy")}}' type="button" class="btn">Survey</a>


                                    @if(!\Auth::check())

                                        &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('survey-login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="carousel-item" style="background-image: url('https://surveylancer.com/frontend/image/home_vs_office.png');">
                    <div class="carousel-cap">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <small style="color: #FFB925;font-size: 20px;" class="display-6"> FUN </small>
                                    <h1 class="bannerTitle">হোম অফিস? নাকি অফিস?</h1>
                                    <br>

                                    <a href='{{url("question/bWF6XzI0")}}' type="button" class="btn">Survey</a>


                                    @if(!\Auth::check())

                                        &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('survey-login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>--}}

                <div class="carousel-item active" style="background-image: url('https://surveylancer.com/frontend/image/t20.jpg');">
                    <div class="carousel-cap">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <small style="color: #FFB925;font-size: 20px;" class="display-6"> SPORTS </small>
                                    <h1 class="bannerTitle">টি টুয়েন্টি? নাকি ওয়ানডে?</h1>
                                    <br>

                                    {{-- <a href='{{url("question/bWF6XzI3")}}' type="button" class="btn">Survey</a> --}}
                                    <a href='{{url("survey")}}' type="button" class="btn">Survey</a>


                                    @if(!\Auth::check())

                                        &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('survey-login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
            <div class="container controlarPoint">
                <div class="row">
                    <div class="col-12">
                        <a class="carousel-control-prev" href="#indicators" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#indicators" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>




    <div id="mydivs">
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
        </div>
    </div>

    <div class="call2ActionWrap">

        <div class="bgW">
            <div class="container">
                <div class="row align-items-center">

                    <div class="col-sm-6 col-12">
                        <div class="">
                            <img class="img-fluid" src="{{asset('frontend/image/freelancer_illustration.png')}}">
                        </div>
                    </div>

                    <div class="col-sm-6 col-12">
                        <div>
                            <div class="coll2Action">
                                <h6 class="mstt" style="text-align: left;">OPEN FREELANCER ACCOUNT</h6>
                                <h4 class="mst"><strong>Want to make money&nbsp;<br>while staying at home?</strong></h4>

                                <p class="callPara">You can work from your home or office computer. You can do it in
                                    your
                                    pajamas. You can take your portable computer with you and do it anywhere, at home,
                                    at a
                                    restaurant, anywhere. Anyone can earn Talk Time, Data Pack etc and it’s fun!
                                </p>

                                @if(!\Auth::check())
                                    <p class="callPara">
                                        <b>Want to earn today?</b>
                                    </p>
                                    <a href='{{url('/survey-otp')}}'>FREELANCER REGISTER</a>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row align-items-center rorevMb">

                <div class="col-sm-6">

                    <div class="coll2Action">

                        <h6 class="mstt">OPEN CLIENT ACCOUNT</h6>
                        <h4 class="mst"><strong>Know your customer&nbsp;<br>Boost your business!</strong></h4>

                        <p class="callPara">Grow your business with a Customer Satisfaction Survey. Understand your
                            target market with a Market Research Survey. With our large number of surveyors you can
                            have actual data of what your customers really want from your product.
                        </p>

                        @if(!\Auth::check())
                            <p class="callPara">
                                <b>Know where to focus!</b>
                            </p>
                            <!-- <a href="https://cms.surveylancer.com/login">CLIENT REGISTER</a> -->
                            <a class="itemInner" data-toggle="collapse" href="#ourVision" role="button"
                               aria-expanded="false" aria-controls="collapseExample">CLIENT REGISTER</a>
                        @endif


                        <div class="collapse" id="ourVision" data-parent=".surveyCatagory">
                            <div class="card card-body">
                                <p>Please contact to <b>+88018-47184424</b>
                                    <br>or email us to <b>info@live-technologies.net</b></p>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-sm-6">
                    <div class="">
                        <img class="img-fluid" src="{{asset('frontend/image/client_illustration.png')}}">
                    </div>
                </div>
            </div>
        </div>
    </div>


    <br>
    <div class="bgW">
        <div class="container ourFeatures_2">
            <h6 class="text-center mstt">OUR TEAM</h6>
            <h4 style="color: #666666;" class="text-center mst"><strong>We have a large number of dedicated members to
                    have
                    your survey done</strong></h4>
            <br> <br>
            <div class="row" style=" text-align: justify;text-justify: inter-word;text-align: center;">
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="ourFeatureItem_2">
                        <div class="icon">
                            <h2><strong style="color: #CE367F;">&nbsp;500<sup
                                            style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span
                                        style="color: #737373;">SURVEY</span></h2>
                        </div>
                        <p>We have conducted more than 500 Surveys so far about various categories of products and
                            services.</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="ourFeatureItem_2">
                        <div class="icon">
                            <h2><strong style="color: #CE367F;">&nbsp;&nbsp;10,000<sup
                                            style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span
                                        style="color: #737373;">USER</span></h2>
                        </div>
                        <p>More than 10,000 active surveyors are participating in various categories of surveys
                            everyday.</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="ourFeatureItem_2">
                        <div class="icon">
                            <h2><strong style="color: #CE367F;">&nbsp;150<sup
                                            style="color: #FFB925;font-size: 35px;">+</sup></strong><br><span
                                        style="color: #737373;">CLIENT</span></h2>
                        </div>
                        <p>We are serving more than 150 valuable clients in receiving their customer feedback, employee
                            satisfaction and customer loyalty.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="ourFeaturesWrap">
        <div class="container ourFeatures">
            <h6 class="text-center mstt">OUR FEATURES</h6>
            <h3 style="color: #CE367F;" class="text-center mst"><strong>Earn Money&nbsp;<br>Boost Your Business</strong>
            </h3>
            <br><br>

            <div class="row" style=" text-align: justify;text-justify: inter-word;">
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="ourFeatureItem">
                        <h5>SIGN UP</h5>
                        <div class="icon">
                            <img src="{{asset('frontend/image/what_is_survey_lancer.png')}}" class="img-responsive"
                                 alt="Image">
                        </div>
                        <p style="color: #555555;">Sign up with your active email/phone number & get latest paid survey
                            updates</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="ourFeatureItem">
                        <h5>TAKE SURVEYS</h5>
                        <div class="icon">
                            <img src="{{asset('frontend/image/how_it_works.png')}}" class="img-responsive" alt="Image">
                        </div>
                        <p style="color: #555555;">Receive survey invitations and participate in open surveys based on
                            your interest.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="ourFeatureItem">
                        <h5>EARN POINTS</h5>
                        <div class="icon">
                            <img src="{{asset('frontend/image/latest_news.png')}}" class="img-responsive" alt="Image">
                        </div>
                        <p style="color: #555555;">Participate and complete your paid surveys and earn your points.</p>
                        <!-- <p>&nbsp;</p><p>&nbsp;</p> -->
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="ourFeatureItem">
                        <h5>GET REWARDS</h5>
                        <div class="icon">
                            <img src="{{asset('frontend/image/use_surveylancer.png')}}" class="img-responsive"
                                 alt="Image">
                        </div>
                        <p style="color: #555555;">Collect rewards with your points. Like: Data Pack upto 8 GB,
                            T-Shirts, Mugs etc.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="surveyCatagory secMarginBottom">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="survayTop text-center">
                        <h6 class="text-center mstt">SURVEY CATEGORIES</h6>
                        <h3 style="color: #CE367F;" class="mst"><strong>ALL CATEGORIES</strong></h3>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">

                @if(isset($datas_getCategoryInfo) && is_object($datas_getCategoryInfo))
                    @if(count($datas_getCategoryInfo)>0)
                        @foreach($datas_getCategoryInfo as $data)
                            <div class="col-md-3 col-sm-6 col-12 surveyCatagoryItem">
                                <a href="survey/{{$data->category_name}}/#SurveyCategoryWrap" class="itemInner">

                                    <div class="surveyCatIcon">
                                        <div class="icon">
                                            <img src="{{$data->category_image}}"
                                                 alt="img" class="img-fluid">
                                        </div>
                                        <h3 class="surveyCatTitle">{{$data->category_name}}</h3>
                                    </div>
                                    <div class="catShapeRb"></div>
                                    <div class="catShapeRt"></div>
                                    <div class="catShapeLt"></div>
                                </a>
                            </div>
                        @endforeach
                    @endif
                @endif

            </div>
        </div>
    </div>

    <!-- <div class="container-fluid text-center surveyCatagory secMarginBottom">
      <button style="background-color: #CE367F;color: #ffffff;margin-top: -120px;" type="button" class="btn">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>More</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</button>
    </div> -->


    <div class="mostTrendingWrap">
        <div class="container-fluid mostTrending">
            <h6 class="text-center mstt">SURVEY LIST</h6>
            <h3 class="text-center mst" style="color: #CE367F;"><strong>Most Trending Survey</strong></h3>
            <br>
            <div class="SurveyResultSliderWrap">
                <div class="SurveyResultSlider row">


                    @if(isset($datas_slider))
                        @if(isset($datas_slider['campaign_info'])? $datas_slider['campaign_info'] : '')
                            <?php //var_dump($datas_slider['campaign_info']);?>
                            @foreach($datas_slider['campaign_info'] as $data)
                                <div class="col-12 mostTrendingSingleItem">

                                    @php

                                        //var_dump($data);
                                        $campaign_id=$data->campaign_id;
                                        $campaign_id=base64_encode('maz_'.$campaign_id);
                                    @endphp

                                    @if(\Auth::check())

                                        @if(\App\Model\System::MultiArraySearchForValue($data->campaign_id, $is_visited))

                                            <a class="surCatSingleItem complete" style="text-decoration: none;"
                                               href="#">
                                        @else
                                            @if(isset($data->is_conditional_question)&& ($data->is_conditional_question==1))
                                                <a class="surCatSingleItem" style="text-decoration: none;"href='{{url("question/constraint/$campaign_id")}}'>
                                            @else
                                                <a class="surCatSingleItem" style="text-decoration: none;"href='{{url("question/$campaign_id")}}'>
                                            @endif

                                        @endif

                                    @else
                                        @if(isset($data->is_conditional_question)&& ($data->is_conditional_question==1))
                                            <a class="mostTrendingSingleItemInner" href='{{url("question/constraint/$campaign_id")}}'>
                                        @else
                                            <a class="mostTrendingSingleItemInner" href='{{url("question/$campaign_id")}}'>
                                        @endif
                                    @endif

                                        <div class="sliderItem">
                                            <div class="surImg">
                                                <img style="border-radius: 10px;"
                                                     src="{{ $data->campaign_image }}"
                                                     class="img-fluid" alt="Image">
                                                <div class="comIcon">
                                                    <div class="comIconInner">
                                                        <i class="fas fa-award"></i>
                                                        <p>Completed</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="sliderText">
                                                <h4>{{$data->campaign_title}} <span
                                                            class="float-right rightText"> {{$data->campaign_target_user}} </span>
                                                </h4>
                                                <p><span
                                                            class="start">Start: {{$data->campaign_start_date}} </span>
                                                    <span
                                                            class="end">End: {{$data->campaign_end_date}}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        @endif
                    @endif


                </div>
            </div>
        </div>
    </div>

    <div class="surveyNwesSliderWrap">
        <div class="container-fluid seeTrending">
            <h6 class="text-center mstt">NEWS</h6>
            <h3 class="text-center mst"><strong>See Trending Survey Result</strong></h3>
            <br>
            <div class="SurveyResultSliderWrap">
                <div class="SurveyResultSlider row">

                    @if(isset($datas_news))
                        @if(isset($datas_news['news_info'])? $datas_news['news_info'] : '')
                            @if(count($datas_news['news_info']) >0)
                                @foreach($datas_news['news_info'] as $data)
                                    <div class="col-12 sliderSingleItem">
                                        <a class="sliderSingleItemInner" href='{{url("/survey-news-details/$data->id")}}'>
                                            <div class="sliderItem">
                                                <div class="sliderImg">
                                                    <img src="{{$data->news_web_image}}"
                                                         class="img-fluid tendingSliderImg" alt="Image">
                                                </div>
                                                <div class="sliderText">
                                                    <h6 class="catName"><span>{{ucfirst($data->news_type)}}</span><span
                                                                class="float-right date">{{$data->news_date}}</span>
                                                    </h6>
                                                    <h4 class="catMainTitle">{{($data->news_title)}}</h4>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            @endif
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>


@endsection

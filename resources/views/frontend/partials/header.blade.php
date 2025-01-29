<style>
    .mmainNavBar .navbar-nav{
        line-height:1px !important;
    }
    @media(max-width:991px){
        .mmainNavBar .navbar-nav .nav-item .nav-lin {
            font-size: 9px;
            line-height:0 !important;
        }
        .mmainNavBar .navbar-nav .loginBtn button {
            width: 70px;
            padding: 3px 10px 7px;
        }
        .mmainNavBar .navbar-nav .loginBtn button span {
            font-size: 9px;
        }
        .mmainNavBar.nav-lin {
            padding: 8px 4px;
        } 
        #navLinks ul.navbar-nav.ml-auto {
            max-height: 60px !important;
            padding-bottom: 0 !important;
        }
        .mmainNavBar .nav-lin {
            padding: 0;
        }
    }
    @media(max-width:767px){
        #navLinks ul.navbar-nav.ml-auto {
            max-height: 230px !important;
            padding-bottom: 30px !important;
        }
        .mmainNavBar .navbar-nav .nav-item .nav-lin {
            font-size: 13px;
            line-height: 28px !important;
        }
        .mmainNavBar .navbar-nav .loginBtn button {
            width: auto;
            padding: 0;
        }
        .mmainNavBar .navbar-nav .loginBtn button span {
            font-size: 13px;
        }
        .ourFeatureItem .icon {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    }
</style>

<header class="mainHeader">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav id="mainNavbar" class="navbar navbar-dark navbar-expand-md">
                    {{-- <a href="{{route('homePage')}}" class="navbar-brand"><img class="nav navbar-nav" src="{{asset('http://103.4.144.195/mazhar/test/img/surveylancerlogo.png')}}"></a> --}}
                    <a href="{{route('homePage')}}" class="navbar-brand"><img class="nav navbar-nav" src="{{asset('frontend/image/SurveyLancerNewLogo1.png')}}"></a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navLinks"
                            aria-controls="navLinks" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="bar"></span>
                        <span class="bar"></span>
                        <span class="bar"></span>
                    </button>
                    <div class="collapse navbar-collapse mmainNavBar navbar-right" id="navLinks">
                        <!-- <ul class="navbar-nav">
                              <li class="nav-item"> <a href="" class="nav-link">HOME</a> </li>
                              <li class="nav-item"> <a href="" class="nav-link">ABOUT</a> </li>
                              <li class="nav-item"> <a href="" class="nav-link">SERVICES</a> </li>
                              <li class="nav-item"> <a href="" class="nav-link">CONTACTS</a> </li>
                          </ul> -->


                        <ul class="navbar-nav ml-auto menus_itm">

                            <li class="nav-item"><a href="{{url('/')}}" class="nav-lin"><span
                                        class="{{ isset($page_title) && $page_title =='homePage' ? 'menus_itm_highlight' : '' }}"> <i
                                            class="flaticon-home"></i> HOME &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                            </li>


                            <!-- Survey Page Start -->

                            <li class="nav-item"><a href="{{route('surveyListPage')}}" class="nav-lin"><span
                                        class="{{ isset($page_title) && (($page_title=='surveyListPage' || \Request::route()->getName()=='surveyQuestionPage') || (strpos($page_title,'surveyListCatPage')!== false ) )? 'menus_itm_highlight' : '' }}"> <i
                                            class="flaticon-question"></i> SURVEY &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                            </li>

                            <!-- Survey Page End -->


                            <li class="nav-item"><a href="{{route('news')}}" class="nav-lin"><span
                                        class="{{ isset($page_title) && $page_title=='news' || \Request::route()->getName()=='NewsDetails' ? 'menus_itm_highlight' : ''  }}"> <i
                                            class="flaticon-newspaper"></i> NEWS &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                            </li>

                            <li class="nav-item"><a href="{{route('how_to_learn')}}" class="nav-lin"><span
                                        class="{{ isset($page_title) && $page_title=='how_to_learn' ? 'menus_itm_highlight' : ''  }}"> <i
                                            class="flaticon-money"></i> HOW TO EARN &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                            </li>

                            <li class="nav-item"><a href="{{route('about_us')}}" class="nav-lin"><span
                                        class="{{ isset($page_title) && $page_title=='about_us' ? 'menus_itm_highlight' : '' }}"> <i
                                            class="flaticon-information-button"></i> ABOUT US &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                            </li>


                            @if(\Auth::check())

                                <li class="nav-item"><a href="{{route('profile')}}" class="nav-lin"><span
                                            class="{{ isset($page_title) && $page_title=='profile' ? 'menus_itm_highlight' : '' }}"> <i
                                                class="flaticon-user"></i> PROFILE &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                                </li>
                             @endif




                                <li class="nav-item"><a href="{{route('reward')}}" class="nav-lin"><span
                                            class="{{ isset($page_title) && $page_title=='reward' ? 'menus_itm_highlight' : '' }}"> <i
                                                class="flaticon-ribbon"></i> REWARD &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                                </li>
                                <li class="nav-item"> <a href="{{route('cv-management')}}" class="nav-lin"><span class=""> <i class="flaticon-ribbon"></i> CV-BULDER &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a></li>

                            @if(\Auth::check())
                                @php
                                    \Session::put('pre_login_url_after_auth',\Request::fullUrl());
                                @endphp
                                <li class="nav-item"><a href="{{route('survey_logout')}}" class="loginBtn nav-lin">
                                        <button type="button" class="btn btn-warning"><span
                                                class="menus_itm_highlight"> <i
                                                    class="flaticon-logout"></i> LOG OUT</span></button>
                                    </a>
                                </li>
                            @else
                                @php
                                    \Session::put('pre_login_url_before_auth',\Request::fullUrl());
                                @endphp
                                <li class="nav-item"><a href="{{route('survey-login')}}" class="loginBtn nav-lin">
                                        <button type="button" class="btn btn-warning">
                                            <span style="font-size: 12px;"
                                                  class="menus_itm_highlight"> <i
                                                        class="flaticon-enter"></i> LOG IN</span></button>
                                    </a>
                                </li>
                            @endif

                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</header>



<div class="gotop">
    <a href="#home">↑</a>
</div>



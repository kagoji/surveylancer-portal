<header class="mainHeader">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav id="mainNavbar" class="navbar navbar-dark navbar-expand-md">
                    <a href="{{route('home')}}" class="navbar-brand"><img class="nav navbar-nav"
                                                                          src="{{asset('frontend/image/surveylancerlogo.png')}}"></a>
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

                    <!-- {{$mbl=Session::get('user_mobile')}} -->
                    <!-- {{$typ=$user_role=Session::get('user_role')}} -->

                        <ul class="navbar-nav ml-auto menus_itm">

                            <li class="nav-item"><a href="/" class="nav-lin"><span
                                        class="{{ $headerActive=='homeActive' ? 'menus_itm_highlight' : '' }}"> <i
                                            class="flaticon-home"></i> HOME &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-lin dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span> <i
                                            class="flaticon-user"></i> products</span>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <div class="menuItemInner">
                                        <div class="megaMenuItem">
                                            <p class="mTitle"><small>Surveys</small></p>
                                            <ul>
                                                <li>
                                                    <a href="{{route('products-tour')}}">
                                                        <h5>SurveyLancer</h5>
                                                        <p>Create & send surveys with the world’s leading online survey
                                                            software</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{route('enterprise')}}">
                                                        <h5>Enterprise</h5>
                                                        <p>Empower your organization with our secure survey platform</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{route('integrations')}}">
                                                        <h5>Integrations & Plug-ins</h5>
                                                        <p>Bring survey insights into your business apps</p>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="megaMenuItem">
                                            <p class="mTitle"><small>Surveys</small></p>
                                            <ul>
                                                <li>
                                                    <a href="{{route('audience')}}">
                                                        <h5>Audience</h5>
                                                        <p>Collect survey responses from our global consumer panel</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{route('cx')}}">
                                                        <h5>CX</h5>
                                                        <p>Understand & improve customer experience (NPS®)</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{route('engage')}}">
                                                        <h5>Engage</h5>
                                                        <p>Understand & increase employee engagement</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{route('usabilla')}}">
                                                        <h5>Usabilla</h5>
                                                        <p>Get in-the-moment feedback across all digital channels</p>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="megaMenuItem">
                                            <p class="mTitle"><small>Surveys</small></p>
                                            <ul>
                                                <li>
                                                    <a href="{{route('techValidate')}}">
                                                        <h5>TechValidate</h5>
                                                        <p>Create marketing content from customer feedback</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{route('sub-menu-apply')}}">
                                                        <h5>Apply</h5>
                                                        <p>Collect, review & manage applications online</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{route('wufoo')}}">
                                                        <h5>Wufoo</h5>
                                                        <p>Gather data & payments with online forms</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{route('getfeedback')}}">
                                                        <h5>GetFeedback</h5>
                                                        <p>Customer feedback for Salesforce</p>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-lin dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span> <i
                                            class="flaticon-user"></i> Solutions</span>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <div class="menuItemInner">
                                        <div class="megaMenuItem">
                                            <p class="mTitle"><small>Surveys</small></p>
                                            <ul>
                                                <li>
                                                    <a href="#">
                                                        <h5>SurveyLancer</h5>
                                                        <p>Create & send surveys with the world’s leading online survey
                                                            software</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <h5>Enterprise</h5>
                                                        <p>Empower your organization with our secure survey platform</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <h5>Integrations & Plug-ins</h5>
                                                        <p>Bring survey insights into your business apps</p>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="megaMenuItem">
                                            <p class="mTitle"><small>Surveys</small></p>
                                            <ul>
                                                <li>
                                                    <a href="#">
                                                        <h5>Audience</h5>
                                                        <p>Collect survey responses from our global consumer panel</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <h5>CX</h5>
                                                        <p>Understand & improve customer experience (NPS®)</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <h5>Engage</h5>
                                                        <p>Understand & increase employee engagement</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <h5>Usabilla</h5>
                                                        <p>Get in-the-moment feedback across all digital channels</p>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="megaMenuItem">
                                            <p class="mTitle"><small>Surveys</small></p>
                                            <ul>
                                                <li>
                                                    <a href="#">
                                                        <h5>TechValidate</h5>
                                                        <p>Create marketing content from customer feedback</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <h5>Apply</h5>
                                                        <p>Collect, review & manage applications online</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <h5>Wufoo</h5>
                                                        <p>Gather data & payments with online forms</p>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <h5>GetFeedback</h5>
                                                        <p>Customer feedback for Salesforce</p>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- Survey Page Start -->

                            <li class="nav-item"><a href="/survey/Telecom#SurveyCategoryWrap" class="nav-lin"><span
                                        class="{{ $headerActive=='surveyActive' ? 'menus_itm_highlight' : '' }}"> <i
                                            class="flaticon-question"></i> SURVEY &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                            </li>

                            <!-- Survey Page End -->


                            <li class="nav-item"><a href="{{route('news')}}" class="nav-lin"><span
                                        class="{{ $headerActive=='newsActive' ? 'menus_itm_highlight' : ''  }}"> <i
                                            class="flaticon-newspaper"></i> NEWS &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                            </li>

                            <li class="nav-item"><a href="{{route('todo')}}" class="nav-lin"><span
                                        class="{{ $headerActive=='todoActive' ? 'menus_itm_highlight' : ''  }}"> <i
                                            class="flaticon-money"></i> HOW TO EARN &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                            </li>

                            <li class="nav-item"><a href="{{route('about_us')}}" class="nav-lin"><span
                                        class="{{ $headerActive=='about_usActive' ? 'menus_itm_highlight' : '' }}"> <i
                                            class="flaticon-information-button"></i> ABOUT US &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                            </li>


                        <!-- {{$mbl=Session::get('user_mobile')}} -->
                        <!-- {{$typ=$user_role=Session::get('user_role')}} -->
                        @if(Session::get('hasLogin')== 'Yes')
                            <!-- {{$mbl=Session::get('user_mobile')}} -->
                            <!-- {{$typ=$user_role=Session::get('user_role')}} -->
                            <!-- {{$campaign_id=1}} -->
                                <li class="nav-item"><a href="{{route('profile')}}" class="nav-lin"><span
                                            class="{{ $headerActive=='profileActive' ? 'menus_itm_highlight' : '' }}"> <i
                                                class="flaticon-user"></i> PROFILE &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                                </li>
                        @endif

                        @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                            <!-- <li class="nav-item"> <a href="{{route('surveyer_login')}}" class="nav-lin">PROFILE</a> </li> -->
                            <!-- <span class="{{ Request::is('surveyer_login') ? 'menus_itm_highlight' : '' }}"></span> -->
                            @endif


                            <li class="nav-item"><a href="{{route('reward')}}" class="nav-lin"><span
                                        class="{{ $headerActive=='rewardActive' ? 'menus_itm_highlight' : '' }}"> <i
                                            class="flaticon-ribbon"></i> REWARD &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></a>
                            </li>


                            @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <li class="nav-item"><a href="{{route('surveyer_login')}}" class="loginBtn nav-lin">
                                        <button type="button" class="btn btn-warning">
                                            <span style="font-size: 12px;"
                                                  class="{{ $headerActive=='loginActive' ? 'menus_itm_highlight' : '' }}"> <i
                                                    class="flaticon-enter"></i> LOG IN</span></button>
                                    </a></li>
                            @endif

                            @if(Session::get('hasLogin')== 'Yes')
                                <li class="nav-item"><a href="{{route('surveyer_logout')}}" class="loginBtn nav-lin">
                                        <button type="button" class="btn btn-warning"><span
                                                class="{{ $headerActive=='logoutActive' ? 'menus_itm_highlight' : '' }}"> <i
                                                    class="flaticon-logout"></i> LOG OUT</span></button>
                                    </a></li>
                        @endif



                        <!-- <li class="nav-item menus_itm"> <a href="" class="nav-lin"><i class="fas fa-search"></i></a> </li>


              <li class="nav-item  menus_itm"> <a href="" class="nav-lin"><i class="fas fa-bars"></i></a> </li> -->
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



<header class="mainHeader">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <nav id="mainNavbar" class="navbar navbar-dark navbar-expand-md">
          <a href="{{route('home')}}" class="navbar-brand"><img class="nav navbar-nav" src="{{asset('frontend/image/SurveyLancerLogo.png')}}"></a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navLinks" aria-controls="navLinks" aria-expanded="false" aria-label="Toggle navigation">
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
              <li class="nav-item"> <a href="/" class="nav-lin"><span class="{{ $headerActive=='homeActive' ? 'menus_itm_highlight' : '' }}">HOME&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a> </li>

              <!-- Survey Page Start -->

              <li class="nav-item"> <a href="/survey/Telecom#SurveyCategoryWrap" class="nav-lin"><span class="{{ $headerActive=='surveyActive' ? 'menus_itm_highlight' : '' }}">SURVEY&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a> </li>

              <!-- Survey Page End -->

              <script>
                $('.menus_itm a[href^="/survey/Telecom#"], .menus_itm a[href^="#"]').on('click', function (event) {
                var target = $(this.getAttribute('href'));
                if (target.length) {
                    event.preventDefault();
                    $('html, body').stop().animate({
                        scrollTop: target.offset().top - 76
                    }, 2000);
                }
            });
              </script>
   

              <li class="nav-item"> <a href="{{route('news')}}" class="nav-lin"><span class="{{ $headerActive=='newsActive' ? 'menus_itm_highlight' : ''  }}">NEWS&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a> </li>

              <li class="nav-item"> <a href="{{route('todo')}}" class="nav-lin"><span class="{{ $headerActive=='todoActive' ? 'menus_itm_highlight' : ''  }}">HOW TO EARN&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a> </li>

              <li class="nav-item"> <a href="{{route('about_us')}}" class="nav-lin"><span class="{{ $headerActive=='about_usActive' ? 'menus_itm_highlight' : '' }}">ABOUT US&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a> </li>



              <!-- {{$mbl=Session::get('user_mobile')}} -->
              <!-- {{$typ=$user_role=Session::get('user_role')}} -->
              @if(Session::get('hasLogin')== 'Yes')
              <!-- {{$mbl=Session::get('user_mobile')}} -->
              <!-- {{$typ=$user_role=Session::get('user_role')}} -->
              <!-- {{$campaign_id=1}} -->
              <li class="nav-item"> <a href="{{route('profile')}}" class="nav-lin"><span class="{{ $headerActive=='profileActive' ? 'menus_itm_highlight' : '' }}">PROFILE&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a> </li>
              @endif

              @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
              <!-- <li class="nav-item"> <a href="{{route('surveyer_login')}}" class="nav-lin">PROFILE&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li> -->
              <!-- <span class="{{ Request::is('surveyer_login') ? 'menus_itm_highlight' : '' }}"></span> -->
              @endif


              <li class="nav-item"> <a href="{{route('reward')}}" class="nav-lin"><span class="{{ $headerActive=='rewardActive' ? 'menus_itm_highlight' : '' }}">REWARD&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a></li>

              <li>&nbsp;</li>

              @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
              <li class="nav-item" > <a href="{{route('surveyer_login')}}" class="loginBtn nav-lin"><button type="button" class="btn btn-warning">
                    <span style="font-size: 12px;" class="{{ $headerActive=='loginActive' ? 'menus_itm_highlight' : '' }}">LOG IN</span></button></a></li>
              @endif

              @if(Session::get('hasLogin')== 'Yes')
              <li class="nav-item" > <a href="{{route('surveyer_logout')}}" class="loginBtn nav-lin"><button type="button" class="btn btn-warning"><span class="{{ $headerActive=='logoutActive' ? 'menus_itm_highlight' : '' }}">LOG OUT</span></button></a></li>
              @endif



              <!-- <li class="nav-item menus_itm"> <a href="" class="nav-lin"><i class="fas fa-search"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>


              <li class="nav-item  menus_itm"> <a href="" class="nav-lin"><i class="fas fa-bars">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</i></a> </li> -->
            </ul>
          </div>
        </nav>
      </div>
    </div>
  </div>
</header>
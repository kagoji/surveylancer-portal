        <nav id="mainNavbar" class="navbar navbar-dark navbar-expand-md py-0 fixed-top">
          <a href="{{route('home')}}" class="navbar-brand"><img class="nav navbar-nav" src="{{asset('frontend/image/7.SurveyLancerLogo.png')}}" style="width:180px;margin-top: 10px;"></a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navLinks" aria-controls="navLinks" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse navbar-right" id="navLinks">
            <!-- <ul class="navbar-nav">
                  <li class="nav-item"> <a href="" class="nav-link">HOME</a> </li>
                  <li class="nav-item"> <a href="" class="nav-link">ABOUT</a> </li>
                  <li class="nav-item"> <a href="" class="nav-link">SERVICES</a> </li>
                  <li class="nav-item"> <a href="" class="nav-link">CONTACTS</a> </li>
              </ul> -->

                  <!-- {{$mbl=Session::get('user_mobile')}} -->
                  <!-- {{$typ=$user_role=Session::get('user_role')}} -->

            <ul style="font-size: 12px;margin-top: 15px;font-family:Arial;" class="navbar-nav ml-auto menus_itm">
              <li class="nav-item"> <a href="{{route('home')}}" class="nav-lin"><span class="{{ Request::is('home') ? 'menus_itm_highlight' : '' }}">HOME&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a> </li>

<!-- Survey Page Start -->
              @if(Session::get('hasLogin')== 'Yes')

              <li class="nav-item"> <a href='{{url("survey/$mbl/$typ")}}' class="nav-lin"><span class="{{ Request::is("survey/$mbl/$typ") ? 'menus_itm_highlight' : '' }}">SURVEY&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a> </li>
              @endif
              @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
              <li class="nav-item"> <a href="{{route('survey')}}" class="nav-lin"><span class="{{ Request::is('survey') ? 'menus_itm_highlight' : '' }} {{ Request::is('surveyquestion') ? 'menus_itm_highlight' : '' }} {{ Request::is('surveyquestion_form/1') ? 'menus_itm_highlight' : '' }} {{ Request::is('surveyquestion_form/2') ? 'menus_itm_highlight' : '' }} {{ Request::is('surveyquestion_form/3') ? 'menus_itm_highlight' : '' }}">SURVEY&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a> </li>
              @endif
<!-- Survey Page End -->


              <li class="nav-item"> <a href="{{route('news')}}" class="nav-lin"><span class="{{ Request::is('news') ? 'menus_itm_highlight' : '' }} {{ Request::is('surveynewsdetails') ? 'menus_itm_highlight' : '' }}">NEWS&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a> </li>

              <li class="nav-item"> <a href="{{route('about_us')}}" class="nav-lin"><span class="{{ Request::is('about_us') ? 'menus_itm_highlight' : '' }}">ABOUT US&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a> </li>



                  <!-- {{$mbl=Session::get('user_mobile')}} -->
                  <!-- {{$typ=$user_role=Session::get('user_role')}} -->
              @if(Session::get('hasLogin')== 'Yes')
                  <!-- {{$mbl=Session::get('user_mobile')}} -->
                  <!-- {{$typ=$user_role=Session::get('user_role')}} -->
                  <!-- {{$campaign_id=1}} -->
              <li class="nav-item"> <a href='{{url("surveyprofile_form/$mbl/$user_role")}}' class="nav-lin"><span class="{{ Request::is("surveyprofile_form/$mbl/$typ") ? 'menus_itm_highlight' : '' }}">PROFILE&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a> </li>
              @endif

              @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
              <li class="nav-item"> <a href="{{route('surveyer_login')}}" class="nav-lin">PROFILE&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>
              <!-- <span class="{{ Request::is('surveyer_login') ? 'menus_itm_highlight' : '' }}"></span> -->
              @endif
              


              @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
              <li class="nav-item"> <a href="{{route('rewardPage')}}" class="nav-lin"><span class="{{ Request::is('rewardPage') ? 'menus_itm_highlight' : '' }}">REWARD&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a></li>
              @endif
              @if(Session::get('hasLogin')== 'Yes')
              <li class="nav-item"> <a href='{{url("reward_page/$mbl/$user_role")}}' class="nav-lin"><span class="{{ Request::is("reward_page/$mbl/$user_role") ? 'menus_itm_highlight' : '' }}">REWARD&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></a></li>
              @endif

              <li>&nbsp;</li>

              @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
              <li class="nav-item" style="margin-top: -7px;"> <a href="{{route('surveyer_login')}}" class="nav-lin"><button type="button" class="btn btn-warning">
                <span style="font-size: 12px;" class="{{ Request::is('surveyer_login') ? 'menus_itm_highlight' : '' }}">LOG IN</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
              @endif

              @if(Session::get('hasLogin')== 'Yes')
              <li class="nav-item" style="margin-top: -7px;"> <a href="{{route('surveyer_logout')}}" class="nav-lin"><button type="button" class="btn btn-warning"><span style="font-size: 12px;" class="{{ Request::is('surveyer_logout') ? 'menus_itm_highlight' : '' }}">LOG OUT</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
              @endif



              <!-- <li class="nav-item menus_itm"> <a href="" class="nav-lin"><i class="fas fa-search"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>


              <li class="nav-item  menus_itm"> <a href="" class="nav-lin"><i class="fas fa-bars">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</i></a> </li> -->
            </ul>
          </div>
        </nav>
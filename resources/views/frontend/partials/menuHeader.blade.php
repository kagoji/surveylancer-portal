        <nav style="background-color: #000" id="mainNavbar" class="navbar navbar-dark navbar-expand-md py-0 fixed-top">
          <a href="{{route('home')}}" class="navbar-brand"><img class="nav navbar-nav" src="{{asset('frontend/image/7.SurveyLancerLogo.png')}}" style="width:180px;margin-top: 15px;"></a>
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

            <ul style="font-size: 18px;margin-top: 15px;" class="navbar-nav ml-auto">
              <li class="nav-item"> <a href="{{route('home')}}" style="color: #CE367F;" class="nav-link">HOME&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>
              <li class="nav-item"> <a href="{{route('survey')}}" style="color: #ffffff;" class="nav-link">SURVEY&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>
              <li class="nav-item"> <a href="{{route('news')}}" style="color: #ffffff;" class="nav-link">NEWS&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>
              <li class="nav-item"> <a href="{{route('about_us')}}" style="color: #ffffff;" class="nav-link">ABOUT US&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>
              <li class="nav-item"> <a href="{{route('profile')}}" style="color: #ffffff;" class="nav-link">PROFILE&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>
              <li class="nav-item"> <a href="{{route('reward')}}" style="color: #ffffff;" class="nav-link">REWARD&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
              <li class="nav-item" style="margin-top: -7px;"> <a href="{{route('surveyer_login')}}" class="nav-link"><button type="button" class="btn btn-warning">LOG IN</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
              <li class="nav-item"> <a href="" style="color: #ffffff;" class="nav-link"><i class="fas fa-search"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>
              <li class="nav-item"> <a href="" style="color: #ffffff;" class="nav-link"><i class="fas fa-bars">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</i></a> </li>
            </ul>
          </div>
        </nav>
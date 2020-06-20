<!doctype html>
<html>

<head>
  <meta charset='utf-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1'>
  <title>HOME&nbsp;|&nbsp;SurveyLancer</title>
  <link href='https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="{{asset('frontend/css/main_css.css')}}">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.2/tiny-slider.css">
  <style>
    .carousel-item {
      height: 90vh;
      min-height: 350px;
      background: no-repeat center center scroll;
      -webkit-background-size: cover;
      -moz-background-size: cover;
      -o-background-size: cover;
      background-size: cover
    }

    #mainNavbar {
      padding-left: 50px;
      padding-top: 20px
    }

    .navbar-dark .navbar-brand {
      font-family: 'Source Serif Pro', serif
    }

    .navbar-nav .nav-link {
      font-family: 'Source Serif Pro', serif
    }

    .display-4 {
      font-family: 'Source Serif Pro', serif
    }

    .lead {
      font-family: 'Source Serif Pro', serif
    }

    .navbar.scrolled {
      background: rgb(34, 31, 31);
      transition: background 500ms
    }

    .font-weight-light {
      font-family: 'Source Serif Pro', serif
    }

    .col-center {
      margin: 0 auto;
      float: none !important;
    }

    /*.carousel {
	margin: 50px auto;
	padding: 0 70px;
}*/
    .carousel .item {
      color: #999;
      font-size: 14px;
      text-align: center;
      overflow: hidden;
      min-height: 290px;
    }

    .carousel .item .img-box {
      width: 135px;
      height: 135px;
      margin: 0 auto;
      padding: 5px;
      border: 1px solid #ddd;
      border-radius: 50%;
    }

    .carousel .img-box img {
      width: 100%;
      height: 100%;
      display: block;
      border-radius: 50%;
    }

    .carousel .testimonial {
      padding: 30px 0 10px;
    }

    .carousel .overview {
      font-style: italic;
    }

    .carousel .overview b {
      text-transform: uppercase;
      color: #7AA641;
    }

    .carousel .carousel-control {
      width: 40px;
      height: 40px;
      margin-top: -20px;
      top: 50%;
      background: none;
    }

    .carousel-control i {
      font-size: 68px;
      line-height: 42px;
      position: absolute;
      display: inline-block;
      color: rgba(0, 0, 0, 0.8);
      text-shadow: 0 3px 3px #e6e6e6, 0 0 0 #000;
    }

    .carousel .carousel-indicators {
      bottom: -40px;
    }

    .carousel-indicators li,
    .carousel-indicators li.active {
      width: 10px;
      height: 10px;
      margin: 1px 3px;
      border-radius: 50%;
    }

    .carousel-indicators li {
      background: #999;
      border-color: transparent;
      box-shadow: inset 0 2px 1px rgba(0, 0, 0, 0.2);
    }

    .carousel-indicators li.active {
      background: #555;
      box-shadow: inset 0 2px 1px rgba(0, 0, 0, 0.2);
    }



    .footer {
      background: #332D5E;
      color: white;
    }

    .links ul {
      list-style-type: none;
    }

    .links li a {
      color: white;
      transition: color .2s;

      &:hover {
        text-decoration: none;
        color: #4180CB;
      }
    }

    .about-company {
      i {
        font-size: 25px;
      }

      a {
        color: white;
        transition: color .2s;

        &:hover {
          color: #4180CB
        }
      }
    }

    .location {
      i {
        font-size: 18px;
      }
    }

    .copyright p {
      border-top: 2px solid #ffffff;
    }



    .carousel-cap {
      position: absolute;
      /*right: 15%;*/
      bottom: 180px;
      left: 15%;
      z-index: 10;
      /*padding-top: 20px;*/
      /*padding-bottom: 20px;*/
      color: #fff;
      /*    text-align: center;
*/
    }


    .borderless td,
    .borderless th {
      border: none;
    }
  </style>

  <script type='text/javascript' src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script>
  <script type='text/javascript' src='https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js'></script>
  <script type='text/javascript'></script>
</head>

<body>
  <nav id="mainNavbar" class="navbar navbar-dark navbar-expand-md py-0 fixed-top">
    <a href="#" class="navbar-brand"><img class="nav navbar-nav" src="{{asset('frontend/image/7.Survey Lancer Logo-01.png')}}" style="width:180px;margin-top: 15px;"></a>

    <div class="collapse navbar-collapse navbar-right" id="navLinks">
      <!-- <ul class="navbar-nav">
	                <li class="nav-item"> <a href="" class="nav-link">HOME</a> </li>
	                <li class="nav-item"> <a href="" class="nav-link">ABOUT</a> </li>
	                <li class="nav-item"> <a href="" class="nav-link">SERVICES</a> </li>
	                <li class="nav-item"> <a href="" class="nav-link">CONTACTS</a> </li>
	            </ul> -->

      <ul style="font-size: 18px;margin-top: 15px;" class="navbar-nav ml-auto">
        <li class="nav-item"> <a href="" style="color: #CE367F;" class="nav-link">HOME&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>
        <li class="nav-item"> <a href="" style="color: #ffffff;" class="nav-link">SURVEY&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>
        <li class="nav-item"> <a href="" style="color: #ffffff;" class="nav-link">NEWS&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>
        <li class="nav-item"> <a href="" style="color: #ffffff;" class="nav-link">ABOUT US&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>
        <li class="nav-item"> <a href="" style="color: #ffffff;" class="nav-link">PROFILE&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>
        <li class="nav-item"> <a href="" style="color: #ffffff;" class="nav-link">REWARD&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
        <li class="nav-item" style="margin-top: -7px;"> <a href="" class="nav-link"><button type="button" class="btn btn-warning">LOG IN</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a></li>
        <li class="nav-item"> <a href="" style="color: #ffffff;" class="nav-link"><i class="fas fa-search"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a> </li>
        <li class="nav-item"> <a href="" style="color: #ffffff;" class="nav-link"><i class="fas fa-bars">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</i></a> </li>
      </ul>
    </div>
  </nav>
  <header>
    <div id="indicators" class="carousel slide" data-ride="carousel">
      <!-- <ol class="carousel-indicators">
		            <li data-target="#indicators" data-slide-to="0" class="active"></li>
		            <li data-target="#indicators" data-slide-to="1"></li>
		            <li data-target="#indicators" data-slide-to="2"></li>
		        </ol> -->

      <div class="carousel-inner" role="listbox">
        <!-- Slide One - Set the background image for this slide in the line below -->
        <div class="carousel-item active" style="background-image: url('{{asset('frontend/image/filipe-de-rodrigues-JHUkH7nZvTQ-unsplash.jpg')}}')">
          <div style="" class="carousel-cap">
            <small style="color: #FFB925;" class="display-6">Food</small>
            <h1 class=""><strong>Which Burger is<br>the best Burger in Dhaka</strong></h1>
            <h6 style="color: #cccccc;" class="">Earn money freely from the best servey site in Bangladesh,<br>just join the survey, answer it and earn money!</h6>
            <br>
            <button type="button" style="background-color: #CE367F;color: #ffffff;" class="btn">Take This Survey</button>
            &nbsp;&nbsp;&nbsp;&nbsp;<button type="button" style="background: none;color: #ffffff;border:1px solid #ffffff;" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</button>
          </div>
        </div> <!-- Slide Two - Set the background image for this slide in the line below -->
        <div class="carousel-item" style="background-image: url('{{asset('frontend/image/filipe-de-rodrigues-JHUkH7nZvTQ-unsplash.jpg')}}')">
          <div style="" class="carousel-cap">
            <small style="color: #FFB925;" class="display-6">Food</small>
            <h1 class=""><strong>Which Burger is<br>the best Burger in Dhaka</strong></h1>
            <h6 style="color: #cccccc;" class="">Earn money freely from the best servey site in Bangladesh,<br>just join the survey, answer it and earn money!</h6>
            <br>
            <button type="button" style="background-color: #CE367F;color: #ffffff;" class="btn">Take This Survey</button>
            &nbsp;&nbsp;&nbsp;&nbsp;<button type="button" style="background: none;color: #ffffff;border:1px solid #ffffff;" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</button>
          </div>
        </div> <!-- Slide Three - Set the background image for this slide in the line below -->
        <div class="carousel-item" style="background-image: url('{{asset('frontend/image/filipe-de-rodrigues-JHUkH7nZvTQ-unsplash.jpg')}}')">
          <div style="" class="carousel-cap">
            <small style="color: #FFB925;" class="display-6">Food</small>
            <h1 class=""><strong>Which Burger is<br>the best Burger in Dhaka</strong></h1>
            <h6 style="color: #cccccc;" class="">Earn money freely from the best servey site in Bangladesh,<br>just join the survey, answer it and earn money!</h6>
            <br>
            <button type="button" style="background-color: #CE367F;color: #ffffff;" class="btn">Take This Survey</button>
            &nbsp;&nbsp;&nbsp;&nbsp;<button type="button" style="background: none;color: #ffffff;border:1px solid #ffffff;" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</button>
          </div>
        </div>
      </div>
      <a class="carousel-control-prev" href="#indicators" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="carousel-control-next" href="#indicators" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
      </a>
    </div>
  </header>
  <!-- Page Content -->

  <div class="container text-center" style="margin-top: -40px;color: #ffffff;">
    <div class="row">

      <div class="col-sm-6" style="background-color: #332D5E;height: 100px;border-top-left-radius: 13px;">
        <br>
        <h3>Register as a Corporate Client<img style="width: 15%;" class="float-right" src="{{asset('frontend/image/Group 900.png')}}"></h3>
      </div>

      <div class="col-sm-6" style="background-color: #CE367F;border-top-right-radius: 13px;">
        <br>
        <h3>Register as a Freelancer<img style="width: 15%;" class="float-right" src="{{asset('frontend/image/Group 900.png')}}"></h3>
      </div>
    </div>
  </div>
  <div class="container shadow p-3 mb-5 bg-white rounded">
    <div class="row">

      <div class="col-sm-6">

        <div style="">
          <br><br><br>

          <p style="text-align: left;color: #FFB925;">WELCOME TO</p>
          <h3 style="color: #CE367F;text-align: left;"><strong>Best Survey<br>Site of Bangladesh</strong></h3>

          <p style="text-align: left;color: #CE367F;">A field of applied statistics of human research surveys, survey methodology studies the sampling of individual units from a population.</p>

          <span>Survey Accuricy</span><span class="float-right">40%</span>
          <div class="progress" style="margin-bottom: 12px;">
            <div class="progress-bar bg-warning" style="width:40%"></div>
          </div>

          <span>Team Work</span><span class="float-right">90%</span>
          <div class="progress" style="margin-bottom: 12px;">
            <div class="progress-bar bg-warning" style="width:90%"></div>
          </div>

          <span>Realistic Data</span><span class="float-right">80%</span>
          <div class="progress">
            <div class="progress-bar bg-warning" style="width:80%"></div>
          </div>

        </div>

      </div>

      <div class="col-sm-6">
        <div class="">
          <img style="float:right;width: 90%;" src="{{asset('frontend/image/Group 877.png')}}">
        </div>
      </div>
    </div>
  </div>


  <br><br>
  <div class="container text-center">
    <h6>OUR FEATURES</h6>
    <h3 style="color: #CE367F;"><strong>Earn Free Money<br>Boost Your Business</strong></h3>
    <br>
    <div class="row">
      <div class="col-sm-3">
        <img src="{{asset('frontend/image/31.png')}}" class="img-responsive" style="width:100%;" alt="Image">
      </div>
      <div class="col-sm-3">
        <img src="{{asset('frontend/image/32-01.png')}}" class="img-responsive" style="width:100%;" alt="Image">
      </div>
      <div class="col-sm-3">
        <img src="{{asset('frontend/image/33-01.png')}}" class="img-responsive" style="width:100%" alt="Image">
      </div>
      <div class="col-sm-3">
        <img src="{{asset('frontend/image/34-01.png')}}" class="img-responsive" style="width:100%" alt="Image">
      </div>
    </div>
  </div>


  <!-- <div class="container">
  <div class="row">
    <div class="col-lg-6 float-left">
      <img class="float-left" src="{{asset('frontend/image/Group 936.png')}}" class="img-responsive" style="" alt="Image">
    </div>
    <div class="col-lg-6 float-right">
      <img src="{{asset('frontend/image/Group 936.png')}}" class="img-responsive" style="" alt="Image">
    </div>
  </div>
</div> -->

  <br><br><br><br><br>
  <div class="container-fluid">
    <div class="row">

      <div class="col-sm-6 float-left" style="">
        <img class="" src="{{asset('frontend/image/Group-936.png')}}" class="img-responsive" style="width: 129%;height: auto;margin-left: -27%;" alt="Image">
      </div>

      <div class="col-sm-6" style="margin-left: -15px;">
        <br>
        <div style="height: 750px;background-color: #332D5E;border-bottom-left-radius: 20px;margin-right: -22px;">

          <table style="height: 450px;" class="table borderless float-right" align="center">
            <tr>
              <td style="text-align: left;color: #ffffff;" colspan="2">
                <br><br>
                <h6>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Our Team</h6>
                <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;We have a large team of dedicated<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;members for done your survey!</h4>
              </td>
            </tr>
            <tr style="height: 2px;">
              <td></td>
            </tr>
            <tr>
              <td style="text-align: center;">
                <h2><strong style="color: #CE367F;">500</strong>+<br><span style="color: #737373;">SURVEY</span></h2>
              </td>
              <td style="border-left: 1px solid #737373; text-align: left;color: #ffffff;">&nbsp;&nbsp;&nbsp;&nbsp;More than 500 surveyes from different<br>&nbsp;&nbsp;&nbsp;&nbsp;categories. You can participate all</td>
            </tr>
            <tr style="height: 2px;">
              <td></td>
            </tr>
            <tr>
              <td style="text-align: center;">
                <h2><strong style="color: #CE367F;">900</strong>+<br><span style="color: #737373;">USER</span></h2>
              </td>
              <td style="border-left: 1px solid #737373; text-align: left;color: #ffffff;">&nbsp;&nbsp;&nbsp;&nbsp;More than 500 surveyes from different<br>&nbsp;&nbsp;&nbsp;&nbsp;categories. You can participate all</td>
            </tr>
            <tr style="height: 2px;">
              <td></td>
            </tr>
            <tr>
              <td style="text-align: center;">
                <h2><strong style="color: #CE367F;">110</strong>+<br><span style="color: #737373;">CLIENT</span></h2>
              </td>
              <td style="border-left: 1px solid #737373; text-align: left;color: #ffffff;">&nbsp;&nbsp;&nbsp;&nbsp;More than 500 surveyes from different<br>&nbsp;&nbsp;&nbsp;&nbsp;categories. You can participate all</td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>



  <div class="surveyCatagoryWrap">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <h6 class="text-center">SURVEY CATEGORIES</h6>
          <h3 class="text-center" style="color: #CE367F;"><strong>ALL CATEGORIES</strong></h3>
        </div>
      </div>
    </div>
  </div>





  <div class="container-fluid text-center">
    <h6>SURVEY CATEGORIES</h6>
    <h3 style="color: #CE367F;"><strong>ALL CATEGORIES</strong></h3>
    <br>
    <div class="row">
      <div class="col-sm-4">
        <img src="{{asset('frontend/image/Group_01.png')}}" class="img-responsive" style="width:100%;" alt="Image">
      </div>
      <div class="col-sm-4">
        <img src="{{asset('frontend/image/Group_937.png')}}" class="img-responsive" style="width:100%;" alt="Image">
      </div>
      <div class="col-sm-4">
        <img src="{{asset('frontend/image/Group_938.png')}}" class="img-responsive" style="width:100%;" alt="Image">
      </div>
      <!-- <div class="col-sm-3"> 
      <img src="{{asset('frontend/image/38.Just fpr fun-01.png')}}" class="img-responsive" style="width:100%" alt="Image">
    </div>  -->
    </div>
    <div class="row">
      <div class="col-sm-4">
        <img src="{{asset('frontend/image/Group_939.png')}}" class="img-responsive" style="width:100%;" alt="Image">
      </div>
      <div class="col-sm-4">
        <img src="{{asset('frontend/image/Group_940.png')}}" class="img-responsive" style="width:100%;" alt="Image">
      </div>
      <div class="col-sm-4">
        <img src="{{asset('frontend/image/Group_941.png')}}" class="img-responsive" style="width:100%" alt="Image">
      </div>
      <!-- <div class="col-sm-3"> 
      <img src="{{asset('frontend/image/42.Gaming-01.png')}}" class="img-responsive" style="width:100%" alt="Image">
    </div>  -->
    </div>
    <button style="background-color: #CE367F;color: #ffffff;" type="button" class="btn">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>More</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</button>
  </div>



  <br><br>
  <div class="container text-center">
    <div class="row">

      <div class="col-sm-6">
        <div class="">
          <img style="float:left;" src="{{asset('frontend/image/8.Freelancer Illustration-01.png')}}">
        </div>
      </div>

      <div class="col-sm-6">
        <div>
          <div style="">
            <br><br><br><br><br><br>
            <p style="text-align: left;">OPEN FREELNCER ACCOUNT</p>
            <h4 style="color: #CE367F;text-align: left;"><strong>Do You Want To Make Free Money<br>Become a Freelancer!</strong></h4>

            <p style="text-align: left;">A field of applied statistics of human research surveys, survey methodology studies the sampling of individual units from a population and associated techniques of survey data collection, such as questionnaire construction and methods for improving the number and accuracy of responses to surveys.</p>
            <h6>&nbsp;</h6>

            <button type="button" class="btn" style="float:left;border:2px solid #CE367F;">FREELANCER REGISTER</button>
          </div>

        </div>
      </div>
    </div>
  </div>

  <br>
  <div class="container text-center">
    <div class="row">

      <div class="col-sm-6">

        <div style="">
          <br><br><br><br><br>

          <p style="text-align: left;">OPEN CLIENT ACCOUNT</p>
          <h4 style="color: #CE367F;text-align: left;"><strong>Are You Want To Boost Your<br>Business By Actual Data!</strong></h4>

          <p style="text-align: left;">A field of applied statistics of human research surveys, survey methodology studies the sampling of individual units from a population and associated techniques of survey data collection, such as questionnaire construction and methods for improving the number and accuracy of responses to surveys.</p>
          <h6>&nbsp;</h6>

          <button type="button" class="btn" style="float:left;border:2px solid #CE367F;">CLIENT REGISTER</button>

        </div>

      </div>

      <div class="col-sm-6">
        <div class="">
          <img style="float:right;" src="{{asset('frontend/image/9.Client Illustration-01.png')}}">
        </div>
      </div>
    </div>
  </div>


  <br><br>
  <div class="container text-center">
    <h6>TESTEMONIALS</h6>
    <h3 style="color: #CE367F;"><strong>What Our's Users Say!</strong></h3>
    <br>
    <div class="row">
      <div class="col-md-8 col-center m-auto">
        <div id="myCarousel" class="carousel slide" data-ride="carousel">
          <!-- Carousel indicators -->
          <!-- <ol class="carousel-indicators">
					<li data-target="#myCarousel" data-slide-to="0" class="active"></li>
					<li data-target="#myCarousel" data-slide-to="1"></li>
					<li data-target="#myCarousel" data-slide-to="2"></li>
				</ol>  -->
          <!-- Wrapper for carousel items -->
          <div class="carousel-inner">
            <div class="item carousel-item active">
              <div class="img-box"><img src="{{asset('frontend/image/me.jpg')}}" alt=""></div>
              <p class="testimonial">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam eu sem tempor, varius quam at, luctus dui. Mauris magna metus, dapibus nec turpis vel, semper malesuada ante. Idac bibendum scelerisque non non purus. Suspendisse varius nibh non aliquet.</p>
              <p class="overview"><span style="color: #CE367F;">Paula Wilson</span><br>Media Analyst</p>
            </div>
            <div class="item carousel-item">
              <div class="img-box"><img src="{{asset('frontend/image/IMG_9679.jpg')}}" alt=""></div>
              <p class="testimonial">Vestibulum quis quam ut magna consequat faucibus. Pellentesque eget nisi a mi suscipit tincidunt. Utmtc tempus dictum risus. Pellentesque viverra sagittis quam at mattis. Suspendisse potenti. Aliquam sit amet gravida nibh, facilisis gravida odio.</p>
              <p class="overview"><span style="color: #CE367F;">Antonio Moreno</span><br>Web Developer</p>
            </div>
            <div class="item carousel-item">
              <div class="img-box"><img src="{{asset('frontend/image/me.jpg')}}" alt=""></div>
              <p class="testimonial">Phasellus vitae suscipit justo. Mauris pharetra feugiat ante id lacinia. Etiam faucibus mauris id tempor egestas. Duis luctus turpis at accumsan tincidunt. Phasellus risus risus, volutpat vel tellus ac, tincidunt fringilla massa. Etiam hendrerit dolor eget rutrum.</p>
              <p class="overview"><span style="color: #CE367F;">Michael Holz</span><br>Seo Analyst</p>
            </div>
          </div>
          <!-- Carousel controls -->
          <a class="carousel-control left carousel-control-prev" href="#myCarousel" data-slide="prev">
            <i class="fa fa-angle-left"></i>
          </a>
          <a class="carousel-control right carousel-control-next" href="#myCarousel" data-slide="next">
            <i class="fa fa-angle-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>


  <div style="margin-top: -170px;" class="container text-center">
    <div class="row">
      <div class="col-sm-3">
        <img src="{{asset('frontend/image/bata.png')}}" class="img-responsive" style="width:100%;" alt="Image">
      </div>
      <div class="col-sm-3">
        <img src="{{asset('frontend/image/brac.png')}}" class="img-responsive" style="width:100%;" alt="Image">
      </div>
      <div class="col-sm-3">
        <img src="{{asset('frontend/image/nescafe.png')}}" class="img-responsive" style="width:100%" alt="Image">
      </div>
      <div class="col-sm-3">
        <img src="{{asset('frontend/image/samsung.png')}}" class="img-responsive" style="width:100%" alt="Image">
      </div>
    </div>
  </div>


  <br><br><br><br>
  <div class="container-fluid">
    <h6 class=" text-center">NEWS</h6>
    <h3 class=" text-center" style="color: #CE367F;"><strong>See Tending Survey Result!</strong></h3>
    <br>
    <div class="row">
      <div class="my-slider">

        <div class="col-sm-3">
          <img src="{{asset('frontend/image/cha.jpg')}}" class="img-responsive" style="width:90%;border-radius: 8px;height: 180px;" alt="Image">
        </div>


        <div class="col-sm-3">
          <img src="{{asset('frontend/image/burger.jpg')}}" class="img-responsive" style="width:90%;border-radius: 8px;height: 180px;" alt="Image">
        </div>


        <div class="col-sm-3">
          <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-responsive" style="width:90%;border-radius: 8px;height: 180px;" alt="Image">
        </div>

        <div class="col-sm-3">
          <img src="{{asset('frontend/image/cha.jpg')}}" class="img-responsive" style="width:90%;border-radius: 8px;height: 180px;" alt="Image">
        </div>


        <div class="col-sm-3">
          <img src="{{asset('frontend/image/burger.jpg')}}" class="img-responsive" style="width:90%;border-radius: 8px;height: 180px;" alt="Image">
        </div>


        <div class="col-sm-3">
          <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-responsive" style="width:90%;border-radius: 8px;height: 180px;" alt="Image">
        </div>

        <div class="col-sm-3">
          <img src="{{asset('frontend/image/cha.jpg')}}" class="img-responsive" style="width:90%;border-radius: 8px;height: 180px;" alt="Image">
        </div>


        <div class="col-sm-3">
          <img src="{{asset('frontend/image/burger.jpg')}}" class="img-responsive" style="width:90%;border-radius: 8px;height: 180px;" alt="Image">
        </div>


        <div class="col-sm-3">
          <img src="{{asset('frontend/image/mesi.jpg')}}" class="img-responsive" style="width:90%;border-radius: 8px;height: 180px;" alt="Image">
        </div>


      </div>
    </div>
  </div>

  <!-- <br><br><br>
<div style="background-color: #f5d6e5;height: 120px;border-radius: 10px;" class="container">
  <div class="row">
    <br>
    <div class="col-sm-1 text-right">
      <br>
      <img src="{{asset('frontend/image/22.Number&Mail-01.png')}}" class="img-responsive" style="width:90%;" alt="Image">
    </div>
    <div class="col-sm-2 text-left">
      <br>8801847 050791<br>contact@surveylancer.com
    </div>
    <div class="col-sm-2 text-right"> 
      <br>
      <img src="{{asset('frontend/image/23.Location-01.png')}}" class="img-responsive" style="width:30%;" alt="Image">
    </div>
    <div class="col-sm-1 text-left">
      <br>Pranthapoth<br>Dhaka-1205
    </div>
    <div class="col-sm-1 text-left">
     &nbsp;
    </div>
    <div class="col-sm-5"> 
      <br>
        <div class="input-group">
            <input style="width: 50px;" type="text" class="form-control" placeholder="Email Address">
            <div class="input-group-append">
                 <button style="background-color: #CE367F;" class="btn" type="submit">SUBSCRIBE NOW</button>  
            </div>
        </div>
    </div>
  </div>
</div> -->


  <br><br><br><br><br>
  <div class="mt-5 pt-5 pb-5 footer">
    <div class="container">
      <div class="row" style="background-color: #f5d6e5;height: 120px;border-radius: 10px;margin-top: -110px;color: #000000;">
        <br>
        <div class="col-sm-1 text-right">
          <br>
          <img src="{{asset('frontend/image/22.Number&Mail-01.png')}}" class="img-responsive" style="width:90%;" alt="Image">
        </div>
        <div class="col-sm-2 text-left">
          <br>8801847 050791<br>contact@surveylancer.com
        </div>
        <div class="col-sm-2 text-right">
          <br>
          <img src="{{asset('frontend/image/23.Location-01.png')}}" class="img-responsive" style="width:30%;" alt="Image">
        </div>
        <div class="col-sm-1 text-left">
          <br>Pranthapoth<br>Dhaka-1205
        </div>
        <div class="col-sm-1 text-left">
          &nbsp;
        </div>
        <div class="col-sm-5">
          <br>
          <div class="input-group">
            <input style="width: 50px;" type="text" class="form-control" placeholder="Email Address">
            <div class="input-group-append">
              <button style="background-color: #CE367F;" class="btn" type="submit">SUBSCRIBE NOW</button>
            </div>
          </div>
        </div>
      </div>

      <br><br><br>
      <div class="row">
        <div class="col-lg-3 col-xs-12 about-company">
          <h2>About</h2>
          <br>
          <p class="pr-5 text-white-50">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam ac ante mollis quam tristique convallis </p>
          <!-- <p><a href="#"><i class="fa fa-facebook-square mr-1"></i></a><a href="#"><i class="fa fa-linkedin-square"></i></a></p> -->
        </div>
        <div class="col-lg-3 col-xs-12 links">
          <h4 class="mt-lg-0 mt-sm-3">Service</h4><br>
          <ul class="m-0 p-0">
            <li> <a href="#">Freelancer</a></li>
            <li> <a href="#">Clients</a></li>
            <li> <a href="#">Employee</a></li>
            <li> <a href="#">Business Boost</a></li>
          </ul>
        </div>
        <div class="col-lg-3 col-xs-12 links">
          <h4 class="mt-lg-0 mt-sm-3">Community</h4><br>
          <ul class="m-0 p-0">
            <li> <a href="#">Our Product</a></li>
            <li> <a href="#">Documentation</a></li>
            <li> <a href="#">Cmpany</a></li>
            <li> <a href="#">What we do?</a></li>
          </ul>
        </div>
        <div class="col-lg-3 col-xs-12 links">
          <h4 class="mt-lg-0 mt-sm-3">Quick Links</h4><br>
          <ul class="m-0 p-0">
            <li> <a href="#">Home</a></li>
            <li> <a href="#">About us</a></li>
            <li> <a href="#">Case Study</a></li>
            <li> <a href="#">FAQ</a></li>
          </ul>
        </div>
      </div>

      <div class="row mt-5">
        <div class="col copyright">

          <p class="">
            <br>
            <span class="text-white-50">© 2020 - Live Technologies Ltd. All Rights Reserved.</span><span class="text-white-50 float-right">
              <!--Facebook-->
              <a class="fb-ic mr-3" role="button"><i class="fab fa-lg fa-facebook-f"></i></a>
              <!--Twitter-->
              <a class="tw-ic mr-3" role="button"><i class="fab fa-lg fa-twitter"></i></a>
              <!--Instagram-->
              <a class="ins-ic mr-3" role="button"><i class="fab fa-lg fa-instagram"></i></a>
              <!--Youtube-->
              <a class="yt-ic mr-3" role="button"><i class="fab fa-lg fa-youtube"></i></a>
            </span></p>
        </div>
      </div>
    </div>
  </div>



  <script>
    $(function() {
      $(document).scroll(function() {
        var $nav = $("#mainNavbar");
        $nav.toggleClass("scrolled", $(this).scrollTop() > $nav.height());
      });
    });
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.2/min/tiny-slider.js"></script>
  <!-- NOTE: prior to v2.2.1 tiny-slider.js need to be in <body> -->
  <script>
    var slider = tns({
      container: '.my-slider',
      "items": 3,
      "slideBy": "page",
      "mouseDrag": true,
      "loop": true,
      "arrowKeys": true,
      "swipeAngle": false,
      "speed": 400,
      responsive: {
        640: {
          edgePadding: 20,
          gutter: 20,
          items: 2
        },
        700: {
          gutter: 30
        },
        900: {
          items: 4
        }
      }
    });
  </script>

</body>

</html>
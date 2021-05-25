<br><br><br><br><br>
<div class="mt-5 pt-5 pb-5 footer">
  <div class="container">
    <div class="row footerContactBox">
      <div class="col-sm-1 text-right">
        <img src="{{asset('frontend/image/number.png')}}" class="img-responsive" style="width:60px;" alt="Image">
      </div>
      <div class="col-sm-2 text-left">
        <p>8801847 050791<br>contact@surveylancer.com</p>
      </div>
      <div class="col-sm-2 text-right">
        <img src="{{asset('frontend/image/location.png')}}" class="img-responsive" style="width:60px;" alt="Image">
      </div>
      <div class="col-sm-2 text-left">
        <p>Pranthapoth<br>Dhaka-1205</p>
      </div>
      <div class="col-sm-5">
        <form class="form-horizontal" role="form" method="POST" action="{{ url('emailAdd') }}">
          {{ csrf_field() }}
          <!-- <div class="input-group">
            <input type="text" class="form-control" placeholder="Email Address" name="email">

            <div class="input-group-append">
              <button class="btn" type="submit">SUBSCRIBE NOW</button>
            </div>
          </div> -->

          <div class="input-group">
              <input type="email" class="form-control" id="email" placeholder="Type Email" name="email">
              <div class="input-group-append">
                  <button type="submit" class="btn">SUBSCRIBE NOW</button>
              </div>
          </div>

        </form>
      </div>
    </div>

    <br><br><br>
    <div class="row">
      <div class="col-lg-3 col-xs-12 about-company">

        <h4 class="mt-lg-0 mt-sm-3">About </h4><br>
        <p style="text-align: justify;text-justify: inter-word;" class="pr-5 text-white-50">Survey Lancer is a survey and data science company that helps marketers to connect with their customers by letting them know about their customer's needs, wants and demands.</p>
        <!-- <p><a href="#"><i class="fa fa-facebook-square mr-1"></i></a><a href="#"><i class="fa fa-linkedin-square"></i></a></p> -->
      </div>
      <div class="col-lg-3 col-xs-12 links">
        <h4 class="mt-lg-0 mt-sm-3">Service</h4><br>
        <ul class="m-0 p-0">
          <li> <a href="/survey/Telecom#SurveyCategoryWrap">Freelancer</a></li>
          <li> <a href="https://cms.surveylancer.com/login">Clients</a></li>
          <li> <a href="{{route('surveyer_login')}}">Employee</a></li>
          <li> <a href="{{route('about_us')}}">Business Boost</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-xs-12 links">
        <h4 class="mt-lg-0 mt-sm-3">Community</h4><br>
        <ul class="m-0 p-0">
          <li> <a href="/survey/Telecom#SurveyCategoryWrap">Our Product</a></li>
          <li> <a href="{{route('todo')}}">Documentation</a></li>
          <li> <a href="{{route('about_us')}}">Company</a></li>
          <li> <a href="{{route('about_us')}}">What we do?</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-xs-12 links">
        <h4 class="mt-lg-0 mt-sm-3">Quick Links</h4><br>
        <ul class="m-0 p-0">
          <li> <a href="/">Home</a></li>
          <li> <a href="{{route('about_us')}}">About us</a></li>
          <li> <a href="{{route('news')}}">News</a></li>
          <li> <a href="{{route('todo')}}">FAQ</a></li>
        </ul>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col copyright">
        <p class="">
          <br>
          <span class="text-white-50">© <?php echo date("Y"); ?> - Live Technologies Ltd. All Rights Reserved.</span><span class="text-white-50 float-right">
            <!--Facebook-->
            <a style="color: #ffffff;" href="https://www.facebook.com/Surveylancer/" class="fb-ic mr-3" role="button"><i class="fab fa-lg fa-facebook-f"></i></a>
            <!--Twitter-->
            <a class="tw-ic mr-3" role="button"><i class="fab fa-lg fa-twitter"></i></a>
            <!--Instagram-->
            <a class="ins-ic mr-3" role="button"><i class="fab fa-lg fa-instagram"></i></a>
            <!--Youtube-->
            <a style="color: #ffffff;" href="https://www.youtube.com/c/LiveTechOfficial/" class="yt-ic mr-3" role="button"><i class="fab fa-lg fa-youtube"></i></a>
          </span></p>
      </div>
    </div>
  </div>
</div>

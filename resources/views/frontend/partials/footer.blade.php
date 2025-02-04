<style>
  .ftr-title{
    font-size:22px;
    line-height:1;
  }
  .fb-ic {
    transition: all 0.5s;
    background: #CE367F;
    width: 30px;
    height: 30px;
    display: inline-block;
    vertical-align: baseline;
    text-align: center;
    font-size: 14px;
    line-height: 31px;
    border-radius: 20px;
    border: 1px solid#CE367F;
}
.fb-ic:hover{
  background:transparent;
  color:#CE367F !important;
}
  .fb-ic:hover,
  .links ul li a:hover{
    color:#CE367F !important;
  }
  .links ul li a:hover:before{
    background:#CE367F;
  }

</style>
<br><br>
<div class="mt-5 pt-5 pb-1 footer">
  <div class="container">
    <div class="row footerContactBox">
      <div class="col-sm-1 text-right">
        <img src="{{asset('frontend/image/number.png')}}" class="img-responsive" style="width:60px;" alt="Image">
      </div>
      <div class="col-sm-3 text-left">
        <p>01847184424<br>info@live-technologies.net</p>
      </div>
      <div class="col-sm-1 text-right">
        <img src="{{asset('frontend/image/location.png')}}" class="img-responsive" style="width:60px;" alt="Image">
      </div>
      <div class="col-sm-2 text-left">
        <p>Panthapath,&nbsp;Dhaka.</p>
      </div>
      <div class="col-sm-5">
        <form class="form-horizontal" role="form" method="POST" action="{{ url('/survey/email-subscriber/add') }}">
            {{csrf_field()}}
          <div class="input-group">
              <input type="email" class="form-control" id="email" placeholder="Type Email" name="subscriber_email">
              <div class="input-group-append">
                  <button type="submit" class="btn">SUBSCRIBE NOW</button>
              </div>
          </div>
        </form>
      </div>
    </div>

    <!-- <br>
    <br> -->
    <div class="row pt-5">
      <div class="col-lg-3 col-xs-12 about-company">

        <h4 class="mt-lg-0 mt-sm-3 ftr-title">About </h4>
        <p style="line-height:1.2; text-align: justify;" class="pr-5 text-white-50">Survey Lancer is a survey and data science company that helps marketers to connect with their customers by letting them know about their customer's needs, wants and demands.</p>
        <!-- <p><a href="#"><i class="fa fa-facebook-square mr-1"></i></a><a href="#"><i class="fa fa-linkedin-square"></i></a></p> -->
      </div>
      <div class="col-lg-3 col-xs-12 links">
        <h4 class="mt-lg-0 mt-sm-3 ftr-title">Service</h4>
        <ul class="m-0 p-0">
          <li> <a href="{{route('our_service')}}">Our Service</a></li>
          <li><a href="{{url('/')}}#freelancer">Freelancer</a></li>
          <!-- <li> <a href="{{url('/survey')}}">Freelancer</a></li> -->
          <li> <a href="https://client.surveylancer.com/login">Clients</a></li>
          <li> <a href="{{route('survey-login')}}">Employee</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-xs-12 links">
        <h4 class="mt-lg-0 mt-sm-3 ftr-title">Quick Links</h4>
        <ul class="m-0 p-0">
          <li> <a href="{{url('/')}}">Home</a></li>
          <li> <a href="{{route('about_us')}}">About us</a></li>
          <li> <a href="{{route('news')}}">News</a></li>
          <li> <a href="{{route('todo')}}">FAQ</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-xs-12 links">
        <h4 class="mt-lg-0 mt-sm-3 ftr-title">Community</h4>
        <ul class="m-0 p-0">
          <li> <a href="{{url('/survey')}}">Our Product</a></li>
          <!-- <li> <a href="{{route('todo')}}">Documentation</a></li> -->
          <!-- <li> <a href="{{route('about_us')}}">Company</a></li> -->
          <!-- <li> <a href="{{route('about_us')}}">What we do?</a></li> -->
          <li><a href="{{url('/about-us')}}#ourstrategy">What we do?</a></li>
          <li> <a href="{{route('about_us')}}">Business Boost</a></li>
        </ul>
      </div>
    </div>

    <div class="row mt-2">
      <div class="col copyright">
        <p class="pt-3">
          <span class="text-white-50">© <?php echo date("Y"); ?> - Live Technologies Ltd. All Rights Reserved.</span><span class="text-white-50 float-right">
            <!--Facebook-->
            <a style="color: #ffffff;" href="https://www.facebook.com/Surveylancer/" class="fb-ic" role="button"><i class="fab fa-lg fa-facebook-f"></i></a>
            <!--Twitter-->
            <!-- <a class="tw-ic mr-3" role="button"><i class="fab fa-lg fa-twitter"></i></a>
            <a class="ins-ic mr-3" role="button"><i class="fab fa-lg fa-instagram"></i></a>
            <a style="color: #ffffff;" href="https://www.youtube.com/c/LiveTechOfficial/" class="yt-ic" role="button"><i class="fab fa-lg fa-youtube"></i></a> -->
          </span></p>
      </div>
    </div>
  </div>
</div>

<link href='https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css' rel='stylesheet'>
<link rel="stylesheet" href="{{asset('frontend/css/main_css.css')}}">
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.2/tiny-slider.css">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />

<style>
  .input-group input {
    height: 60px;border-radius: 10px;
    padding: 0 15px;
  }
  .input-group-append .btn {
    background-color: #CE367F;
    border-radius: 10px !important;
    margin-left: -10px;
    color: #fff;
    padding: 0 25px;
  }
  .input-group-append .btn:hover {
    background-color: #9a1756;
  }

  .secMarginBottom {
    margin-bottom: 100px;
  }

  .progress {
    height: 10px;
    border-radius: 20px;
    margin-bottom: 20px !important;
    margin-top: 7px !important;
  }

  header .carousel-control-prev .carousel-control-prev-icon {
    background: url("{{asset('frontend/image/Group 895.png')}}") no-repeat scroll center center / 60px auto;
    width: 100%;
    height: 100%;
  }

  header .carousel-cap {
    bottom: 50% !important;
    transform: translateY(50%);
  }

  header .carousel-control-next .carousel-control-next-icon {
    background: url("{{asset('frontend/image/Group 894.png')}}") no-repeat scroll center center / 60px auto;
    width: 100%;
    height: 100%;
  }

  .ourClientSliderWrap {
    margin-bottom: 50px;
  }

  .ourClientSliderWrap .clientImgSlider {
    max-width: 450px;
    margin: 0 auto 50px;
  }

  .ourClientSliderWrap .clientTextSlider {}

  .ourClientSliderWrap .sliderItem {}

  .ourClientSliderWrap .clientImgSlider .sliderItem {
    margin: 50px 0;
    transition: all 0.5s;
    opacity: 0.4;
    position: relative;
  }

  .ourClientSliderWrap .clientImgSlider .sliderItem.slick-current.slick-center {
    transform: scale(1.5);
    z-index: 1;
    opacity: 1;
  }

  .ourClientSliderWrap .clientImgSlider .sliderItem::before {
    position: absolute;
    content: "";
    bottom: -15px;
    left: 0;
    right: 0;
    margin: 0 auto;
    background: url("{{asset('frontend/image/19.Comment-01.png')}}") no-repeat scroll center center / 35px auto;
    z-index: 100;
    width: 100%;
    height: 50px;
    transition: all 0.5s;
    opacity: 0;
  }

  .ourClientSliderWrap .clientImgSlider .sliderItem.slick-current.slick-center::before {
    opacity: 1;
  }

  .ourClientSliderWrap .sliderItem .imgBox {
    display: inline-block;
  }

  .ourClientSliderWrap .sliderItem .imgBox img {
    width: 150px;
    height: 150px;
    margin: 0 auto;
    border-radius: 50%;
    cursor: pointer;
  }

  .ourClientSliderWrap .sliderItem .sliderText {}

  .ourClientSliderWrap .sliderItem .sliderText p {
    font-size: 18px;
  }

  .ourClientSliderWrap .sliderItem .sliderText .testimonial {
    margin-bottom: 30px;
  }

  .ourClientSliderWrap .sliderItem .sliderText .name {
    font-size: 18px;
  }


  .ourClientSliderWrap .clientTextSlider .slick-arrow {
    z-index: 1;
    top: 20px;
    width: 65px;
    height: 60px;
  }

  .ourClientSliderWrap .clientTextSlider .slick-arrow:before {
    display: none;
  }

  .ourClientSliderWrap .clientTextSlider .slick-prev {
    left: -50px;
    background: url("{{asset('frontend/image/Group 912.png')}}") no-repeat scroll center center / 60px auto;
  }

  .ourClientSliderWrap .clientTextSlider .slick-next {
    right: -50px;
    background: url("{{asset('frontend/image/Group 911.png')}}") no-repeat scroll center center / 60px auto;
  }


  .SurveyResultSliderWrap {}

  .SurveyResultSliderWrap .tendingSliderImg {
    margin-bottom: 15px
  }

  .slick-slide {
    outline: none;

  }

  .sliderItem {
    outline: none;
  }

  .SurveyResultSliderWrap .SurveyResultSlider .slick-arrow {
    z-index: 1;
    top: 0;
    width: 65px;
    height: 60px;
  }

  .SurveyResultSliderWrap .SurveyResultSlider .slick-arrow:before {
    display: none;
  }

  .SurveyResultSliderWrap .SurveyResultSlider .slick-prev {
    left: 50px;
    background: url("{{asset('frontend/image/Group 912.png')}}") no-repeat scroll center center / 60px auto;
  }

  .SurveyResultSliderWrap .SurveyResultSlider .slick-next {
    right: 50px;
    background: url("{{asset('frontend/image/Group 911.png')}}") no-repeat scroll center center / 60px auto;
  }

  .SurveyResultSliderWrap .sliderItem {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0px 0px 50px 0px rgba(0, 0, 0, 0.3);
    margin: 50px 0;
    padding-bottom: 20px;
  }

  .SurveyResultSliderWrap .sliderItem .sliderText {
    padding: 0 30px;
  }

  .sliderText p {
    font-size: 16px;
  }

  .sliderText h5 {
    font-size: 14px;
    color: #CE367F;
    text-transform: capitalize;
  }

  .rightText {
    font-weight: 700;
    font-size: 18px;
    display: flex;
    color: #CE367F;
  }

  .rightText img {
    max-width: 20px;
    width: 100%;
    margin-right: 10px;
  }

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


  }

  .links li a:hover {
    text-decoration: none;
    color: #4180CB;
  }

  .about-company i {
    font-size: 25px;
  }

  .about-company a {
    color: white;
    transition: color .2s;
  }

  .about-company a:hover {
    color: #4180CB
  }



  .location i {
    font-size: 18px;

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
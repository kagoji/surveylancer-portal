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
  .carousel-indicators li, .carousel-indicators li.active {
    width: 10px;
    height: 10px;
    margin: 1px 3px;
    border-radius: 50%;
  }
  .carousel-indicators li { 
    background: #999;
    border-color: transparent;
    box-shadow: inset 0 2px 1px rgba(0,0,0,0.2);
  }
  .carousel-indicators li.active {  
    background: #555;   
    box-shadow: inset 0 2px 1px rgba(0,0,0,0.2);
  }
  
  
  
  .footer{
    background: #332D5E;
    color:white;
   } 
    
     .links ul {list-style-type: none;}
      .links li a{
        color: white;
        transition: color .2s;
        &:hover{
          text-decoration:none;
          color:#4180CB;
          }
      }
      
    .about-company{
      i{font-size: 25px;}
      a{
        color:white;
        transition: color .2s;
        &:hover{color:#4180CB}
      }
    } 
    .location{
      i{font-size: 18px;}
    }
    .copyright p{border-top:2px solid #ffffff;} 
  
  
  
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
  
  
  .borderless td, .borderless th {
      border: none;
  }
</style>
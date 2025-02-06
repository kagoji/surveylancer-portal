<!-- style -->
<link rel="stylesheet" href="{{asset('frontend/scroll/scroll_top.css')}}">
<link rel="stylesheet" href="{{asset('frontend/scroll/scroll_top_1.css')}}">
<link href='{{asset('frontend/css/bootstrap.min.css')}}' rel='stylesheet'>
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
<link rel="stylesheet" href="{{asset('frontend/css/tiny-slider.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('frontend/css/slick.css')}}" />
<link rel="stylesheet" type="text/css" href="{{asset('frontend/css/slick-theme.css')}}" />
<link rel="preconnect" href="https://fonts.gstatic.com">
<link href="{{asset('frontend/css/gfont-css.css')}}  " rel="stylesheet">
<link href="{{asset('frontend/css/gfont-css-2.css')}}  " rel="stylesheet">
<link href="{{asset('frontend/css/gfont-css-3.css')}}  " rel="stylesheet">
<link href="{{asset('frontend/css/gfont-css-4.css')}}  " rel="stylesheet">
<link href="{{asset('frontend/css/gfont-css-5.css')}}  " rel="stylesheet">

<!-- custom style -->
<link rel="stylesheet" href="{{asset('frontend/css/main_css.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/SolaimanLipi/stylesheet.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/flat-icon/flaticon.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/various-question.css')}}">
<style>
    /*   ====================================        surveyCatagory            ==================================   */
    html {
        scroll-behavior: smooth;
        scroll-snap-type: mandatory;
        scroll-snap-points-y: repeat(100vh);
        scroll-snap-type: y mandatory;
    }

    body {
        background: #F8F2F3;
        font-family: 'Yantramanav', sans-serif;
        font-size: 16px;
        line-height: 24px;
        -webkit-overflow-scrolling: touch;
        scroll-behavior: smooth;
    }

    a:hover {
        color: initial;
        text-decoration: initial;
    }

    @media (min-width: 1650px) {
        /* .container {
      max-width: 1630px;
    } */
    }

    .surveyNwesSliderWrap .SurveyResultSlider {}

    .surveyNwesSliderWrap .sliderSingleItem {
        transition: all 0.5s;
    }

    .SurveyCategoryItemContentSliderItem {
        padding-top: 20px;
    }

    .SurveyCategoryItemContentSliderItem .sliderSingleItemInner {
        margin-bottom: 70px;
    }


    .sliderSingleItemInner {
        display: inline-block;
        transition: all 0.5s;
        outline: none;
        text-decoration: none;
        color: #000000;
    }

    .sliderSingleItemInner:hover {
        transform: translateY(-10px);
    }

    .sliderSingleItemInner .sliderItem {
        box-shadow: none;
    }

    .sliderSingleItemInner .sliderItem .sliderImg {
        position: relative;
    }

    .sliderSingleItemInner .sliderItem .sliderImg:before {
        position: absolute;
        content: "";
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background: rgb(0 0 0 / 30%);
        z-index: 1;
        border-radius: 10px;
        opacity: 0;
        transition: all 0.5s;
    }

    .sliderSingleItemInner:hover .sliderItem .sliderImg:before {
        opacity: 1;
    }

    .sliderSingleItemInner .sliderItem .sliderImg img {
        border-radius: 10px;
        margin-bottom: 15px;
    }

    .sliderSingleItemInner .sliderItem .sliderText {
        padding: 0;
    }

    .sliderSingleItemInner .sliderItem .sliderText .catName {
        color: #CE367F;
        font-weight: 400;
        font-size: 16px;
        line-height: 22px;
    }

    .sliderSingleItemInner .sliderItem .sliderText .catName .date {
        color: #8A8A8E;
    }

    .sliderSingleItemInner .sliderItem .sliderText .catMainTitle {
        color: #363062;
        font-size: 16px;
        line-height: 26px;
        font-weight: 400;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        max-height: 50px;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }


    .surveyMapWrap {
        position: relative;
        padding: 10px 0;
    }

    .surveyMapWrap:before {
        position: absolute;
        content: "";
        top: 0;
        left: 0;
        width: 65%;
        border-radius: 0 40px 40px 0;
        height: 100%;
        background: #fff;
    }

    .bnMapImg {
        margin-left: -60px;
        margin-bottom: -90px;
        margin-right: -80px;
    }

    .regClientWrap {
        padding: 50px 0;
    }

    .regClientWrap .row {
        margin: 0 -20px;
    }

    .regClientWrap .row .col-12 {
        padding: 0 20px;
    }

    .regClientWrap .regBtnGlob {
        font-family: 'Yantramanav', sans-serif;
        font-size: 22px;
        line-height: 38px;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #332D5E;
        border-radius: 12px;
        height: 70px;
        text-decoration: none;
        transition: all 0.5s;
        position: relative;
        overflow: hidden;
    }

    .regClientWrap .regBtnGlob:hover {
        background: #140d4a;
        box-shadow: 0px 15px 50px 0px rgb(20 13 74 / 0.4);
        transform: translateY(-3px);
    }

    .regClientWrap .regBtnGlob img {
        margin-right: 10px;
    }

    .regClientWrap .regBtnGlob.regclientBtn {}

    .regClientWrap .regBtnGlob.regclientBtn img {
        max-width: 60px;
        width: 100%;
    }

    .footerContactBox .input-group input {
        border: none
    }

    .regclientBtn .shapeLt {
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
    }

    .regclientBtn .shapeLt:before {
        position: absolute;
        top: -15px;
        left: 13px;
        content: "";
        width: 33px;
        height: 33px;
        border-radius: 50%;
        background: #fff;
        opacity: 0.08;
    }

    .regclientBtn .shapeLt:after {
        position: absolute;
        content: "";
        bottom: 10px;
        left: 20px;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #fff;
        opacity: 0.08;
    }

    .regclientBtn .shapeRt {
        position: absolute;
        right: 0;
        top: 0;
        height: 100%;
    }

    .regclientBtn .shapeRt:before {
        position: absolute;
        bottom: -16px;
        right: -15px;
        content: "";
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: #fff;
        opacity: 0.08;
    }

    .regclientBtn .shapeRt:after {
        position: absolute;
        content: "";
        bottom: 40px;
        right: 30px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #fff;
        opacity: 0.08;
    }

    .regClientWrap .regBtnGlob.regfreeLanBtn {
        background: #CE367F;
    }


    .regfreeLanBtn .shapeLt {
        position: absolute;
        right: 0;
        top: 0;
        height: 100%;
    }

    .regfreeLanBtn .shapeLt:before {
        position: absolute;
        top: -15px;
        right: 13px;
        content: "";
        width: 33px;
        height: 33px;
        border-radius: 50%;
        background: #fff;
        opacity: 0.08;
    }

    .regfreeLanBtn .shapeLt:after {
        position: absolute;
        content: "";
        bottom: 10px;
        right: 20px;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #fff;
        opacity: 0.08;
    }

    .regfreeLanBtn .shapeRt {
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
    }

    .regfreeLanBtn .shapeRt:before {
        position: absolute;
        bottom: -16px;
        left: -15px;
        content: "";
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: #fff;
        opacity: 0.08;
    }

    .regfreeLanBtn .shapeRt:after {
        position: absolute;
        content: "";
        bottom: 40px;
        left: 30px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #fff;
        opacity: 0.08;
    }

    .regClientWrap .regBtnGlob.regfreeLanBtn:hover {
        /* background: #9a1354; */
        box-shadow: 0px 15px 50px 0px rgb(154 19 84 / 0.4);
    }

    .regClientWrap .regBtnGlob.regfreeLanBtn img {
        max-width: 45px;
        width: 100%;
    }

    .carousel-item .carousel-cap {
        width: 100%;
        left: 0;
    }

    .carousel-item .carousel-cap .btn {
        font-family: 'Yantramanav', sans-serif;
        font-size: 16px;
        padding: 15px 20px;
        width: 188px;
        transition: all 0.5s;
        background-color: #CE367F;
        color: #ffffff;
        -webkit-appearance: button-bevel;
    }

    .carousel-item .carousel-cap .btn:hover {
        background: #9a1354;
        -webkit-appearance: button-bevel;
    }

    .carousel-item .carousel-cap .btn+.btn {
        background: none;
        color: #ffffff;
        border: 1px solid #ffffff;
        -webkit-appearance: initial;
    }

    .carousel-item .carousel-cap .btn+.btn:hover {
        background: #CE367F;
        border-color: #CE367F;
        -webkit-appearance: initial;
    }

    .carousel-item .carousel-cap small {

        text-transform: uppercase;
        font-weight: 600;
    }

    .carousel-item:before {
        position: absolute;
        content: "";
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background: linear-gradient(-15deg, rgb(0 0 0 / 50%), transparent);
    }

    .mainHeader {
        background: #1F1C3A;
        z-index: 1090;
        position: sticky;
        top: 0;
    }

    .mainHeader.fixedMenu {
        position: sticky;
        top: 0;
    }

    .mainHeader #mainNavbar {
        align-items: center;
        padding-left: 0;
        padding-right: 0;
    }

    .mainHeader #mainNavbar .navbar-brand {}

    .mainHeader #mainNavbar .navbar-toggler {
        box-shadow: none;
        outline: none;
        border: none;
        width: 30px;
        height: 20px;
        padding: 0;
        margin: 0;
        position: relative;
    }

    .mainHeader #mainNavbar .navbar-toggler span.bar {
        width: 100%;
        display: inline-block;
        height: 2px;
        background: #fff;
        position: absolute;
        right: 0;
        transition: all 0.5s;
    }

    .mainHeader #mainNavbar .navbar-toggler span.bar:nth-child(1) {
        top: 0;
    }

    .mainHeader #mainNavbar .navbar-toggler span.bar:nth-child(3) {
        top: 100%;
    }

    .mainHeader #mainNavbar .navbar-toggler[aria-expanded="true"] span.bar:nth-child(1),
    .mainHeader #mainNavbar .navbar-toggler[aria-expanded="true"] span.bar:nth-child(3) {
        top: 50%;
    }

    .mainHeader #mainNavbar .navbar-toggler[aria-expanded="true"] span.bar:nth-child(1) {
        transform: rotate(45deg);
    }

    .mainHeader #mainNavbar .navbar-toggler[aria-expanded="true"] span.bar:nth-child(3) {
        transform: rotate(-45deg);
    }

    .mainHeader #mainNavbar .navbar-toggler[aria-expanded="true"] span.bar:nth-child(2) {
        opacity: 0;
        visibility: hidden;
    }

    .mainHeader #mainNavbar .navbar-brand img {
        max-width: 220px;
        width: 100%;
    }

    .mmainNavBar {}

    .mmainNavBar .navbar-nav {
        align-items: center;
        font-size: 12px;
        font-family: Arial;
    }

    .mmainNavBar .navbar-nav .nav-item {}

    .mmainNavBar .navbar-nav .nav-item .nav-lin {
        font-family: 'Yantramanav', sans-serif;
        font-size: 12px;
        font-weight: 400;
        display: block;
        position: relative;
    }

    .mmainNavBar .navbar-nav .nav-item .nav-lin span i {
        display: none;
    }

    .mmainNavBar .navbar-nav .loginBtn {
        display: block;
        padding: 0;
    }

    .mmainNavBar .navbar-nav .loginBtn button {
        width: 100px;
    }

    .mmainNavBar .navbar-nav .loginBtn button span {
        font-size: 12px;
    }

    .controlarPoint .carousel-control-prev {
        left: 48% !important;
        bottom: -35px !important;
        z-index: 9999 !important;
        opacity: 1 !important;
    }
    .carousel-control-next {
        right: 48%;
        bottom: -35px !important;
        z-index: 9999 !important;
        opacity: 1 !important;
    }
    
    .controlarPoint .carousel-control-prev,
    .controlarPoint .carousel-control-next {
        left: auto;
        bottom: 60px;
        top: auto;
        width: 15px;
        height: 20px;
    }

    .controlarPoint .carousel-control-prev .carousel-control-prev-icon,
    .controlarPoint .carousel-control-next .carousel-control-next-icon {
        height: 30px;
    }

    .controlarPoint .carousel-control-prev .carousel-control-prev-icon {
        background-image: url("{{asset('frontend/image/prev.png')}}");
    }

    .controlarPoint .carousel-control-next {}

    .controlarPoint .carousel-control-next .carousel-control-next-icon {
        background-image: url("{{asset('frontend/image/next.png')}}");
    }
    .controlarPoint .carousel-control-prev:hover,
    .controlarPoint .carousel-control-next:hover {
        opacity: .8;
    }

    .SurVsecTitle {
        font-size: 44px;
        line-height: 70px;
        color: #CE367F;
        font-weight: 600;
        font-family: 'Yantramanav', sans-serif;
    }

    .SurOPRA {
        font-size: 16px;
        line-height: 26px;
        color: #616161;
        font-family: 'Yantramanav', sans-serif;
        font-weight: 400;
        margin-bottom: 30px;
    }

    .SurveyCategoryWrap {
        padding: 80px 0;
    }

    .SurveyCategoryItems {
        margin-bottom: 50px;
    }

    .SurveyCategoryItemSlider {
        padding: 0 50px;
    }

    .BestsecTitle span {
        color: #CE367F;
    }

    .BestsecTitle {
        color: #707070;
        font-size: 34px;
        line-height: 48px;

        font-weight: 700;
        margin-bottom: 30px;
    }

    .innerDiv {
        padding: 30px 40px 10px 0;
    }

    .innerDiv .progress {
        margin-bottom: 30px !important;
    }


    .innerDiv .BestsecSubTitle {
        /* color: #FFB925; */
        margin-bottom: 0;
    }

    .innerDiv .BestsecTitle {}

    .SurveyCategoryItemSlider .slick-arrow {
        transition: all 0.5s;
        width: 50px;
        height: 50px;
    }

    .SurveyCategoryItemSlider .slick-arrow:before {
        font-family: "Flaticon";
        color: #ce367f;
        font-size: 25px;
        font-weight: 700;
    }

    .SurveyCategoryItemSlider .slick-arrow.slick-disabled {
        opacity: 0;
    }

    .SurveyCategoryItemSlider .slick-prev {
        left: -15px;
    }

    .SurveyCategoryItemSlider .slick-prev:before {
        content: "\f101";
    }

    .SurveyCategoryItemSlider .slick-next {
        right: -15px;
    }

    .SurveyCategoryItemSlider .slick-next:before {
        content: "\f100";
    }

    .SurveyCategoryItemSlider .slick-next {}

    .SurveyCategoryItemSliderItem {
        padding: 0 5px;
    }

    .SurveyCategoryItemSliderItem .slick-current {}

    .SurveyCategoryItemSliderItem.categaryTabActive p {
        color: #fff;
        background: #CE367F;
    }

    .SurveyCategoryItemSliderItem p {
        font-family: 'Yantramanav', sans-serif;
        margin-bottom: 0;
        color: #212121;
        font-size: 20px;
        text-align: center;
        padding: 10px 5px;
        border-radius: 8px;
        cursor: pointer;
    }

    .SurveyCategoryItemContentSliderItem {
        outline: none;
    }

    .SurveyCategoryItemContentSliderItem .surCatSingleItem {
        text-decoration: none;
        outline: none;
    }

    .catRow {
        margin: 0 -35px;
    }

    .catItem {
        padding: 0 35px;
    }

    .surCatSingleItem {
        margin-bottom: 30px;
        display: block;
    }

    .surCatSingleItem .sliderItem {}

    .surCatSingleItem .sliderItem .tendingSliderImg {
        margin-bottom: 20px;
    }

    .surCatSingleItem .sliderItem .sliderText {}

    .surCatSingleItem .sliderItem .sliderText h5 {
        font-size: 16px;
        text-transform: uppercase;
        font-weight: 400;
    }

    .surCatSingleItem .sliderItem .sliderText h4 {
        margin-bottom: 5px;
        font-size: 20px;
        color: #212121;
        font-weight: 400;
    }

    .surCatSingleItem .sliderItem .sliderText p {
        font-size: 16px;
        color: #7A7A7A;
        font-weight: 400;
    }


    .signInBody .loginForm select,
    .signInBody .loginForm select.form-control:not([size]):not([multiple]),
    .loginForm .form-control {
        border: 1px solid white !important;
        background: transparent;
        height: 60px;
        outline: none;
        box-shadow: none;
        color: #fff;
        border-radius: 12px;
        font-family: 'Yantramanav', 'solaimanlipinormal', "Font Awesome 5 Free", sans-serif;
        font-size: 16px;
        line-height: 24px;
    }

    .signInBody .loginForm select option {
        color: #333;
    }

    .loginForm .text-white {
        height: 60px;
    }

    .loginForm .form-control::-moz-placeholder {
        color: #fdfdfd;
    }

    .loginForm .form-control::-webkit-input-placeholder {
        color: #fdfdfd;
    }

    .loginForm .form-control::placeholder {
        color: #fdfdfd;
    }

    .loginForm .form-control:-ms-input-placeholder {
        color: #fdfdfd;
    }

    .inputField {
        position: relative;
        margin-bottom: 30px;
    }

    label.inputTitle {
        position: absolute;
        top: 0;
        left: 20px;
        padding: 0 10px;
        background: #ce367f;
        margin: 0;
        transform: translateY(-50%);
        color: #ff97c9;
    }


    .ourFeatures {}

    .ourFeatureItem {
        background: #fff;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0px 0px 20px 0px rgba(0, 0, 0, 0.1);
        transition: all 0.5s;
        margin-bottom: 30px;
    }

    .ourFeatureItem:hover {
        transform: translateY(-5px);
        box-shadow: 0px 20px 50px 0px rgba(0, 0, 0, 0.2);
    }

    .ourFeatureItem h5 {
        font-size: 18px;
        color: #5c5974;
        font-weight: 700;
    }

    .ourFeatureItem .icon {
        position: relative;
        margin-bottom: 30px;
        min-height: 90px;
        display: flex;
        align-items: center;
    }

    .ourFeatureItem .icon img {
        max-width: 70px;
        width: 100%;
    }

    .ourFeatureItem .icon:before {
        position: absolute;
        content: "";
        bottom: -15px;
        left: 0;
        width: 40px;
        height: 2px;
        background: #333;
    }

    .ourFeatureItem p {
        margin-bottom: 0;
        font-size: 14px;
        font-weight: 400;
        color: #CE367F;
        text-align: left;
        min-height: 72px;
    }


    .ourFeatures_2 {}

    .ourFeatureItem_2 {
        padding: 20px;
        border-radius: 15px;
        transition: all 0.5s;
        margin: 0 auto 30px;
        max-width: 320px;
        width: 100%;
    }

    .ourFeatureItem_2:hover {
        transform: translateY(-5px);
        box-shadow: 0px 20px 50px 0px rgba(0, 0, 0, 0.2);
        background: #fff;
    }

    .ourFeatureItem_2 h5 {
        font-size: 20px;
        color: #5c5974;
        font-weight: 700;
    }

    .ourFeatureItem_2 .icon {
        position: relative;
        margin-bottom: 30px;
    }

    .ourFeatureItem_2 .icon img {
        max-width: 70px;
        width: 100%;
    }

    /*  .ourFeatureItem_2 .icon:before {
    position: absolute;
    content: "";
    bottom: -15px;
    left: 0;
    width: 40px;
    height: 2px;
    background: #333;
  }*/

    .ourFeatureItem_2 p {
        margin-bottom: 0;
        font-size: 16px;
        font-weight: 400;
        color: #1f1c3a78;
    }

    .surveyCatagory {}

    .surveyCatagory .container {
        /* max-width: 1600px; */
    }

    .surveyCatagory .survayTop {
        margin-bottom: 70px;
    }

    .coll2Action {
        max-width: 500px;
        width: 100%;
    }

    @media (max-width: 991px) {
        .coll2Action {
            padding: 50px 0;
        }
    }

    .coll2Action .callPara {
        text-align: left;
    }

    .coll2Action .callPara b {
        font-weight: 400;
    }

    .coll2Action a {
        margin-top: 20px;
        display: inline-block;
        border: 1px solid #CE367F;
        border-radius: 6px;
        padding: 7px 20px;
        font-size: 14px;
        color: #363062;
        background: transparent;
        text-decoration: none;
        transition: all 0.5s;
    }

    .coll2Action a:hover {
        background: #CE367F;
        color: #fff;
    }

    .coll2Action p {
        font-size: 16px;
        font-family: 'Yantramanav', sans-serif;
        line-height: 30px;
    }

    .coll2Action .mstt,
    .mstt {

        font-size: 16px;
        line-height: 22px;
        font-weight: 400;
        color: #5C5974;
    }

    .coll2Action .mst {
        color: #CE367F;
        text-align: left;
        margin-left: 0;
        margin-bottom: 30px;
    }

    .mst,
    .coll2Action .mst {

        font-size: 32px;
        line-height: 40px;
        font-weight: 700;
        color: #CE367F;
        max-width: 650px;
        width: 100%;
        margin-left: auto;
        margin-right: auto;
    }

    .surveyCatagory .survayTop h6 {}

    .surveyCatagory .survayTop h3 {}

    .surveyCatagoryItem {}

    .surveyCatagoryItem .itemInner {
        display: inline-block;
        position: relative;
        width: 100%;
        box-shadow: 0px 0px 20px 0px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
        border-radius: 20px;
        padding: 20px 30px 15px;
        text-decoration: none;
        overflow: hidden;
        transition: all 0.5s;
        background: #fff;
    }


    .surveyCatagoryItem .itemInner:hover {
        transform: translateY(-5px);
        box-shadow: 0px 20px 50px 0px rgba(0, 0, 0, 0.2);
    }

    .surveyCatagoryItem .itemInner:after {
        position: absolute;
        content: "";
        bottom: -10px;
        left: -10px;
        width: 35px;
        height: 35px;
        background: #CE367F;
        border-radius: 50%;
        opacity: .25;
    }

    .catShapeRb {
        position: absolute;
        content: "";
        bottom: -20px;
        right: -20px;
        width: 65px;
        height: 65px;
        background: #CE367F;
        border-radius: 50%;
        opacity: .25;
    }

    .catShapeRt {
        position: absolute;
        content: "";
        top: 25px;
        right: 27px;
        width: 11px;
        height: 11px;
        background: #CE367F;
        border-radius: 50%;
        opacity: .3;
    }


    .catShapeLt {
        position: absolute;
        content: "";
        left: 15px;
        top: -37px;
        width: 65px;
        height: 65px;
        background: #FFB925;
        border-radius: 50%;
        opacity: .15;
    }

    .catShapeLt:after {
        position: absolute;
        /* content: ""; */
        left: 35px;
        bottom: -30px;
        width: 15px;
        height: 15px;
        background: #FFB925;
        border-radius: 50%;
    }


    .surveyCatagoryItem .itemInner .surveyCatIcon {
        text-align: center;
    }

    .surveyCatagoryItem .itemInner .surveyCatIcon .icon {
        position: relative;
        padding: 0 0 15px;
        margin-bottom: 10px;
    }

    .surveyCatagoryItem .itemInner .surveyCatIcon .icon:before {
        position: absolute;
        bottom: 2px;
        left: 0;
        content: "";
        width: 100%;
        height: 3px;
        background: rgba(92, 89, 116, 0.4);
        opacity: 0.2;
    }

    .surveyCatagoryItem .itemInner .surveyCatIcon .icon img {
        max-width: 65px;
        width: 100%;
        margin-bottom: 10px;
    }

    .surveyCatagoryItem .itemInner .surveyCatIcon .surveyCatTitle {
        font-size: 24px;
        color: #5C5974;
        font-family: 'Yantramanav', sans-serif;
        font-weight: 400;
        line-height: 34px;
    }

    .surveyCatagoryItem .itemInner .surveyCatCount {
        position: absolute;
        top: 0;
        right: 0;
        padding: 20px;
        color: #fff;
    }

    .surveyCatagoryItem .itemInner .surveyCatCount:before {
        position: absolute;
        content: "";
        top: -90px;
        right: -90px;
        width: 180px;
        height: 180px;
        background: #5c5974;
        z-index: -1;
        border-radius: 50%;
    }

    .surveyCatagoryItem .itemInner .surveyCatCount h4 {
        font-size: 30px;
    }

    .mostTrendingWrap {}

    .mostTrendingSingleItem {
        transition: all 0.5s;
    }

    .mostTrendingSingleItem:hover {
        transform: translateY(-10px);
    }

    .mostTrendingWrap .mostTrendingSingleItemInner {
        text-decoration: none;
        outline: none;
    }

    .mostTrendingWrap .mostTrendingSingleItemInner .sliderItem {
        box-shadow: none;
        padding-bottom: 0;
    }

    .ourFeaturesWrap {
        padding: 70px 0 10px;
        margin-bottom: 60px;
    }

    .ourFeaturesWrap .secMarginBottom {
        margin-bottom: 30px;
    }

    .mostTrendingWrap .sliderItem .slideImgIn {
        position: relative;
    }

    .mostTrendingWrap .sliderItem .slideImgIn:before {
        position: absolute;
        content: "";
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background: rgb(0 0 0 / 30%);
        z-index: 1;
        border-radius: 10px;
        opacity: 0;
        transition: all 0.5s;
    }

    .mostTrendingWrap .sliderItem:hover .slideImgIn:before {
        opacity: 1;
    }

    .mostTrendingWrap .sliderItem .slideImgIn img {
        border-radius: 10px;
    }

    .mostTrendingWrap .sliderItem .sliderText {
        padding: 0;
    }

    .mostTrendingWrap .sliderItem .sliderText h4 {
        color: #363062;
        font-size: 16px;
        line-height: 26px;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        max-height: 50px;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .mostTrendingWrap .sliderItem .sliderText p {
        font-weight: 400;
        font-size: 16px;
        line-height: 22px;
        color: #363062;
    }

    .mostTrendingWrap .sliderItem .sliderText p .start {
        margin-right: 20px;
    }

    /*  ==========================       rewardsContent       =====================  */
    .rewardsContent {
        padding: 120px 15px 50px;
    }

    .rewardsContent .rewardsInfo {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0px 10px 50px 10px rgba(206, 206, 206, 0.5);
        padding-bottom: 40px;
        margin-bottom: 70px;
    }

    .rewardsContent .rewardsInfo .rewardsImg {
        background: #ce367f;
        text-align: center;
        padding: 15px 0 20px;
    }

    .rewardsContent .rewardsInfo .rewardsImg img {
        max-width: 350px;
        width: 100%;
    }

    .rewardsContent .rewardsInfo .rewardPoints {
        background: #ffb925;
        padding: 10px 0;
        font-size: 18px;
        font-weight: 600;
        color: #fff;
        max-width: 85%;
        width: 100%;
        margin: 0 auto;
        transform: translateY(-50%);
        border-radius: 6px;
        box-shadow: 0px 10px 50px 10px rgba(255, 185, 37, 0.3);
    }

    .rewardsContent .rewardsInfo .surveyAttended {
        padding: 8px 0;
        font-size: 18px;
        font-weight: 600;
        color: #616161;
        max-width: 85%;
        width: 100%;
        margin: 0 auto 50px;
        border-radius: 6px;
        border: 2px solid #ffb925;
    }

    .rewardsBodyContent {
        box-shadow: 0px 10px 50px 10px rgba(206, 206, 206, 0.5);
        background-color: #fff;
        border-radius: 15px;
        padding: 30px 30px 0;
    }

    .rewardsBodyContent .reBodyTop {}

    .rewardsBodyContent .reBodyTop .collectReward {
        color: #363062;
        font-size: 24px;
        margin-bottom: 50px;
    }

    .rewardsBodyContent .reBodyTop .collectReward img {
        max-width: 40px;
        width: 100%;
        margin-right: 15px;
    }

    .rewardsBodyContent .reBodyTop .collectReward span {
        color: #79778a;
    }

    .rewardItemWrap {}

    .rewardItemWrap .rewardItem {
        background: #f7f0f2;
        border-radius: 10px;
        padding: 12px 0 0;
        margin-bottom: 30px;
        overflow: hidden;
        transition: all 0.5s;
    }

    .rewardItemWrap .rewardItem:hover {
        box-shadow: 0px 30px 50px 10px rgba(206, 206, 206, 0.3);
        transform: translateY(-5px);
    }

    .rewardItemWrap .rewardItem .reIcon {
        text-align: center;
        margin-bottom: 5px;
    }

    .rewardItemWrap .rewardItem .reIcon img {
        max-width: 60px;
        width: 100%;
    }

    .rewardItemWrap .rewardItem p {
        font-weight: 500;
        font-size: 20px;
        color: #363062;
        margin: 0 0 10px;
    }

    .rewardItemWrap .rewardItem p .rightText {
        color: #363062;
        display: inline-block;
        margin-bottom: 10px;
    }

    .rewardItemWrap .rewardItem .claim {
        background: #ce367f;
        padding: 10px 0;
        display: block;
        font-weight: 600;
        font-size: 14px;
        color: #fff;
        text-align: center;
        text-decoration: none;
        letter-spacing: 1px;
        transition: all 0.5s;
        margin: 0;
    }

    .rewardItemWrap .rewardItem .claim:hover {
        background: #b72068;
    }

    .rewardItemWrap .rewardItem .claim .sItem span:nth-child(1) {
        width: 60px;
    }

    .rewardItemWrap .rewardItem .claim .sItem span:nth-child(2) {
        width: 20px;
    }

    .rewardItemWrap .rewardItem .claim .sItem span:nth-child(3) {
        width: 90px;
    }

    /*  ==========================       rewardsContent       =====================  */


    /*  ==========================       profileMainContent       =====================  */

    .profileMainContent {
        padding: 120px 50px 50px;
    }

    .progileInfo {
        background: #fff;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0px 10px 50px 10px rgba(206, 206, 206, 0.5);
        /* height: 100%; */
    }

    .progileInfo .profileImg {}

    .progileInfo .profileImg .imgBox {
        width: 180px;
        height: 180px;
        border-radius: 50%;
        border: 1px solid;
        margin: 0 auto 20px;
        position: relative;
    }

    .progileInfo .profileImg .imgBox img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
    }

    .progileInfo .profileImg .uploadImg {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 50px;
        height: 50px;
        display: flex;
        background: #fff;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        cursor: pointer;
        margin: 0;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
    }

    .progileInfo .profileImg .uploadImg i {
        transition: all 0.5s;
        font-size: 20px;
        color: #CE367F;
    }

    .progileInfo .profileImg .uploadImg:hover i {
        transform: scale(1.2);
    }

    .progileInfo .profileImg .uploadImg input[type='file'] {
        display: none;
    }

    .progileInfo .userName {
        text-align: center;
        color: #CE367F;
        font-size: 30px;
        margin-bottom: 15px;
    }

    .progileInfo .phone {
        text-align: center;
        font-size: 24px;
        margin-bottom: 40px;
    }

    .progileInfo .progress {
        height: 15px;
    }

    .progileInfo .progress-bar {
        border-radius: 20px;
        background: #2de6b4 !important;
    }

    .progileInfo .proComplete {
        font-size: 18px;
        color: #5c5974;
        text-align: center;
        margin-bottom: 20px;
    }

    .userInfoTab {
        display: block;
    }

    .userInfoTab .nav {
        display: block;
    }

    .userInfoTab .nav .nav-item {}

    .userInfoTab .nav .nav-item .nav-link {
        background: transparent;
        color: #5c5974;
        font-size: 18px;
        font-weight: 500;
        display: inline-block;
    }

    .userInfoTab .nav .nav-item .nav-link i {
        margin-right: 20px;
        color: #aaa7c4;
    }

    .userInfoTab .nav .nav-item .nav-link.active {
        color: #CE367F;
    }

    .userInfoTab .nav .nav-item .nav-link.active i {
        color: #CE367F;
    }

    .profileBodyContent {
        padding-left: 20px;
    }

    .profileBodyContent .userTabMainContent {}

    .historyTabContent {}

    .historyTabContent .userTabInfo {}

    .historyTabContent .userTabInfo .infoTab {
        box-shadow: 0px 10px 50px 10px rgba(206, 206, 206, 0.5);
        margin-bottom: 50px;
        background-color: #fff;
        border-radius: 15px;
        padding: 25px 20px;
    }

    .historyTabContent .userTabInfo .infoTab .nav {
        justify-content: center;
    }

    .historyTabContent .userTabInfo .infoTab .nav .nav-item {
        margin-right: 50px;
    }

    .historyTabContent .userTabInfo .infoTab .nav .nav-item:last-child {
        margin-right: 0;
    }

    .historyTabContent .userTabInfo .infoTab .nav .nav-item .nav-link {
        background-color: transparent;
        color: #363062;
        text-align: center;
        font-size: 18px;
        font-weight: 500;
        padding: 0;
        margin-right: 0;
    }

    .historyTabContent .userTabInfo .infoTab .nav .nav-item .nav-link .item {}

    .historyTabContent .userTabInfo .infoTab .nav .nav-item .nav-link .item p {
        transition: all 0.5s;
        margin-bottom: 15px;
    }

    .historyTabContent .userTabInfo .infoTab .nav .nav-item .nav-link.active {
        color: #CE367F;
    }

    .historyTabContent .userTabInfo .infoTab .nav .nav-item .nav-link.active .item p {}

    .historyTabContent .userTabInfo .infoTab .nav .nav-item .nav-link .item .icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #363062;
        border-radius: 50%;
        margin: 0 auto;
        font-size: 20px;
        transition: all 0.5s;
    }

    .historyTabContent .userTabInfo .infoTab .nav .nav-item .nav-link .item .icon i {}

    .historyTabContent .userTabInfo .infoTab .nav .nav-item .nav-link.active .item .icon {
        background-color: #fbe8ec;
        border-color: #fbe8ec;
    }

    .whiteoverlay {
        position: relative;
        border-radius: 15px;
        overflow: hidden;
    }

    .historyInfoContent .tab-content {
        box-shadow: 0px 10px 50px 10px rgba(206, 206, 206, 0.5);
        background-color: #fff;
        border-radius: 15px;
        padding: 50px;
    }

    .historyInfoContent .tab-content .formInfo {
        margin-bottom: 30px;
    }

    .historyInfoContent .tab-content .formInfo .inputLabel {
        margin-right: 30px;
        font-size: 18px;
        width: 150px;
    }

    .historyInfoContent .tab-content .formInfo .userInputField {
        width: 100%;
    }

    .historyInfoContent .tab-content .formInfo .userInput {
        background-color: #f7f0f2;
        color: #4c4b4b;
        padding: 15px 30px;
        border: none;
        font-weight: 600;
        font-size: 18px;
        border-radius: 6px;
        width: 100%;
        height: 54px;
    }

    .historyInfoContent .tab-content .formInfo .userInput:focus {
        border-color: #CE367F;
    }

    .historyInfoContent .tab-content .formInfo.historyItem .inputLabel {
        width: 100px;
    }

    .historyInfoContent .tab-content .formInfo.historyItem .historyContent h6 {
        font-size: 14px;
    }

    .historyInfoContent .tab-content .formInfo.historyItem .inputLabel img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
    }

    /*  ==========================       profileMainContent       =====================  */


    /*  ==========================       bannerWrap       =====================  */
    .bannerWrap {
        position: relative;
        background: url("{{asset('question_option_image-1626070025-1890366.jpg')}}") no-repeat scroll top left / cover;
    }

    .bannerWrap:before {
        position: absolute;
        content: "";
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background: rgba(0, 0, 0, 0.3);
        background: linear-gradient(0deg, rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.2));
    }

    .bannerWrap .bannerInner {
        position: relative;
        z-index: 1;
        height: 420px;
        min-height: 350px;
        display: flex;
        align-items: center;
    }

    .bannerWrap .bannerInner .bannerContent {
        text-align: center;

    }

    .bannerWrap .bannerInner .bannerContent .bannerTitle {
        color: #fff;
        font-size: 44px;
        text-align: center;
        margin-bottom: 30px;
        text-transform: capitalize;
    }

    .bannerWrap .bannerInner .bannerContent .breadcrumb {
        background-color: transparent;
        justify-content: center;
    }

    .bannerWrap .bannerInner .bannerContent .breadcrumb li {
        margin-right: 55px;
    }

    .bannerWrap .bannerInner .bannerContent .breadcrumb li a:before {
        position: absolute;
        right: -35px;
        content: "\f054";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        font-size: 16px;
        top: 50%;
        transform: translateY(-50%);
    }

    .bannerWrap .bannerInner .bannerContent .breadcrumb li a {
        position: relative;
        color: #fff;
        font-size: 20px;
        text-transform: uppercase;
        text-decoration: none;
    }

    .bannerWrap .bannerInner .bannerContent .breadcrumb li:last-child {
        margin-right: 0;
    }

    .bannerWrap .bannerInner .bannerContent .breadcrumb li:last-child a {
        pointer-events: none;
    }

    .bannerWrap .bannerInner .bannerContent .breadcrumb li:last-child a:before {
        display: none;
    }

    .topLeft {
        position: absolute;
        top: 0;
        left: 0;
        overflow: hidden;
        width: 100%;
        height: 100%;
        z-index: 1;
    }

    .topLeft .img1 {
        position: absolute;
        top: -340px;
        left: -120px;
    }

    .topLeft .img2 {
        position: absolute;
        top: -190px;
        left: -190px;
        max-width: 500px;
    }

    .bottomRight {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 1;
    }

    .bottomRight .img1 {
        position: absolute;
        bottom: 0;
        right: -390px;
    }

    .bottomRight .img2 {
        position: absolute;
        bottom: -230px;
        right: -400px;
    }


    .gotop {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 10;
    }

    .gotop a {
        width: 50px;
        height: 50px;
        background: #CE367F;
        z-index: 1;
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -webkit-box-align: center;
        -ms-flex-align: center;
        align-items: center;
        -webkit-box-pack: center;
        -ms-flex-pack: center;
        justify-content: center;
        color: #fff;
        font-size: 30px;
    }

    /*  ==========================       bannerWrap       =====================  */
    .carousel-cap .h1,
    .carousel-cap h1 {
        margin-bottom: 40px;
    }

    .carousel-cap h6 {
        margin-bottom: 30px;
    }

    .footerContactBox {
        align-items: center;
        background-color: #f5d6e5;
        height: 120px;
        border-radius: 10px;
        margin-top: -110px;
        color: #000000;
    }

    .input-group input {
        height: 60px;
        border-radius: 10px;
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

    header .carousel-cap {
        bottom: 50% !important;
        transform: translateY(50%);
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
        background: url("{{asset('frontend/image/comments.png')}}") no-repeat scroll center center / 35px auto;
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

    .ourClientSliderWrap .sliderItem .sliderText {
        max-width: 750px;
        width: 100%;
        margin: 0 auto;
    }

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
        background: url("{{asset('frontend/image/left_arrow.png')}}") no-repeat scroll center center / 60px auto;
    }

    .ourClientSliderWrap .clientTextSlider .slick-next {
        right: -50px;
        background: url("{{asset('frontend/image/right_arrow.png')}}") no-repeat scroll center center / 60px auto;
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
        background: url("{{asset('frontend/image/left_arrow.png')}}") no-repeat scroll center center / 60px auto;
        transition: all 0.5s;
    }

    .SurveyResultSliderWrap .SurveyResultSlider .slick-next {
        right: 50px;
        background: url("{{asset('frontend/image/right_arrow.png')}}") no-repeat scroll center center / 60px auto;
        transition: all 0.5s;
    }

    .SurveyResultSliderWrap .SurveyResultSlider .slick-prev:hover {
        background: url("{{asset('frontend/image/left_arrow-hover.png')}}") no-repeat scroll center center / 60px auto;
        transition: all 0.5s;
    }

    .SurveyResultSliderWrap .SurveyResultSlider .slick-next:hover {
        background: url("{{asset('frontend/image/right_arrow-hover.png')}}") no-repeat scroll center center / 60px auto;
        transition: all 0.5s;
    }

    .SurveyResultSliderWrap .sliderItem {
        border-radius: 8px;
        overflow: hidden;
        /* box-shadow: 0px 0px 50px 0px rgba(0, 0, 0, 0.3); */
        margin: 50px 0;
        padding-bottom: 20px;
    }

    .sliderText p {
        font-size: 16px;
    }

    .sliderText h5 {
        font-size: 14px;
        color: #CE367F;
        text-transform: capitalize;
    }

    .surveydetails_coin {
        font-weight: 600;
        font-size: 30px;
        color: #CE367F;
        padding-left: 40px;
        background: url("{{asset('frontend/image/coin.png')}}") no-repeat scroll left center / 25px auto;
    }

    .rightText {
        font-weight: 700;
        font-size: 18px;
        color: #CE367F;
        padding-left: 20px;
        background: url("{{asset('frontend/image/coin.png')}}") no-repeat scroll left center / 15px auto;
    }

    .carousel-item {
        height: 500px;
        min-height: 500px;
        background: no-repeat center center scroll;
        -webkit-background-size: cover;
        -moz-background-size: cover;
        -o-background-size: cover;
        background-size: cover
    }

    .bannerTitle {
        font-size: 32px;
        line-height: 44px;

        font-weight: 700;
    }

    .navbar-dark .navbar-brand {
        /*font-family: 'Source Serif Pro', serif*/
    }

    .navbar-nav .nav-link {
        /*font-family: 'Source Serif Pro', serif*/
    }

    .display-4 {
        /*font-family: 'Source Serif Pro', serif*/
    }

    .lead {
        /*font-family: 'Source Serif Pro', serif*/
    }

    /* .navbar.scrolled {
    background: rgb(34, 31, 31);
    transition: background 500ms
  } */

    .font-weight-light {
        /*font-family: 'Source Serif Pro', serif*/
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
        width: 50%;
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

    /* .carousel .carousel-indicators {
        bottom: -40px;
    } */
    .carousel .carousel-indicators {
        bottom: 0;
    }

    .carousel-indicators li,
    .carousel-indicators li.active {
        width: 10px;
        height: 10px;
        margin: 1px 3px;
        border-radius: 50%;
    }

    .carousel-indicators li {
        background: #ffc107;
        border-color: transparent;
        box-shadow: inset 0 2px 1px rgba(0, 0, 0, 0.2);
    }

    .carousel-indicators li.active {
        background: #CE367F;
        box-shadow: inset 0 2px 1px rgba(0, 0, 0, 0.2);
    }


    .footer {
        background: #332D5E;
        color: white;
        position: relative;
        z-index: 2;
    }

    .links ul {
        list-style-type: none;
    }

    .links li a {
        color: #fff;
        transition: all .5s;
        position: relative;
    }

    .links li a:before {
        position: absolute;
        content: "";
        width: 3px;
        height: 1px;
        background: #fff;
        transition: all .5s;
        top: 50%;
        left: 5px;
        opacity: 0;
    }

    .links li a:hover {
        text-decoration: none;
        color: #fff;
        padding-left: 10px;
    }

    .links li a:hover:before {
        left: 0;
        opacity: 1;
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

    /* New Css Footer */
    .ftr-col-1{
        width: 40%;
        float:left;
    }
    .ftr-col-2,
    .ftr-col-3,
    .ftr-col-4{
        width: 20%;
        float:left;
        padding-left:50px;
    }
    .about-company p{
        max-width:350px;
        width: 100%;
    }

    @media (max-width: 991px){
        .ftr-col-2,
        .ftr-col-3,
        .ftr-col-4 {
            padding-left: 30px;
        }
        .about-company p {
            padding-right: 20px;
        }
    }
    @media (max-width: 767px){
        .ftr-col-2,
        .ftr-col-3,
        .ftr-col-4 {
            width: 100%;
            padding-left: 0;
        }
        .ftr-col-1 {
            width: 100%;
            float: left;
        }
        .about-company p {
            padding-right: 0;
            max-width: 100%;
            margin-bottom: 20px !important;
        }
        .links {
            margin-bottom: 10px !important;
        }
        .links h4 {
            margin-bottom: 10px !important;
        }
        .footerContactBox{
            margin-bottom:0 !important;
        }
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

    .teamWrap table.table.borderless.float-right tr:first-child td {
        padding-left: 40px;
        padding-top: 40px;
    }

    .teamWrap table.table.borderless.float-right tr td {
        padding-left: 30px;
    }

    @media (max-width: 1024px) {
        .rewardsContent {
            padding: 50px 10px;
        }

        .rewardsBodyContent {
            padding: 30px 30px 0;
        }

        .rewardsContent .rewardsInfo {
            padding-bottom: 20px;
        }

        .rewardsBodyContent .reBodyTop .collectReward span {
            display: block;
            float: none !important;
            margin-top: 30px;
        }

        .rewardsBodyContent .reBodyTop .collectReward {
            font-size: 24px;
        }

        .rewardItemWrap .rewardItem p {
            padding: 0 10px;
            font-size: 18px;
        }

        .progileInfo {
            padding: 20px;
        }

        .progileInfo .profileImg .imgBox {
            width: 200px;
            height: 200px;
        }

        .profileMainContent {
            padding: 50px 20px 0;
        }

        .profileBodyContent {
            padding-left: 0;
        }

        .historyTabContent .userTabInfo .infoTab {
            padding: 30px 40px;
        }

        .historyInfoContent .tab-content {
            padding: 40px;
        }

        .historyInfoContent .tab-content .formInfo {
            margin-bottom: 50px;
            padding-right: 0;
            display: block !important;
        }

        .historyInfoContent .tab-content .formInfo .inputLabel {
            margin-right: 0;
            margin-bottom: 15px;
        }
    }

    @media (max-width: 991px) {
        .progileInfo .profileImg .imgBox {
            width: 160px;
            height: 160px;
        }
    }

    @media (max-height: 320px) {
        #navLinks ul.navbar-nav.ml-auto {
            max-height: 230px;
            overflow-x: hidden;
            overflow-y: scroll;
            padding-bottom: 30px;
        }
    }

    @media (max-width: 767px) {
        .surCatSingleItem .sliderItem .tendingSliderImg {
            width: 100%;
        }
        .bannerWrap .bannerInner .bannerContent .bannerTitle {
            font-size: 32px;
            margin-bottom: 75px;
        }
        #SurveyCategoryWrap .container.text-center.ourFeatures.secMarginBottom {
            margin-bottom: 20px !important;
        }
        .SurveyApp .SurveyCategoryWrap {
            padding: 30px 0 30px !important;
        }
        .profileMainContent {
            padding: 50px 0px 80px;
        }

        .progileInfo {
            padding: 30px;
        }

        .profileBodyContent {
            padding-left: 0;
            margin-top: 30px;
        }

        .historyTabContent .userTabInfo .infoTab {
            margin-bottom: 30px;
        }

        .rewardsContent {
            padding: 30px 10px;
        }

        .historyTabContent .userTabInfo .infoTab {
            padding: 15px 15px 5px;
        }

        .historyTabContent .userTabInfo .infoTab .nav .nav-item {
            -webkit-box-flex: 0;
            -ms-flex: 0 0 20%;
            flex: 0 0 20%;
            max-width: 20%;
        }

        .historyTabContent .userTabInfo .infoTab .nav .nav-item .nav-link {
            margin: 10px 0 20px;
            font-size: 14px;
        }

        .historyTabContent .userTabInfo .infoTab .nav .nav-item .nav-link .item .icon {
            width: 50px;
            height: 50px;
        }

        .historyInfoContent .tab-content {
            padding: 20px;
        }

        .historyInfoContent .tab-content .formInfo {
            margin-bottom: 20px;
        }

        .historyInfoContent .tab-content .formInfo .inputLabel {
            margin-right: 0;
            margin-bottom: 5px;
            width: 100%;
        }

        .historyInfoContent .tab-content .formInfo .userInput {
            padding: 15px;
        }

        .historyInfoContent .tab-content .formInfo .inputLabel {
            margin-right: 0;
            margin-bottom: 15px;
        }

        .footerContactBox {
            height: auto;
            margin: -110px 0 50px;
            padding: 20px 0;
        }

        .teamWrap table.table.borderless.float-right tr td {
            display: block;
            margin-bottom: 5px;
        }

        .teamWrap {
            margin-bottom: 50px;
        }

        button.btn {
            margin-bottom: 40px;
        }

        .input-group-append {
            margin-left: 15px;
            display: block;
            padding-top: 20px;
            text-align: right;
            width: 100%;
        }

        .input-group input {
            height: 50px;
        }

        .input-group-append .btn {
            height: 45px;
            margin-bottom: 0;
            font-size: 14px;
            padding: 0 15px;
        }

        .input-group input {
            width: 100%;
            border-radius: 10px ! important;
        }

        .footerContactBox .text-right {
            text-align: left !important;
            margin-bottom: 20px;
        }

        .footerContactBox p {
            margin-bottom: 20px;
        }

        .about-company p {
            margin-bottom: 40px;
        }

        .links {
            margin-bottom: 30px;
        }

        .links br {
            display: none;
        }

        .links h4 {
            margin-bottom: 25px;
        }

        .links ul li {
            margin-bottom: 10px;
        }

        .copyright p {
            flex-direction: column-reverse;
            display: flex;
            padding: 30px 0 0;
            text-align: center;
        }

        .copyright p span.float-right {
            float: none !important;
            text-align: center;
            display: block;
            padding-bottom: 20px;
        }

        .footer {
            padding-bottom: 0 !important;
        }

        .carousel-item:before {
            position: absolute;
            content: "";
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }

        .carousel-cap {
            left: 30px;
        }

        .carousel-control-next,
        .carousel-control-prev {
            display: none;
        }

        br {
            display: none;
        }

        .col-sm-6 {
            height: auto !important;
        }

        .h3,
        h3 {
            font-size: 20px;
            padding: 10px 0;
        }

        .carousel-cap .h1,
        .carousel-cap h1 {
            font-size: 28px;
            line-height: 40px;
            margin-bottom: 30px;
            color: #fff !important;
        }

        .carousel-cap h6 {
            margin-bottom: 30px;
        }

        .footerContactBox p br {
            display: block;
        }

    }


    .btn-survey-page {
        background: #F8F8FA;
        color: #000000;
        font-size: 21px;
        padding-left: 20px;
        padding-right: 20px;
    }

    .btn-survey-page:hover {
        background: #CE367F;
    }

    .surveyquestion_option {
        background-color: #faeaf3;
        color: #000000;
        width: 300px;
        padding: 20px;
        margin: 20px;
    }

    .surveyquestion_option:hover {
        background-color: #f5d6e8;
        color: #CE367F;
    }

    .userInputnotification {}

    /*menus headers*/
    .nav-lin {
        padding: 8px;
    }

    .menus_itm li a {
        color: #ffffff;
        text-decoration: none;
    }

    .menus_itm_highlight {
        color: #CE367F;
    }

    /*=============================================================================
                                      custom
  =============================================================================*/


    .surveyCatagory.secMarginBottom {
        margin-bottom: 0px;
        padding: 60px 0 40px;
        background: #fff;
    }

    .mostTrendingWrap {
        padding: 60px 0 20px;
    }

    .teastemonialWrap {
        background: #fff;
        padding: 50px 0 30px;
    }

    .surveyNwesSliderWrap {
        background: #fff;
        padding: 50px 0 20px;
    }

    .clientLogoWrap {
        padding: 50px 0;
    }

    .aboutPageTopImgWrap {
        padding-bottom: 60px;
    }

    .abtTopContent {
        padding-top: 60px;
    }

    .abtTopPara {
        color: #FFB925;
    }

    .abtTitle {
        margin-bottom: 25px;
    }

    .abtPara {
        max-width: 420px;
        width: 100%;
        margin-bottom: 45px;
    }

    .num1SurSite {
        border-left: 10px solid #CE367F;
        background-color: #ffffff;
        padding: 20px 20px 20px 50px;
        position: relative;
    }

    .num1SurSite .comma {
        position: absolute;
        top: -20px;
        right: 25px;
    }

    .num1SurSite h4 {
        color: #5C5974;
        font-size: 36px;
        font-weight: 700;
        line-height: 48px;
    }

    .ourStrategyWrap {
        padding: 60px 0;
    }

    .ourMissionWrap {
        background: #fff;
    }

    .ourStrategyContent {}

    .ourStrategyContent .mst {
        margin-bottom: 20px;
    }

    .ourStrategyContent .ourStrategyPara {
        margin-bottom: 35px;
    }

    .ourStrategyContent .ourStrategyProgressWrap {}

    .ourStrategyContent .progressItem {}

    .picsaveBtn {
        margin-bottom: 30px;
    }

    .picsaveBtn .btn {
        background-color: #CE367F;
        color: #ffffff;
        height: 35px;
    }

    .updateBtn {
        padding-top: 30px;
    }

    .updateBtn .btn {
        background-color: #CE367F;
        border: 2px solid #CE367F;
        color: #ffffff;
        height: 45px;
        padding: 0 25px;
        transition: all 0.5s;
    }

    .updateBtn .btn:hover {
        background: transparent;
        color: #CE367F;
    }

    .viewBtn {
        position: absolute;
        top: 50%;
        right: 30px;
        transform: translateY(-50%);
    }

    .viewBtn .btn {
        background-color: #CE367F;
        border: 2px solid #CE367F;
        color: #ffffff;
        transition: all 0.5s;
    }

    .viewBtn .btn:hover {
        background-color: transparent;
        color: #CE367F;
    }

    .signInBody {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
        width: 100%;
    }

    .signInBody .loginBtn {
        background-color: #ffb925;
        font-weight: 600;
        color: #ce367f;
        height: 60px;
        border-radius: 12px;
        font-family: 'Yantramanav', sans-serif;
        transition: all 0.5s;
        outline: none;
        box-shadow: none;
        border: none;
    }

    .signInBody .loginBtn:hover {
        box-shadow: 0px 15px 20px 0px rgb(113 11 60 / 0.3);
        transform: translateY(-3px);
    }

    .donThave {
        color: #F89EC9;
    }

    .donThave a {
        color: #fff;
        display: inline-block;
        position: relative;
    }

    .donThave a:before {
        position: absolute;
        content: "";
        bottom: 0;
        right: 0;
        width: 0;
        height: 1px;
        transition: all 0.5s;
        opacity: 0;
        background: #fff;
    }

    .donThave a:hover:before {
        opacity: 1;
        width: 100%;
        right: auto;
        left: 0;
    }

    .loginImg {
        background: #fff;
        border-radius: 12px 0 0 12px;
        padding: 50px;
        display: flex;
        align-items: center;
    }

    .loginTitle {
        font-weight: 500;
        font-family: 'Yantramanav', sans-serif;
        color: #5C5974;
        font-size: 30px;
    }

    .loginSubTitle {
        font-weight: 500;
        font-family: 'Yantramanav', sans-serif;
        color: #5C5974;
        font-size: 20px;
    }

    .loginFormContent {
        background-color: #CE367F;
        border-radius: 0 12px 12px 0;
    }

    .loginImg .mainContent .img {
        max-width: 400px;
        width: 100%;
        margin: 0 auto;
    }

    .signUpForm {
        max-height: 450px;
        overflow-y: scroll;
        overflow-x: hidden;
        padding: 10px 0 0px;
        margin-bottom: 20px;
        position: relative;
        -ms-scroll-chaining: none;
        overscroll-behavior: contain;
    }


    .signUpForm::-webkit-scrollbar-track {
        box-shadow: none;
        -webkit-box-shadow: none;
        background-color: transparent;
    }

    .signUpForm::-webkit-scrollbar {
        width: 10px;
        background-color: transparent;
    }

    .signUpForm::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background-color: #FFF;
        background-image: -webkit-gradient(linear, 40% 10%, 75% 84%, from(#ff97c9), to(#ff97c9), color-stop(0.6, #ff97c9));
    }

    .close {
        position: absolute;
        top: 20px;
        right: 40px;
        transition: all 0.5s;
    }

    .close a {
        color: #CE367F;
    }

    .questionAnswerStore {
        background: #fff;
        border-radius: 12px;
    }

    .topSecSurv {
        /* padding: 30px 50px 20px;  */
        position: relative;
        z-index: 2;
    }

    .topSecSurv .sliderText {
        border-bottom: 3px solid #eee;
        margin-bottom: 50px;
    }

    .topSecSurv .rightText {
        padding-left: 30px;
    }

    .topSecSurv .sliderText h5 {
        font-size: 20px;
    }

    .topSecSurv .sliderText h3 {
        font-size: 24px;
        font-family: 'Yantramanav', sans-serif;
        font-weight: 400;
    }

    .topSecSurv .sliderText p {
        margin-bottom: 30px;
        text-align: justify;
    }

    .topSecSurv .sliderText p span {}

    .questionAnswerStore .form-horizontal {
        padding: 60px 80px;
    }

    .questionAnswerBody {
        height: 600px;
        overflow-x: hidden;
        overflow-y: scroll;
        padding: 30px 30px 50px;
        -ms-scroll-chaining: none;
        overscroll-behavior: contain;
    }

    .questionAnswerBody::-webkit-scrollbar-track {
        box-shadow: none;
        -webkit-box-shadow: none;
        background-color: transparent;
    }

    .questionAnswerBody::-webkit-scrollbar {
        width: 5px;
        background-color: transparent;
    }

    .questionAnswerBody::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background-color: #FFF;
        background-image: -webkit-gradient(linear, 40% 10%, 75% 84%, from(#fff), to(#fff), color-stop(0.6, #ff97c9));
    }

    .questionMainBody {}

    .historyInfoContent .sliderItem img {
        margin-bottom: 10px;
    }

    .submitBtnWrap {
        padding-top: 50px;
        position: relative;
        z-index: 1;
    }

    .overLayFullBody {
        position: fixed;
        width: 100%;
        height: 100%;
        background: rgb(0 0 0 / 60%);
        top: 0;
        left: 0;
        z-index: 1111;
    }

    .submitBtnWrap .btn {
        justify-content: center;
        color: #CE367F;
        background: #fff;
        width: 150px;
        padding: 0 20px;
        transition: all 0.5s;
        height: 60px;
        line-height: 60px;
        display: flex;
        border-radius: 8px;
        border: 2px solid #CE367F;
    }

    .submitBtnWrap .btn:hover {
        transform: translateY(-5px);
        /* box-shadow: 0px 5px 30px rgb(206 54 127 / 0.5); */
        background-color: #CE367F;
        color: #ffffff;
    }

    .questionMainBody .questionSingleItem {
        margin-bottom: 50px;
    }

    .questionMainBody .questionSingleItem .questionCount {}

    .questionMainBody .questionSingleItem .questionCount h5 {
        font-size: 16px;
    }

    .questionMainBody .questionSingleItem .questionTitle {
        font-size: 22px;
        margin-bottom: 30px;
        color: #3d3a56;
    }

    .questionMainBody .questionSingleItem .surveyquestion_option {
        background: transparent;
        width: fit-content;
        padding: 0;
        margin: 0 0 25px;
        display: flex;
        align-items: center;
        font-size: 18px;
        width: 100%;
    }

    .questionMainBody .questionSingleItem .surveyquestion_option input[type="radio"] {
        width: 15px;
        height: 15px;
        outline: none;
        box-shadow: none;
    }

    .questionMainBody .questionSingleItem .surveyquestion_option label {
        margin: 0 0 0 10px;
        display: inline-block;
        cursor: pointer;
    }


    .overlayWrap {
        position: -webkit-sticky;
        position: sticky;
        top: calc(50vh - 220px);
        z-index: 1;
    }


    .overlayWrap:before {
        position: absolute;
        content: "";
        top: -300px;
        width: 100%;
        height: 170px;
        background-image: -webkit-gradient(linear, left top, left bottom, from(#fff), color-stop(#fff), color-stop(#fff), to(transparent));
        background-image: -webkit-linear-gradient(#fff, #fff, #fff, transparent);
        background-image: -o-linear-gradient(#fff, #fff, #fff, transparent);
        background-image: linear-gradient(#fff, #fff, #fff, transparent);
        z-index: 1;
    }

    .overlayWrap:after {
        position: absolute;
        content: "";
        bottom: calc(-50vh + 100px);
        width: 100%;
        height: 200px;
        background-image: -webkit-gradient(linear, left top, left bottom, from(transparent), color-stop(#fff), color-stop(#fff), to(#fff));
        background-image: -webkit-linear-gradient(transparent, #fff, #fff, #fff);
        background-image: -o-linear-gradient(transparent, #fff, #fff, #fff);
        background-image: linear-gradient(transparent, #fff, #fff, #fff);
        z-index: 1;
    }

    .okBtn .btn {
        background: #CE367F;
        color: #fff;
        box-shadow: none;
    }

    .questionAnswerStoreWrap {
        background: #fff;
        padding: 100px 0;
    }

    html.auto-scroll .question-row.overlay {
        opacity: 0.2;
        box-shadow: none;
        transform: scale(1);
    }

    html.auto-scroll .question-row {
        margin: 50px 0;
        padding: 60px 30px 40px;
        box-shadow: 0px 10px 100px 0px rgb(0 0 0 / 0.2);
        border-radius: 20px;
        transform: scale(1.05);
        transition: all 0.5s;
    }

    .TOdoAppPage .bannerWrap .bannerInner {
        height: 250px;
        min-height: 250px;
        padding-top: 33px;
    }

    .questionAnswerStoreWrap .container {
        max-width: 930px;
    }

    .questionAnswerStoreWrap input[type=checkbox],
    .questionAnswerStoreWrap input[type=radio] {
        display: none;
    }

    .questionAnswerStoreWrap label {
        position: relative;
        padding-left: 35px;
        margin-bottom: 15px;
        width: 100%;
    }

    .questionAnswerStoreWrap .checkbox-button-label .checkbox-button-display {
        display: none;
    }

    .questionAnswerStoreWrap input[type=checkbox]+label:before,
    .questionAnswerStoreWrap input[type=radio]+label:before {
        position: absolute;
        content: "";
        top: 50%;
        transform: translateY(-50%);
        left: 0;
        width: 20px;
        height: 20px;
        border: 1px solid #333;
        border-radius: 50%;
        text-align: center;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        line-height: 20px;
    }

    .questionAnswerStoreWrap input[type=radio]:checked+label:before {
        /* background: url("














    {{asset('frontend/image/checked.png')}}               ") no-repeat scroll center center / 18px auto; */
        border: 6px solid #ce367f;
    }

    .questionAnswerStoreWrap input[type=checkbox]+label:before {
        border-radius: 5px;
        top: 3px;
        transform: translateY(0);
    }

    .questionAnswerStoreWrap input[type=checkbox]:checked+label:before {
        content: "✓";
        background: #ce367f;
        border-color: #ce367f;
    }

    .questionAnswerStoreWrap .survey-submit-actions.center-text.clearfix {
        margin: 100px 0 0 !important;
    }

    .questionAnswerStoreWrap .survey-submit-actions.clearfix .btn {
        justify-content: center;
        color: #CE367F;
        background: #fff;
        width: 150px;
        padding: 0 20px;
        transition: all 0.5s;
        height: 60px;
        line-height: 60px;
        display: flex;
        border-radius: 8px;
        border: 2px solid #CE367F;
        box-shadow: none;
        margin: 0 auto;
    }

    .questionAnswerStoreWrap .survey-submit-actions.clearfix .btn:hover {
        transform: translateY(-5px);
        background-color: #CE367F;
        color: #ffffff;
    }

    .questionAnswerStoreWrap .question-row .ok-button {
        background-color: #CE367F;
        border: none;
        color: #fff;
        box-shadow: none;
        margin: 20px 0 0;
        min-height: inherit;
        font-size: 14px;
        padding: 5px 20px;
        min-width: auto;
        line-height: initial;
        border-radius: 5px;
        outline: none;
    }

    .questionAnswerStoreWrap .survey-page {
        font-size: 18px;
        font-weight: 100;
        color: #5a5863;
        margin-bottom: 15px;
        font-family: 'Yantramanav', sans-serif
    }

    .questionAnswerStoreWrap .survey-page h4,
    .questionAnswerStoreWrap .survey-page .h4 {
        font-size: 16px;
        font-weight: 400;
        color: #5a5863;
        margin-bottom: 15px;
        font-family: 'Yantramanav', sans-serif
    }

    .topSecSurv .sliderText p {
        font-weight: 400;
    }

    .questionAnswerStoreWrap label {
        cursor: pointer;
        font-weight: 300;
    }

    .checkBoxWrap {
        border: 1px solid #eee;
        background: #fff;
        border-radius: 20px;
        margin: 0 -25px;
        margin-top: 50px;
    }

    .checkBoxWrap .checkboxItem label:before {
        top: 0;
    }

    .checkboxBody {
        padding: 20px 20px 5px;
    }

    .checkboxHeader {
        padding: 20px 20px 5px;
        background: #eee;
        border-radius: 20px 20px 0 0;
    }

    .checkBoxWrap .checkboxHeader .checkboxItem label {
        color: #000;
    }

    .radio-button-label-text,
    .checkbox-button-label-text {
        font-weight: 300;
        font-size: 16px;
    }

    .questionAnswerHTML .bannerWrap .bannerInner {
        height: 180px;
        min-height: 180px;
    }

    .todoWrap {
        padding: 80px 0 50px;
    }

    .todoSingleItem {
        margin-bottom: 0px;
    }

    .todoSingleItem h3 {
        font-size: 26px;
        font-weight: 500;
        /* font-family: 'Cuprum', sans-serif; */
        margin: 0 0 15px;
        color: #CE367F;
        text-transform: uppercase;
    }

    .todoSingleItem h4 {
        font-size: 22px;
        font-weight: 500;
        /* font-family: 'Cuprum', sans-serif; */
        margin: 0 0 15px;
        color: #3c4858;
    }

    .todoSingleItem p {
        font-size: 16px;
        font-weight: 400;
        color: #3c4858;
        /* font-family: 'Yantramanav', sans-serif; */
        margin: 0 0 30px;
        line-height: 28px;
    }

    .newsDetailsMainConten .newsDetailsTitle {
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .newsDetailsMainConten .newsDetailsTitle .newsDate {
        font-size: 16px;
    }

    .newsDetailsMainConten .newsDetailsTitle .newsDate i {
        color: #a8a8a8;
        margin-right: 5px;
    }

    .newsDetailsMainConten .newsDetailsPara {
        text-align: justify;
    }

    .newsDetailsMainConten .WantToShareYourOpinion {
        background-color: #ffae00;
        border: 2px solid #FFB925;
        color: #000000;
        padding: 20px 30px;
        width: 350px;
        transition: all 0.5s;
        box-shadow: none;
    }

    .newsDetailsMainConten .WantToShareYourOpinion:hover {
        box-shadow: 0px 20px 50px 0px rgb(255 174 0 / 30%);
        transform: translateY(-2px);
    }

    .newwssPageTop {}

    .newwssPageTop .secMarginBottom {
        margin-bottom: 50px;
    }

    .newwssPageTop .secMarginBottom .nTopBody {
        padding: 35px 20px 20px;
    }

    .newwssPageTop .secMarginBottom .nTopBody h5 {
        text-transform: capitalize;
    }

    .newwssPageTop .secMarginBottom .nTopBody h1 {
        color: #CE367F;
        font-size: 30px;
    }

    .todoSingleItem .pageTile {
        font-size: 44px;
        text-align: center;
        /* margin-bottom: 30px; */
        color: #CE367F;
        font-weight: 600;

        /* font-size: 60px;
    line-height: 72px;
    color: #CE367F; */

        font-family: 'Yantramanav', sans-serif;
    }

    .errorPageWrap {
        background: #fff;
        height: 100vh;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .errorPageWrap .mainBodyContent {}

    .errorPageWrap .mainBodyContent .errorImg {
        max-width: 600px;
        width: 100%;
        margin: 0 auto 20px;
    }

    .errorPageWrap .mainBodyContent .errorImg img {}

    .errorPageWrap .mainBodyContent p {
        margin-bottom: 25px;
    }

    .errorPageWrap .mainBodyContent p a {
        color: #999;
        font-size: 20px;
        text-decoration: none;
        margin-bottom: 20px;
        display: inline-block;
    }

    .errorPageWrap .mainBodyContent p a.goBack {
        width: 150px;
        color: #fff;
        font-size: 16px;
        height: 54px;
        line-height: 54px;
        padding: 0;
        border-radius: 27px;
        background: #CE367F !important;
        border: none !important;
        transition: all 0.5s;
        box-shadow: none !important;
    }

    .errorPageWrap .mainBodyContent p a.goBack:hover {
        box-shadow: 0px 15px 50px 0px rgb(154 19 84 / 0.4) !important;
    }

    .alert a.close {
        top: 50%;
        transform: translateY(-50%);
        right: 20px;
    }

    .note {
        font-size: 20px;
    }

    #pills-history .historyInfoContent .tab-content,
    #pills-rewards .historyInfoContent .tab-content {
        height: 639px;
        overflow-x: hidden;
        overflow-y: scroll;
        position: relative;
        -ms-scroll-chaining: none;
        overscroll-behavior: contain;
    }


    .historyInfoContent .tab-content::-webkit-scrollbar-track {
        box-shadow: none;
        -webkit-box-shadow: none;
        background-color: transparent;
    }

    .historyInfoContent .tab-content::-webkit-scrollbar {
        width: 10px;
        background-color: transparent;
    }

    .historyInfoContent .tab-content::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background-color: #FFF;
        background-image: -webkit-gradient(linear, 40% 10%, 75% 84%, from(#ff97c9), to(#ff97c9), color-stop(0.6, #ff97c9));
    }

    #pills-history .historyInfoContent:before,
    #pills-rewards .historyInfoContent:before {
        position: absolute;
        content: "";
        width: 100%;
        height: 30px;
        top: 0;
        left: 0;
        background: #fff;
        z-index: 1;
        border-radius: 15px 15px 0 0;
    }

    #pills-history .historyInfoContent:after,
    #pills-rewards .historyInfoContent:after {
        position: absolute;
        content: "";
        width: 100%;
        height: 30px;
        bottom: 0;
        left: 0;
        background: #fff;
        z-index: 1;
        border-radius: 0 0 15px 15px;
    }


    .rewardsContent .rewardsBodyContent {
        overflow-x: hidden;
        overflow-y: scroll;
        height: 691px;
        position: relative;
        -ms-scroll-chaining: none;
        overscroll-behavior: contain;
    }

    .rewardsContent .rewardsBodyContent::-webkit-scrollbar-track {
        box-shadow: none;
        -webkit-box-shadow: none;
        background-color: transparent;
    }

    .rewardsContent .rewardsBodyContent::-webkit-scrollbar {
        width: 10px;
        background-color: transparent;
    }

    .rewardsContent .rewardsBodyContent::-webkit-scrollbar-thumb {
        border-radius: 10px;
        background-color: #FFF;
        background-image: -webkit-gradient(linear, 40% 10%, 75% 84%, from(#ff97c9), to(#ff97c9), color-stop(0.6, #ff97c9));
    }

    .rewardsOuter {
        position: relative;
        overflow: hidden;
        border-radius: 15px;
    }


    .rewardsOuter:before {
        position: absolute;
        content: "";
        width: 100%;
        height: 30px;
        top: 0;
        left: 0;
        background: #fff;
        z-index: 1;
        border-radius: 15px 15px 0 0;
    }

    .rewardsOuter:after {
        position: absolute;
        content: "";
        width: 100%;
        height: 30px;
        bottom: 0;
        left: 0;
        background: #fff;
        z-index: 1;
        border-radius: 0 0 15px 15px;
    }

    span.sItem {
        display: block;
    }

    span.sItem span {
        display: inline-block;
    }

    span.sItem span:nth-child(1) {
        width: 150px;
        text-align: right;
    }

    span.sItem span:nth-child(2) {
        width: 20px;
    }

    span.sItem span:nth-child(3) {
        width: 70px;
        text-align: left;
    }

    .SurveyApp .SurveyCategoryWrap {
        padding: 50px 0 50px;
    }

    #SurveyCategoryWrap .container.text-center.ourFeatures.secMarginBottom {
        margin-bottom: 50px;
    }

    .surImg {
        overflow: hidden;
        border-radius: 10px;
        position: relative;
        margin-bottom: 10px;
        height: 250px;
    }

    .surImg img {
        height: 100%;
        width: 100%;
    }

    .surImg .comIcon {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgb(0 0 0 / 0.7);
        align-items: center;
        justify-content: center;
        display: none;
    }

    .surCatSingleItem.complete .surImg .comIcon {
        display: flex;
    }

    .surImg .comIcon .comIconInner {
        text-align: center;
        color: #36ce95;
        padding: 20px;
        font-size: 18px;
    }

    .surImg .comIcon .comIconInner i {
        font-size: 28px;
    }

    .surImg .comIcon .comIconInner p {}

    .modal-content button.close {
        z-index: 1;
        outline: none;
        box-shadow: none;
    }

    .signUpTab {}

    .signUpTab nav {}

    .signUpTab nav .nav {
        justify-content: center;
        border: none;
        margin-bottom: 20px;
    }

    .signUpTab nav .nav .nav-link {
        border-radius: 10px;
        margin: 0 10px;
        padding: 10px 40px;
        border: none;
        color: #ce367f;
        font-weight: 700;
        font-family: 'Yantramanav', sans-serif;
        background: #fff;
        transition: all 0.5s;
    }

    .signUpTab nav .nav .nav-link.active {
        background: #ffb925;
    }

    .loginForm .form-control+span.fa.fa-eye.toggle-password {
        cursor: pointer;
    }

    .loginForm .form-control[type="text"]+span.fa.fa-eye.toggle-password:before {
        content: "\f070";
    }

    .menus_itm li.dropdown .dropdown-menu {
        top: 50px;
        left: -300px;
        padding: 0;
        background: #f7f8fa;
        box-shadow: 0 -2px 19px 0 rgb(51 62 72 / 10%), 0 12px 19px 0 rgb(51 62 72 / 30%);
    }

    .menus_itm li.dropdown .dropdown-menu:before {
        position: absolute;
        content: '';
        top: -10px;
        left: 330px;
        width: 0;
        height: 0;
        border-bottom: 10px solid #fff;
        border-right: 10px solid transparent;
        border-left: 10px solid transparent;
    }

    .menus_itm li.dropdown .dropdown-toggle {
        text-transform: uppercase;
        color: #fff;
    }

    .menuItemInner ul li a {
        color: #333;
    }

    .megaMenuItem {
        width: 300px;
        padding: 30px;
    }

    .megaMenuItem:nth-child(1) {
        background: #fff;
    }

    .menuItemInner {
        display: flex;
    }

    .menuItemInner .mTitle {
        margin: 0 20px;
    }

    .menuItemInner p small {
        border-bottom: 1px solid #d0d2d3;
        display: block;
        font-size: 12px;
        color: #333e48;
        margin-bottom: 30px;
    }


    .menuItemInner ul li a {
        padding: 15px 20px;
        display: inline-block;
        transition: all 0.5s;
        font-weight: 600;
    }

    .menuItemInner ul li a:hover {
        background: #edeeee;
    }

    .menuItemInner ul li a h5 {
        font-size: 16px;
        color: #007faa;
        margin-bottom: 8px;
        line-height: 20px;
        font-weight: 600;
    }

    .menuItemInner ul li a p {
        font-size: 14px;
        margin-top: 4px;
        color: #6b787f;
        font-weight: 400;
        margin-bottom: 0;
    }

    .menuItemInner ul li a:hover {}

    .bgW {
        background: #fff;
    }

    .ourFeatures_2 {
        padding: 60px 0 10px;
    }

    .ourMissionWrap .surveyCatagory.secMarginBottom {
        background: transparent;
    }

    .chooseFormWrap {}

    .secPad {
        padding: 60px 0 100px;
    }

    .secTop {}

    .secTop .mstt {}

    .secTop .mst {
        margin-bottom: 20px;
    }

    .secTop p {
        margin-bottom: 50px;
    }

    .pricingTableWrap {}

    .priceTableSingleItem {
        position: relative;
        box-shadow: 0 12px 16px 0 rgb(51 62 72 / 10%);
        min-height: 400px;
        border-radius: 5px;
        overflow: hidden;
        text-decoration: none;
        text-align: center;
        padding: 20px 30px;
    }

    .priceTableSingleItem.priceTableSingleItem1:before {
        background: #00bf6f;
    }

    .priceTableSingleItem:before {
        position: absolute;
        content: "";
        top: 0;
        right: 0;
        width: 100%;
        height: 110px;
        z-index: -1;
        background: #f00;
    }

    .priceTableSingleItem:after {
        position: absolute;
        top: 80px;
        content: "";
        width: 200%;
        height: 100%;
        border-radius: 50%;
        background: #fff;
        z-index: -1;
        left: -50%;
    }

    .priceTableSingleItem .PriceItemInner {}

    .priceTableSingleItem .PriceItemInner .priceType {
        font-size: 20px;
        line-height: 1.4;
        padding: 0 0 65px;
        color: #fff
    }

    .priceTableSingleItem .PriceItemInner .price {
        margin: 0;
        font-size: 44px;
        font-width: 700;
    }

    .priceTableSingleItem .PriceItemInner p {
        margin-bottom: 0;
    }

    .priceTableSingleItem .PriceItemInner p small {
        margin-bottom: 30px;
        display: block;
    }

    .priceTableSingleItem .PriceItemInner .priceBtn {
        margin-bottom: 20px;
    }

    .priceTableSingleItem .PriceItemInner .priceBtn .btn {}


    .priceTableSingleItem.priceTableSingleItem1:before {
        background: #00bf6f;
    }

    .priceTableSingleItem.priceTableSingleItem2:before {
        background: #05467e;
    }

    .priceTableSingleItem.priceTableSingleItem3:before {
        background: #671e75;
    }

    .enterpriseWrap .secTop {
        margin-bottom: 60px;
    }

    .enterpriseWrap {}

    .enterpriseItem {
        padding: 0 20px;
    }

    .enterItemInner {}

    .enterItemInner .icon {
        margin-bottom: 30px;
    }

    .enterItemInner h6 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .enterItemInner p {
        margin-bottom: 20px;
    }

    .enterItemInner .readMore a {
        position: relative;
        display: inline-block;
        color: #CE367F;
        line-height: 20px;
    }

    .enterItemInner .readMore a:before {
        position: absolute;
        content: "";
        right: 0;
        height: 1px;
        width: 0;
        background: #CE367F;
        transition: all 0.5s;
        opacity: 0;
        bottom: 0;
    }

    .enterItemInner .readMore a:hover:before {
        right: auto;
        left: 0;
        width: 100%;
        opacity: 1;
    }

    .BusinessProblemWrap {}

    .businessLeftContent {}

    .businessLeftContent .leftSingleItem {
        margin-bottom: 30px;
        padding-right: 50px;
    }

    .cxList {
        margin-top: 20px;
        list-style: disc;
        padding-left: 30px;
    }

    .cxList li {
        margin-bottom: 30px;
    }

    .menuItemInner .listItem {
        margin-bottom: 50px;
        padding: 0 20px;
    }

    .menuItemInner .listItem li a {
        color: #007faa;
        font-size: 14px;
        padding: 2px 0;
        font-weight: 100;
        background: transparent !important;
    }

    .menuItemInner .listItem li a:hover {
        text-decoration: underline;
    }

    /*=============================================================================
                                      custom end
  =============================================================================*/


    @media (max-width: 1650px) {
        .bannerTitle {
            font-size: 36px;
            line-height: 48px;
        }
    }

    @media (max-width: 1550px) {
        .surveyMapWrap:before {
            width: 70%;
        }

        .overlayWrap:after {
            bottom: calc(-50vh + 50px);
        }
    }

    @media (max-width: 767px) {
        .mmainNavBar .navbar-nav {
            height: 250px;
            overflow-x: hidden;
            overflow-y: scroll;
        }

        .menus_itm li.dropdown .dropdown-menu:before {
            top: 37px;
            left: 20px;
        }

        .menuItemInner {
            display: block;
        }

        .mmainNavBar .navbar-nav .nav-item .nav-lin {
            display: inline-block;
        }

        .mmainNavBar .navbar-nav .nav-item .nav-lin.dropdown-toggle::after {
            top: 20px;
            right: 0;
            position: absolute;
        }

        .carousel-item .carousel-cap .btn {
            width: 170px;
        }

        .carousel-item .carousel-cap small {
            color: #FFB925 !important;
        }

        .carousel-item {
            min-height: 350px;
            height: auto;
        }

        .regClientWrap .regBtnGlob {
            font-size: 22px;
        }

        .regClientWrap .regBtnGlob.regclientBtn {
            margin-bottom: 20px;
        }

        .regClientWrap .regBtnGlob.regclientBtn img {
            max-width: 40px;
        }

        .regClientWrap .regBtnGlob.regfreeLanBtn img {
            max-width: 35px;
        }

        .innerDiv {
            padding: 10px 0 0;
        }

        .innerDiv .BestsecSubTitle {
            text-align: center;
        }

        .BestsecTitle {
            font-size: 30px;
            line-height: 36px;
            text-align: center;
        }

        .ourFeatures_2 h4 {
            margin-bottom: 40px;
        }

        .SurVsecTitle {
            font-size: 30px;
            line-height: 40px;
            margin-bottom: 30px;
        }

        .SurveyCategoryWrap {
            padding: 40px 0 0;
            margin-bottom: 100px;
        }

        .SurOPRA {
            font-size: 16px;
            line-height: 26px;
            font-weight: 400;
        }

        .SurveyCategoryItemSlider {
            padding: 0 20px;
        }

        .ourFeatures {
            margin-bottom: 50px;
        }

        .ourFeatures .historyTabContent h1 {
            font-size: 30px;
            margin-bottom: 20px;
        }

        .ourFeatures .historyTabContent h5 {
            font-size: 16px;
            margin-bottom: 30px;
            font-weight: 400;
        }

        .bannerWrap .bannerInner .bannerContent {
            padding: 60px 0;
        }

        .bnMapImg {
            margin-left: 0;
            margin-bottom: 0;
            margin-right: 0;
        }

        .surveyMapWrap:before {
            width: 100%;
            border-radius: 0;
        }

        .surveyMapWrap {
            padding: 30px 0;
            margin-bottom: 30px;
        }

        .mst,
        .coll2Action .mst {
            font-size: 26px;
            line-height: 34px;
            margin-bottom: 30px;
        }

        .secMarginBottom {
            margin-bottom: 30px;
        }

        .call2ActionWrap {
            margin-bottom: 30px;
        }

        .coll2Action {
            margin-bottom: 0;
            padding-top: 20px;
            text-align: center;
        }
        .ourFeatureItem_2 {
            margin: 0 auto 10px;
        }
        .ourFeaturesWrap {
            padding: 50px 0 10px;
            margin-bottom: 0;
        }
        .SurveyResultSliderWrap .sliderItem {
            padding-bottom: 20px;
        }

        .coll2Action .mstt,
        .mstt {
            text-align: center !important;
        }

        .mst,
        .coll2Action .mst {
            text-align: center;
        }

        .coll2Action .callPara {
            text-align: center;
        }

        .surveyNwesSliderWrap .mst {
            margin: 0;
        }

        .rorevMb {
            flex-direction: column-reverse;
        }

        .clientLogo {
            margin-bottom: 30px;
        }

        .questionAnswerStore .form-horizontal {
            padding: 30px 0px;
        }

        .ourFeatures.questionAnswerStore {
            margin-bottom: 0;
        }

        .questionAnswerBody {
            height: 80vh;
        }

        .questionAnswerBody .overlayWrap {
            display: none;
        }

        .questionAnswerStoreWrap {
            padding: 50px 0;
        }

        .qutionBodyContent {
            margin-bottom: 50px;
        }

        .bannerWrap .bannerInner {
            height: 250px;
            min-height: 250px;
        }

        .historyTabContent {
            padding: 20px 0 0;
        }

        .historyInfoContent .sliderItem img {
            margin-bottom: 10px;
        }

        .SurveyCategoryItemSlider .slick-arrow {
            width: 35px;
            height: 35px;
        }

        .SurveyCategoryItemSlider .slick-arrow:before {
            font-size: 24px;
        }

        .SurveyCategoryItems {
            margin-bottom: 0;
        }

        .catRow {
            margin: 0 -15px;
        }

        .catItem {
            padding: 0 15px;
        }

        .num1SurSite {
            padding: 30px 20px;
        }

        .num1SurSite .comma {
            top: -10px;
            right: 10px;
        }

        .num1SurSite .comma img {
            max-width: 60px;
            width: 100%;
        }

        .num1SurSite h4 {
            font-size: 30px;
            line-height: 40px;
        }

        .ourMissionWrap .sliderItem {
            margin-bottom: 30px;
        }

        .ourTeamWrap {
            padding: 50px 0;
            margin-bottom: 50px;
        }

        .picsaveBtn .btn {
            margin-bottom: 0;
        }

        .picsaveBtn {
            margin-bottom: 10px;
        }

        .profileBodyContent .userTabMainContent .historyTabContent {
            padding: 0;
        }

        .rewardsContent {
            margin-bottom: 100px;
        }

        .loginImg {
            border-radius: 0;
        }

        .loginFormContent {
            border-radius: 0;
            padding: 50px 0;
        }

        .mmainNavBar .navbar-nav .loginBtn button {
            width: 250px;
            height: 50px;
            border-radius: 62px;
            font-size: 20px;
            background: transparent !important;
            color: #fff !important;
            border: none !important;
            padding: 8px;
            outline: none !important;
            box-shadow: none !important;
        }

        .mmainNavBar .navbar-nav .nav-item .nav-lin span {
            display: flex;
            align-items: center;
        }

        .mmainNavBar .navbar-nav .nav-item .nav-lin span i {
            margin-right: 20px;
            display: block;
        }

        .mmainNavBar .navbar-nav .nav-item .nav-lin.loginBtn:before {
            display: none;
        }

        .SurveyApp .SurveyCategoryWrap.todoTopContent {
            padding-top: 0;
            margin-bottom: 0;
        }

        .todoSingleItem h3 {
            font-size: 22px;
        }

        .singleItem {
            margin-bottom: 30px;
        }

        .viewBtn {
            padding-top: 20px;
            position: static;
            top: 0;
            transform: translateY(0);
        }

        .viewBtn .btn {
            margin-bottom: 0;
        }

        .historyInfoContent .tab-content .formInfo.historyItem .historyContent h6 {
            margin-bottom: 10px;
        }

        #pills-history .historyInfoContent .tab-content,
        #pills-rewards .historyInfoContent .tab-content {
            height: initial;
        }

        .mmainNavBar .navbar-nav {
            align-items: flex-start;
            padding-left: 0px;
            padding-top: 20px;
        }

        .SurveyCategoryItemSliderItem p {
            font-size: 16px;
        }

        .rewardsContent .rewardsBodyContent {
            height: auto;
        }

        .historyTabContent .userTabInfo .infoTab .nav .nav-item {
            margin-right: 0;
        }

        .ourFeatureItem {
            text-align: center;
        }

        .ourFeatureItem .icon:before {
            right: 0;
            margin: 0 auto;
        }

        .ourFeatureItem p {
            text-align: center;
        }

    }

    @media (max-width: 420px) {

        .historyTabContent .userTabInfo .infoTab .nav .nav-item {
            -webkit-box-flex: 0;
            -ms-flex: 0 0 33.333333%;
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
        }

    }

    @media (max-width: 380px) {
        .carousel-item .carousel-cap .btn {
            margin-bottom: 20px;
        }

        .regClientWrap .regBtnGlob {
            font-size: 16px;
        }
    }


    @media (max-height: 420px) {

        .mmainNavBar {
            max-height: 220px;
            overflow-x: hidden;
            overflow-y: scroll;
        }
    }

    .modal {
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 1050;
        display: none;
        overflow: hidden;
        outline: 0;
    }


    .resendOtp {
        background: transparent;
        border: none;
        color: #fff;
        font-weight: 700;
        letter-spacing: 1px;
        display: inline-block;
        position: relative;
        padding: 0;
    }

    .resendOtp:before {
        position: absolute;
        content: "";
        bottom: 0;
        right: 0;
        width: 0;
        height: 1px;
        transition: all 0.5s;
        opacity: 0;
        background: #fff;

    }

    .resendOtp:hover:before {
        opacity: 1;
        width: 100%;
        right: auto;
        left: 0;
    }

    .survey-page .question-container .quenstionCountdown {
        position: absolute;
        top: -50px;
        right: 0;
        font-size: 14px;
    }

    @media (max-width: 767px) {

        .signInBody {
            height: auto;
        }

        .checkBoxWrap {
            margin: 0 0 50px;
        }

        .bannerWrap {
            background: #885528;
        }

        .TOdoAppPage .bannerWrap .bannerInner {
            height: 140px;
            min-height: 140px;
        }

        .questionAnswerHTML .bannerWrap .bannerInner {
            height: 80px;
            min-height: 80px;
        }
    }
</style>
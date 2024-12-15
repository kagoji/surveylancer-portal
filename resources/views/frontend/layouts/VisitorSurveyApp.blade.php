<!DOCTYPE html>
<html lang="en" class="auto-scroll questionAnswerHTML">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" href="{{asset('frontend/image/icon.png')}}"/>
    <meta name="author" content="">

        <title>Surveylancer wants to know your opinion</title>

        <meta name='fb:page_id' content='SurveyLancer'>
        <meta name='og:title' content="Surveylancer wants to know your opinion">
        <meta name='og:type' content='Survey'>
        <meta name='og:url' content='https://surveylancer.com/'>
        <meta property="og:image" content="https://cms.surveylancer.com/{{ $title_image }}"/>
        <meta name='og:site_name' content='surveylancer'>
        <meta name='og:description' content='Your opinion matters'>
        {{-- <meta name="viewport" content="width=device-width, initial-scale=1.0"> --}}



    @include('frontend.partials.css')

    @yield('css')

</head>

<body id="home">
        @include('frontend.partials.header')
    <div class="bannerWrap aboutBannerWrap">
   <!-- <div class="topLeft">
         <img src="{{asset('frontend/image/Rectangle 142.png')}}" alt="img" class="img1">
        <img src="{{asset('frontend/image/Rectangle 143.png')}}" alt="img" class="img2">
        <img src="http://localhost/surveylancer_website/public/frontend/image/Rectangle 142.png" alt="img" class="img1">
        <img src="http://localhost/surveylancer_website/public/frontend/image/Rectangle 143.png" alt="img" class="img2">
    </div> -->
   <!-- <div class="bottomRight">
         <img src="{{asset('frontend/image/Rectangle 145.png')}}" alt="img" class="img1">
        <img src="{{asset('frontend/image/Rectangle 146.png')}}" alt="img" class="img2">
        <img src="http://localhost/surveylancer_website/public/frontend/image/Rectangle 145.png" alt="img" class="img1">
        <img src="http://localhost/surveylancer_website/public/frontend/image/Rectangle 146.png" alt="img" class="img2">
    </div>-->

    <div class="bannerInner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="bannerContent">


                        <!-- <h1 class="bannerTitle">@yield('title')</h1>
                        <ul class="breadcrumb">
                            <li><a href="#">Home</a></li>
                            <li><a href="#">@yield('title')</a></li>
                        </ul> -->

                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

        @yield('content')
        @include('frontend.partials.footer')


        @include('frontend.partials.js')
        @yield('js')

</body>
</html>

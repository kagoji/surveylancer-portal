<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" href="{{asset('frontend/image/favicon.png')}}"/>
    <meta name="author" content="">
    <title>@yield('title') | SurveyLancer</title>


        <meta name='fb:page_id' content='SurveyLancer'>
        <meta name='og:title' content="Surveylancer wants to know your opinion">
        <meta name='og:type' content='Survey'>
        <meta name='og:url' content='https://surveylancer.com/'>
        <meta property="og:image" content="https://cms.surveylancer.com/images/survey/campaign/small/telecom-of-bangladesh-1594728131-5522750.jpg"/>
        <meta name='og:site_name' content='surveylancer'>
        <meta name='og:description' content='Your opinion matters'>
        
    @include('frontend.partials.css')

    @yield('css')

</head>

<body>
    
        @include('frontend.partials.header')
        @include('frontend.partials.slider')
        @yield('content')
        @include('frontend.partials.footer')

        
        @include('frontend.partials.js')
        @yield('js')

</body>
</html>

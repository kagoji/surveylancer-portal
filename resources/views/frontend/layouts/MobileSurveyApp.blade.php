<!DOCTYPE html>
<html lang="en" class="auto-scroll questionAnswerHTML">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="icon" href="{{asset('frontend/image/favicon.png')}}"/>
        <meta name="author" content="">

            <title>Surveylancer wants to know your opinion</title>

            <meta name='fb:page_id' content='SurveyLancer'>
            <meta name='og:title' content="Surveylancer wants to know your opinion">
            <meta name='og:type' content='Survey'>
            <meta name='og:url' content='https://surveylancer.com/'>
            <meta property="og:image" content="https://cms.surveylancer.com/{{ $title_image }}"/>
            <meta name='og:site_name' content='surveylancer'>
            <meta name='og:description' content='Your opinion matters'>



        @include('frontend.partials.css')

        @yield('css')

    </head>

    <body id="home">
            @yield('content')
            @include('frontend.partials.js')
            @yield('js')

    </body>
</html>

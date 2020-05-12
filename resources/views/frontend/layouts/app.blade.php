<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>@yield('title') | SurveyLancer</title>

    @include('frontend.partials.css')

    @yield('css')

</head>

<body>
        @include('frontend.partials.header')

        
        <!-- This Is Banner -->

        @include('frontend.partials.CommonBnner')

        <!-- This Is Banner -->

        @include('frontend.partials.slider')
        @yield('content')
        @include('frontend.partials.footer')

        
        @include('frontend.partials.js')
        @yield('js')

</body>
</html>

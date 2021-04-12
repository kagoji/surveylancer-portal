@extends('frontend.layouts.404App')
@section('title', '404')
@section('content')
<!-- Page Content -->


<div class="errorPageWrap">
    <div class="container">
        <div class="mainBodyContent">
            <div class="errorImg">
                <img src="https://ltech.sgp1.cdn.digitaloceanspaces.com/iqra-live.com/web_assets/404-1586957398-9766993.jpg" alt="404" class="img-fluid">
            </div>
            <!-- <p class="text-center"> <a href="" class="tryAgain">Try again</a></p> -->
            <p class="text-center"> <a href="/" class="btn btn-primary btn-success goBack">Go Back</a>
            </p>
        </div>
    </div>
</div>



@endsection
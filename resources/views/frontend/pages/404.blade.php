@extends('frontend.layouts.404App')
@section('title', '404')
@section('content')
<!-- Page Content -->


<div class="errorPageWrap">
    <div class="container">
        <div class="mainBodyContent">
            <div class="errorImg">
                <img src="https://img.apigate.pro/iQra/asset/79634c42aca5068199a55bf5d4e8061c.jpg" alt="404" class="img-fluid">
            </div>
            <!-- <p class="text-center"> <a href="" class="tryAgain">Try again</a></p> -->
            <p class="text-center"> <a href="/" class="btn btn-primary btn-success goBack">Go Back</a>
            </p>
        </div>
    </div>
</div>



@endsection
@extends('frontend.layouts.404App')
@section('title', '404')
@section('content')
<!-- Page Content -->


<div class="errorPageWrap">
    <div class="container">
        <div class="row">
            <div class="col-12">
                @if($errors->count() > 0 )
                    <div class="alert alert-danger">
                        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                        <h6>The following errors have occurred:</h6>
                        <ul>
                            @foreach( $errors->all() as $message )
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(Session::has('message'))
                    <div class="alert alert-success" role="alert">
                        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                        {{ Session::get('message') }}
                    </div>
                @endif

                @if(Session::has('success'))
                    <div class="alert alert-success" role="alert">
                        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                        {{ Session::get('success') }}
                    </div>
                @endif

                @if(Session::has('error_message'))
                    <div class="alert alert-danger" role="alert">
                        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                        {{ Session::get('error_message') }}
                    </div>
                @endif

            </div>
        </div>
        <div class="mainBodyContent">
            <div class="errorImg">
                <img src="https://img.apigate.pro/iQra/asset/79634c42aca5068199a55bf5d4e8061c.jpg" alt="404" class="img-fluid">
            </div>
            <!-- <p class="text-center"> <a href="" class="tryAgain">Try again</a></p> -->
            <p class="text-center"> <a href="{{url('/')}}" class="btn btn-primary btn-success goBack">Go Back</a>
            </p>
        </div>
    </div>
</div>



@endsection
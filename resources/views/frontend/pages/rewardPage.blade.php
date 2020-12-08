@extends('frontend.layouts.CommonApp')
@section('title', 'Rewards')
@section('content')
<!-- Page Content -->
<div class="rewardsContent">
    <div class="container">

        <div id="mydivs" class="row">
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

                @if(Session::has('errormessage'))
                    <div class="alert alert-danger" role="alert">
                        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                        {{ Session::get('errormessage') }}
                    </div>
                @endif

            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-4 col-md-12 col-sm-12 col-12">
                <div class="rewardsInfo">
                    <div class="rewardsImg">
                        <img src="{{asset('frontend/image/52.Reward-01.png')}}" alt="img" class="img-fluid">
                    </div>
                    <!-- {{Session::get('user_mobile')}} -->
                    <p class="rewardPoints text-center">Reward Points: 0</p>
                    <p class="surveyAttended text-center">Survey Attended: 0</p>
                    <p class="">&nbsp;</p>
                </div>
            </div>
            <div class="col-lg-8 col-md-12 col-sm-12 col-12">
                <div class="rewardsBodyContent">
                    <div class="reBodyTop">
                        <h4 class="collectReward">
                            <img src="{{asset('frontend/image/44.Reward-01.png')}}" alt="img" class="img-fluid">Collect Your Reward <span class="float-right">History</span></h4>
                    </div>
                    <div class="rewardItemWrap">
                        <div class="row">
                        @if($reward_history->gift_info)
                        @foreach($$reward_history->gift_info as $data)

                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                <div class="rewardItem">
                                    <div class="reIcon">
                                        <img src="https://cms.surveylancer.com/{{ $data->gift_image }}" alt="img" class="img-fluid">
                                    </div>
                                    <p class="text-center">{{ $data->gift_name }}</p>
                                    <p class="text-center"> <span class="rightText"> {{ $data->gift_points }} </span></p>
                                    <a href="{{route('surveyer_login')}}" class="claim">Claim</a>
                                </div>
                            </div>

                        @endforeach
                        @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
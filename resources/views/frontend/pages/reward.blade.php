@extends('frontend.layouts.CommonApp')
@section('title', 'Rewards')
@section('content')
<!-- Page Content -->

<style type="text/css">
    .my {

        display: block;
        text-align: center;
    }
</style>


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
                        <img src="{{asset('frontend/image/reward_icon.png')}}" alt="img" class="img-fluid">
                    </div>
                    @if(isset($data_Level))
                    <!-- {{Session::get('user_mobile')}} -->
                    <p class="rewardPoints text-center">Reward Points : {{$rewards_point=$data_Level->participate_total_earn_points-$data_Level->participate_total_paid_points}}</p>

                    <p class="surveyAttended text-center">
                        <span class="sItem">
                            <span>Survey Attended</span> <span>:</span> <span>{{ $data_Tele->total_participate_campaign }}</span>
                        </span>
                        <span class="sItem">
                            <span>Total Earn</span> <span>:</span> <span>{{ $data_Level->participate_total_earn_points }}</span>
                        </span>
                        <span class="sItem">
                            <span>Purchase Gift</span> <span>:</span> <span>{{ $data_Level->participate_total_paid_points }}</span>
                        </span>
                        <span class="sItem">
                            <span>Available Points</span> <span>:</span> <span>{{$rewards_point=$data_Level->participate_total_earn_points-$data_Level->participate_total_paid_points}}</span>
                        </span>
                    </p>
                    @else

                    <!-- {{Session::get('user_mobile')}} -->
                    <p class="rewardPoints text-center">Reward Points: 0</p>

                    <p class="surveyAttended text-center">
                        <span class="sItem">
                            <span>Survey Attended</span> <span>:</span> <span>0</span>
                        </span>
                        <span class="sItem">
                            <span>Total Earn</span> <span>:</span> <span>0</span>
                        </span>
                        <span class="sItem">
                            <span>Purchase Gift</span> <span>:</span> <span>0</span>
                        </span>
                    </p>
                    @endif

                    <div class="userInfoTab">
                        <ul class="my nav nav-pills" id="pills-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true"><i class="fas fa-award"></i> Reward</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="pills-history-tab" data-toggle="pill" href="#pills-history" role="tab" aria-controls="pills-profile" aria-selected="false"><i class="fa fa-history"></i> History</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 col-md-12 col-sm-12 col-12">
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active whiteoverlay" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        <div class="historyTabContent">
                            <div class="tab-content" id="pills-tabContent">
                                <div class="rewardsOuter">
                                    <div class="rewardsBodyContent">
                                        <div class="reBodyTop">
                                            <h4 class="collectReward">
                                                <img src="{{asset('frontend/image/reward_batch.png')}}" alt="img" class="img-fluid">Collect Your Reward</h4>
                                        </div>
                                        <div class="rewardItemWrap">
                                            <div class="row">

                                        @if(isset($rewardInfo) && is_object($rewardInfo))
                                        @if(isset($rewardInfo->gift_info)? $rewardInfo->gift_info : '')


                                        @if(isset($rewardInfo->gift_info) && count($rewardInfo->gift_info)>0)
                                                @foreach($rewardInfo->gift_info as $data2)

                                                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                                    <div class="rewardItem">
                                                        <div class="reIcon">
                                                            <img src="https://cms.surveylancer.com/{{ $data2->gift_image }}" alt="img" class="img-fluid">
                                                        </div>
                                                        <p class="text-center">{{ $data2->gift_name }}</p>
                                                        <p class="text-center"> <span class="rightText"> {{ $gift_point=$data2->gift_points }} </span></p>
                                                        @php
                                                        $mbl=Session::get('user_mobile');
                                                        $gift_id=$data2->gift_id;
                                                        $typ=$user_role=Session::get('user_role');
                                                        if($data_Level){
                                                        if(Session::get('user_mobile') && ($rewards_point>=$gift_point)){
                                                        @endphp

                                                        <a href='{{url("giftClaim/$mbl/$gift_id/$typ")}}' class="claim" type="button" class="btn btn-primary">Claim</a>

                                                        @php

                                                        }else{

                                                        @endphp
                                                        <a href="#" class="claim" type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Claim</a>

                                                        @php
                                                        }
                                                        }else{
                                                        @endphp
                                                        <a href="#" class="claim" type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Claim</a>
                                                        @php
                                                        } @endphp

                                                    </div>
                                                </div>

                                                @endforeach
                                            @endif
                                        @endif
                                        @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-history" role="tabpanel" aria-labelledby="pills-history-tab">
                        <div class="">
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pillshome" role="tabpanel" aria-labelledby="pills-home-tab">
                                    <div class="rewardsOuter">
                                        <div class="rewardsBodyContent">
                                            <div class="reBodyTop">
                                                <h4 class="collectReward">
                                                    <img src="{{asset('frontend/image/reward_batch.png')}}" alt="img" class="img-fluid">Reward History</h4>
                                            </div>
                                            <div class="rewardItemWrap">
                                                <div class="row">
                                                @if(isset($reward_history) && is_object($reward_history))

                                                    @foreach($reward_history->gift_history_info->data as $data1)

                                                    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                                        <div class="rewardItem">
                                                            <div class="reIcon">
                                                                <img src="https://cms.surveylancer.com/{{ $data1->gift_image }}" alt="img" class="img-fluid">
                                                            </div>
                                                            <p class="text-center">{{ $data1->gift_name }}</p>
                                                            <p class="text-center"> <span class="rightText"> {{ $gift_point=$data1->participate_paid_points }} </span></p>
                                                            @php
                                                            $mbl=Session::get('user_mobile');
                                                            $gift_id=$data1->gift_name;
                                                            $earn_paid_status=isset($data1->earn_paid_status) ? $data1->earn_paid_status : '';
                                                            $typ=$user_role=Session::get('user_role');
                                                            if(Session::get('user_mobile')){
                                                            // if($rewards_point>$gift_point){ }
                                                            @endphp

                                                            @if(($earn_paid_status == 1))
                                                            <a class="claim" type="button" class="btn btn-primary">Received</a>
                                                            @else
                                                            <!-- <a class="claim" type="button" class="btn btn-primary">Pending</a> -->
                                                            <p class="claim">
                                                                <span class="sItem">
                                                                    <span>Claimed</span> <span>:</span> <span>{{ $data1->earn_paid_date }}</span>
                                                                </span>
                                                                <span class="sItem">
                                                                    <span>Status</span> <span>:</span> <span>Pending</span>
                                                                </span>
                                                                <span class="sItem">
                                                                    <span>ETC</span> <span>:</span> <span>2 Days</span>
                                                                </span>
                                                            </p>
                                                            @endif

                                                            @php

                                                            }else{

                                                            @endphp
                                                            @if(($earn_paid_status == '1'))
                                                            <a href="#">Received</a>
                                                            @else
                                                            <a href="#">Pending</a>
                                                            @endif

                                                            @php
                                                            }
                                                            @endphp
                                                        </div>
                                                    </div>

                                                    @endforeach
                                                @else
                                                    <div class="col-12">
                                                        <p class="mb-5 note">You have no REWARD history.</p>

                                                        @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                                            <p style="margin-top: -37px;"  class="mb-5 note">
                                                                Please 
                                                                <a style="color: #CE367F;" href='/otp'>SIGN UP </a> or 
                                                                <a style="color: #CE367F;" href="{{route('surveyer_login')}}">LOG IN</a> 
                                                            to get exciting Gifts and Offers! </p>
                                                        @endif

                                                    </div>
                                                @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="myModal">

    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="margin-top: 200px;">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title"></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <!--  -->
                <p style="text-align: center;">
                    @php
                    if(Session::get('hasLogin')== 'Yes'){
                    echo "Sorry Not enough points.";
                    }else{ 
                    @endphp

                    <p>Please <a style="color: #CE367F;" href="{{route('surveyer_login')}}">LOG IN</a> to purchase your gift.</p>
                   @php
                    }
                    @endphp
                </p>
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>






















<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


@endsection
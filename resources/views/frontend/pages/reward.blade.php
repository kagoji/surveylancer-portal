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
        <div class="row">
            <div class="col-lg-4 col-md-12 col-sm-12 col-12">
                <div class="rewardsInfo">
                    <div class="rewardsImg">
                        <img src="{{asset('frontend/image/52.Reward-01.png')}}" alt="img" class="img-fluid">
                    </div>
                    @if($data_Level)
                        <!-- {{Session::get('user_mobile')}} -->
                        <p class="rewardPoints text-center">Reward Points:{{$rewards_point=$data_Level->participate_total_earn_points-$data_Level->participate_total_paid_points}}</p>

                        <p class="surveyAttended text-center">Survey Attended: {{ $data_Tele->total_participate_campaign }}
                            <br>Total Earn: {{ $data_Level->participate_total_earn_points }}
                            <br>Purchase Gift: {{ $data_Level->participate_total_paid_points }}</p>
                    @elseif(!$data_Level)

                        <!-- {{Session::get('user_mobile')}} -->
                        <p class="rewardPoints text-center">Reward Points: 0</p>

                        <p class="surveyAttended text-center">Survey Attended: 0
                            <br>Total Earn: 0
                            <br>Purchase Gift: 0</p>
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
                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        <div class="historyTabContent">
                            <div class="tab-content" id="pills-tabContent">
                                <div class="rewardsBodyContent">
                                    <div class="reBodyTop">
                                        <h4 class="collectReward">
                                            <img src="{{asset('frontend/image/44.Reward-01.png')}}" alt="img" class="img-fluid">Collect Your Reward</h4>
                                    </div>
                                    <div class="rewardItemWrap">
                                        <div class="row">
                                            @if($data_result_gift)
                                            @foreach($data_result_gift as $data)

                                            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                                <div class="rewardItem">
                                                    <div class="reIcon">
                                                        <img src="http://cms.surveylancer.com/{{ $data->gift_image }}" alt="img" class="img-fluid">
                                                    </div>
                                                    <p class="text-center">{{ $data->gift_name }}</p>
                                                    <p class="text-center"> <span class="rightText"> {{ $gift_point=$data->gift_points }} </span></p>
                                                    @php
                                                    $mbl=Session::get('user_mobile');
                                                    $gift_id=$data->gift_id;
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
                                    <div class="rewardsBodyContent">
                                        <div class="reBodyTop">
                                            <h4 class="collectReward">
                                                <img src="{{asset('frontend/image/44.Reward-01.png')}}" alt="img" class="img-fluid">Reward History</h4>
                                        </div>
                                        <div class="rewardItemWrap">
                                            <div class="row">
                                                @if($data_gift_history)
                                                @foreach($data_gift_history as $data)

                                                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                                    <div class="rewardItem">
                                                        <div class="reIcon">
                                                            <img src="http://cms.surveylancer.com/{{ $data->gift_image }}" alt="img" class="img-fluid">
                                                        </div>
                                                        <p class="text-center">{{ $data->gift_name }}</p>
                                                        <p class="text-center"> <span class="rightText"> {{ $gift_point=$data->participate_paid_points }} </span></p>
                                                        @php
                                                        var_dump($data);
                                                        $mbl=Session::get('user_mobile');
                                                        $gift_id=$data->gift_name;
                                                        $gift_status=isset($data->gift_status) ? $data->gift_status : '';
                                                        $typ=$user_role=Session::get('user_role');
                                                        if(Session::get('user_mobile')){
                                                           // if($rewards_point>$gift_point){ }
                                                        @endphp

                                                            @if(($gift_status == '1'))
                                                                <a class="claim" type="button" class="btn btn-primary">Received</a>
                                                            @else
                                                                <a class="claim" type="button" class="btn btn-primary">Pending</a>
                                                            @endif

                                                        @php

                                                        }else{

                                                        @endphp
                                                            @if(($gift_status == '1'))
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
                                                @elseif(!$data_gift_history)
                                                <div class="col-12">
                                                    <p class="mb-5">You have no gift history.</p>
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

<div class="modal fade" id="myModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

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
                        echo "Please Login to purchase your gift.";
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
@extends('frontend.layouts.CommonApp')
@section('title', 'Rewards')
@section('content')
<!-- Page Content -->
<div class="rewardsContent">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-4 col-md-12 col-sm-12 col-12">
                <div class="rewardsInfo">
                    <div class="rewardsImg">
                        <img src="{{asset('frontend/image/52.Reward-01.png')}}" alt="img" class="img-fluid">
                    </div>
                    <!-- {{Session::get('user_mobile')}} -->
                    <p class="rewardPoints text-center">Reward Points: {{$rewards_point=$data_Level->participate_total_earn_points-$data_Level->participate_total_paid_points}}</p>

                    <p class="surveyAttended text-center">Survey Attended: {{ $data_Tele->total_participate_campaign }}</p>
                    <p class="surveyAttended text-center">Total Earn: {{ $data_Level->participate_total_earn_points }}
                        <br>Total Paid: {{ $data_Level->participate_total_paid_points }}</p>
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
                                         if($rewards_point>$gift_point){
                                    @endphp

                                    <a href='{{url("giftClaim/$mbl/$gift_id/$typ")}}' class="claim" type="button" class="btn btn-primary" >Claim</a>

                                    @php

                                        }else{

                                    @endphp
                                    <a href="#" class="claim" type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Claim</a>

                                    @php
                                        }
                                    @endphp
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
                  Sorry Not enough points.
                </div>
                
                <!-- Modal footer -->
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
                
              </div>
            </div>
        </div>                                      

                                                           

@endsection
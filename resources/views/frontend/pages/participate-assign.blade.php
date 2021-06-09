@extends('frontend.layouts.CommonApp')
@section('title', 'ParticipateAdd')
@section('content')
<!-- Page Content -->

        <h2>&nbsp;</h2>
        <h2>&nbsp;</h2>
        <br><br>
<div style="background-color: #F8F2F3;" class="container shadow p-3 mb-5 rounded">

    <div class="SurveyCategoryItems">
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

            @if(isset($all_category) && count($all_category)>0)
                <div class="row">
                    <div class="col-12">
                        <div class="SurveyCategoryItemSlider">
                            @foreach($all_category as $key => $data)
                                <a href='{{url("/survey/".$data->category_name."#SurveyCategoryWrap")}}'>
                                    <div class="{{(isset($categoryName) && $categoryName == $data->category_name) ?'SurveyCategoryItemSliderItem categaryTabActive':'SurveyCategoryItemSliderItem'}}">
                                        <p>{{$data->category_name}}&nbsp;({{$data->total_active_campaign}})</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif


        </div>
    </div>

  <div style="background-color: #CE367F;border-radius: 8px;" class="col-sm-12">

      <div style="">
        <br>
        <h2 style="color: #ffffff;text-align: center;"><strong>Participation Information</strong></h2>
        <br>
        
    <!-- Container containing all contents -->
          @php
              $campaign_id_maz= isset($campaign_id)?base64_encode('maz_'.$campaign_id):'';
          @endphp
            <form class="form-horizontal" role="form" method="POST" action="{{ url('/survey/participate-assign/'.$campaign_id_maz.'/add') }}">
                            <!-- Select Items -->
                            {{ csrf_field() }}

                <input type="hidden" name="paid_campaign" value="{{isset($paid_campaign)?$paid_campaign:''}}">
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="participate_name" type="text" placeholder="&#xf2bd; &nbsp; Name" class="form-control border-info placeicon fas"> 
                    </div>
                </div> 
                            <!-- User Name Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="participate_mobile" type="text" placeholder="&#xf3cd; &nbsp; Mobile" class="form-control border-info placeicon fas"> 
                    </div>
                </div> 
                            <!-- Password Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <select name="participate_gender" id="cars" class="form-control border-info fas">
                          <option value="">Gender</option>
                          <option value="Male">Male</option>
                          <option value="Female">Female</option>
                          <option value="Others">Others</option>
                      </select> 
                    </div>
                </div>
                         <!-- Log in Button -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <button type="submit" name="submitbutton" value="with_participate" style="background-color: #ffffff;color: #CE367F;height: 45px;" class="btn  form-control border-info placeicon">Submit</button>
                      <br><br>
                    </div>
                </div>
            </form>

            
                   
         </div>
      </div>
</div>



@endsection
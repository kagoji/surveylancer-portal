@extends('frontend.layouts.CommonApp')
@section('title', 'ParticipateAdd')
@section('content')
<!-- Page Content -->

        <h2>&nbsp;</h2>
        <h2>&nbsp;</h2>
        <br><br>
<div style="background-color: #F8F2F3;" class="container shadow p-3 mb-5 rounded">

  <div style="background-color: #CE367F;border-radius: 8px;" class="col-sm-12">

      <div style="">
        <br>
        <h2 style="color: #ffffff;text-align: center;"><strong>Participation Information</strong></h2>
        <br>
        
    <!-- Container containing all contents -->

            <form class="form-horizontal" role="form" method="POST" action="{{ url('/ParticipateAddAndAssign') }}">
                            <!-- Select Items -->
                            {{ csrf_field() }}


                            <!-- Password Input -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <select name="participate_gender" id="cars" class="form-control border-info fas">
                          <option value="">পরিচয় গোপন রাখতে চান?</option>
                          <!-- <option value="Male"></option> -->
                          <option value="Female">হা</option>
                          <option value="Others">না</option>
                      </select> 
                    </div>
                </div>
                @php
                        if(Session::get('user_role')=='surveyer'){
                      @endphp 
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
@php
}
@endphp
                            <!-- Select Items -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="campaign_id" type="text" placeholder="surveyId" class="form-control border-info placeicon fas" value="{{$surveyId}}" readonly hidden> 
                    </div>
                </div> 

                            <!-- Select Items -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0">
                      <input style="height: 45px;" name="surveyer_mobile" type="text" placeholder="user_mobile" class="form-control border-info placeicon fas" value="{{Session::get('user_mobile')}}" readonly hidden> 
                    </div>
                </div> 
 
                         <!-- Log in Button -->
                <div class="form-group row justify-content-center px-3">
                    <div class="col-9 px-0"> 
                      @php
                        if(Session::get('user_role')=='surveyer'){
                      @endphp
                      <button type="submit" name="submitbutton" value="with_participate" style="background-color: #ffffff;color: #CE367F;height: 45px;" class="btn  form-control border-info placeicon">Submit</button> 
                      
                      <br><br>
                      <p style="text-align: center;color: #ffffff;">OR</p>

                      
                      <button type="submit" name="submitbutton" value="without_participate" style="background-color: #ffffff;color: #CE367F;height: 45px;" class="btn  form-control border-info placeicon">Participate as Individual Surveyor</button>
                      <p>&nbsp;</p>
                      <br>@php
                        }
                      @endphp

                      @php
                        if(Session::get('user_role')!='surveyer'){
                      @endphp
                      
                      <button type="submit" name="submitbutton" value="without_participate" style="background-color: #ffffff;color: #CE367F;height: 45px;" class="btn  form-control border-info placeicon">Submit</button>
                      <p>&nbsp;</p>
                      <br>@php
                        }
                      @endphp
                    </div>
                </div>
            </form>

            
                   
         </div>
      </div>
</div>



@endsection
@extends('frontend.layouts.SurveyApp')
@section('title', 'Survey Question')
@section('content')
<!-- Page Content -->
<style type="text/css">
  input[type=radio]:checked + label {

    color: #CE367F;

    font-style: normal;

}
</style>

<div style="margin-top: -70px;position: relative;border-radius: 8px;" class="container text-left ourFeatures secMarginBottom bg-white">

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

          @if(Session::has('errormessage'))
              <div class="alert alert-danger" role="alert">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                  {{ Session::get('errormessage') }}
              </div>
          @endif

      </div>
  </div>
        
  <div class="row">


@foreach($questionData as $data)
    @php
        $id=$data->id;
        $position=$question_position;
        if($id==$position){
    @endphp


      <div class="col-sm-9">
        <form class="form-horizontal" role="form" method="POST" action="{{ url('/resubmitQuestionAnswerStore') }}">
          <br>
          {{ csrf_field() }}
          
          @if(isset($message))
                <h1>{{$message}}</h1>
         @endif
          @if($questionData)


              <h3 style="color: #CE367F;margin-left: 20px;">{{ $data->question_title }}</h3>

@php
if($data->question_type=='single'){
@endphp

                <label class="radio-inline surveyquestion_option">
    <input type="radio" name="question_optn" value="{{ $data->question_option_1 }}">
    <input hidden name="question_option_1" value="{{ $data->question_option_1 }}">
                  <label>&nbsp;{{ $data->question_option_1 }}</label>
                </label>
                <label class="radio-inline surveyquestion_option">
    <input type="radio" name="question_optn" value="{{ $data->question_option_2 }}">
    <input hidden name="question_option_2" value="{{ $data->question_option_2 }}">
                  <label>&nbsp;{{ $data->question_option_2 }}</label>
                </label>
                <label class="radio-inline surveyquestion_option">
    <input type="radio" name="question_optn"  value="{{ $data->question_option_3 }}">
    <input hidden name="question_option_3" value="{{ $data->question_option_3 }}">
                  <label>&nbsp;{{ $data->question_option_3 }}</label>
                </label>
                @if(isset($data->question_option_4))
                <label class="radio-inline surveyquestion_option">
    <input type="radio" name="question_optn" value="{{ $data->question_option_4 }}">
    <input hidden name="question_option_4" value="{{ $data->question_option_4 }}">
                  <label>&nbsp;{{ $data->question_option_4 }}</label>
                </label>
                @endif

                <input type="hidden"  name="question_type" value="single">

@php
}else{
@endphp
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="question_option_1"  value="{{ $data->question_option_1 }}">
                  <label>&nbsp;{{ $data->question_option_1 }}</label>
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="question_option_2" value="{{ $data->question_option_2 }}">
                  <label>&nbsp;{{ $data->question_option_2 }}</label>
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="question_option_3"  value="{{ $data->question_option_3 }}">
                  <label>&nbsp;{{ $data->question_option_3 }}</label>
                </label>
                @if(isset($data->question_option_4))
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="question_option_4" value="{{ $data->question_option_4 }}">
                  <label>&nbsp;{{ $data->question_option_4 }}</label>
                </label>
                @endif
@php
   } 
@endphp
              <input type="hidden"  name="question_position" value="{{ $data->question_position }}">
              <input type="hidden"  name="question_answer_title" value="{{ $data->question_title }}">
              <input type="hidden"  name="campaign_id" value="{{ $data->question_campaign_id }}">
          @endif
                @php
                  $counter = $counter + 1;
                
                @endphp

                <input type="hidden"  name="participate_mobile" value="{{ Session::get('user_mobile') }}">
                <input type="hidden" name="surveyer_type" value="{{Session::get('user_role')}}">



              <input type="hidden" name="counter" value="{{$counter}}">
              <input type="hidden" name="questionDataJson" value="{{$questionDataJson}}">
              <input type="hidden" name="countArray" value="{{$countArray}}">
              @php
              if(isset($is_disclose)){
              $is_disclose=$is_disclose;}
              else{$is_disclose=0;}
              @endphp
              <input type="hidden" name="is_disclose" value="{{$is_disclose}}">

              @if(!isset($message))
                  <br>

                  <button style="background-color: #CE367F;color: #ffffff;width: 300px;padding: 20px;margin: 20px;" type="submit" class="btn btn-lg">Submit&nbsp;&&nbsp;Next</button>


              @endif   

        </form>
      </div>


      <div class="col-sm-3">
        <div class="text-right">
          <br>
          @if($counter <= $countArray)
          <h5 style="color: #666666;"><span>Question {{$counter}} of {{$countArray}}&nbsp;&nbsp;</span></h5>
          @endif
        </div>
      </div>
  </div>
</div>


    @php

        }
    @endphp
@endforeach


@endsection
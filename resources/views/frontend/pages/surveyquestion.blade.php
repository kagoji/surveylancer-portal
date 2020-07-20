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





      <div class="col-sm-9">
        <form class="form-horizontal" role="form" method="POST" action="{{ url('/participateQuestionAnswerStore') }}">
          <br>
          {{ csrf_field() }}
          
          @if(isset($message))
                <h1>{{$message}}</h1>
         @endif
          @if($questionData)
              <h3 style="color: #CE367F;margin-left: 20px;">{{ $questionData[$counter]->question_title }}</h3>

                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="question_option_1"  value="{{ $questionData[$counter]->question_option_1 }}">
                  <label>&nbsp;{{ $questionData[$counter]->question_option_1 }}</label>
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="question_option_2" value="{{ $questionData[$counter]->question_option_2 }}">
                  <label>&nbsp;{{ $questionData[$counter]->question_option_2 }}</label>
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="question_option_3"  value="{{ $questionData[$counter]->question_option_3 }}">
                  <label>&nbsp;{{ $questionData[$counter]->question_option_3 }}</label>
                </label>
                @if(isset($questionData[$counter]->question_option_4))
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="question_option_4" value="{{ $questionData[$counter]->question_option_4 }}">
                  <label>&nbsp;{{ $questionData[$counter]->question_option_4 }}</label>
                </label>
              @endif
              <input type="hidden"  name="question_position" value="{{ $questionData[$counter]->question_position }}">
              <input type="hidden"  name="question_answer_title" value="{{ $questionData[$counter]->question_title }}">
              <input type="hidden"  name="campaign_id" value="{{ $questionData[$counter]->question_campaign_id }}">
          @endif
                @php
                  $counter = $counter + 1;
                
                @endphp

                @if($participate_mbl==121)
                <input type="hidden"  name="participate_mobile" value="{{ Session::get('user_mobile') }}">
                @elseif($participate_mbl!=121)
                <input type="hidden"  name="participate_mobile" value="{{$participate_mbl}}">
                @endif


              <input type="hidden" name="counter" value="{{$counter}}">
              <input type="hidden" name="questionDataJson" value="{{$questionDataJson}}">
             <input type="hidden" name="countArray" value="{{$countArray}}">

              @if(!isset($message))

              <button style="background-color: #CE367F;color: #ffffff;width: 300px;padding: 20px;margin: 20px;" type="submit" class="btn btn-lg">Submit&nbsp;&&nbsp;Next</button> <br><br><br><br>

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


@endsection
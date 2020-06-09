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

mobile={{ $response_addParticipate->participate_mobile }}



      <div class="col-sm-9">
        <form class="form-horizontal" role="form" method="POST" action="{{ url('/participateQuestionAnswerStore') }}">
          <br>
          {{ csrf_field() }}
          
          @if(isset($message))
                <h1>{{$message}}</h1>
         @endif
          @if($questionData)
              <h1 style="color: #CE367F;margin-left: 20px;">{{ $questionData[$counter]->question_title }}</h1>

                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="question_option_1">
                  <label>A.&nbsp;{{ $questionData[$counter]->question_option_1 }}</label>
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="question_option_2">
                  <label>B.&nbsp;{{ $questionData[$counter]->question_option_2 }}</label>
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="question_option_3">
                  <label>C.&nbsp;{{ $questionData[$counter]->question_option_3 }}</label>
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="question_option_4">
                  <label>D.&nbsp;{{ $questionData[$counter]->question_option_4 }}</label>
                </label>
          @endif
                @php
                  $counter = $counter + 1;
                
                @endphp
              <input type="hidden" name="participate_mobile" value="{{ $response_addParticipate->participate_mobile }}">

              <input type="hidden" name="counter" value="{{$counter}}">
              <input type="hidden" name="questionDataJson" value="{{$questionDataJson}}">
             <input type="hidden" name="countArray" value="{{$countArray}}">

              <button style="background-color: #CE367F;color: #ffffff;width: 300px;padding: 20px;margin: 20px;" type="submit" class="btn btn-lg">Submit&nbsp;&&nbsp;Next</button>
            <br><br><br><br>
        

        </form>
      </div>


      <div class="col-sm-3">
        <div class="text-right">
          <br>
          @if($counter <= $countArray)
          <h5 style="color: #666666;"><span>{{$counter}} Question of {{$countArray}}&nbsp;&nbsp;</span></h5>
          @endif
        </div>
      </div>
  </div>
</div>


@endsection
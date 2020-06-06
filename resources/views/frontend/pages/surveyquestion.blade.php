@extends('frontend.layouts.SurveyApp')
@section('title', 'Survey Question')
@section('content')
<!-- Page Content -->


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
              <h1 style="color: #CE367F;margin-left: 20px;">{{ $questionData[$counter]->question_title }}</h1>

                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="optradio">{{ $questionData[$counter]->question_option_1 }}
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="optradio">{{ $questionData[$counter]->question_option_2 }}
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="optradio">{{ $questionData[$counter]->question_option_3 }}
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="optradio">{{ $questionData[$counter]->question_option_4 }}
                </label>
          @endif
                @php
                  $counter = $counter + 1;
                
                @endphp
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
          <h5 style="color: #666666;"><span>1 Question of 5&nbsp;&nbsp;</span></h5>
        </div>
      </div>
  </div>
</div>


@endsection
@extends('frontend.layouts.SurveyApp')
@section('title', 'Survey Question')
@section('content')
<!-- Page Content -->


<div style="margin-top: -70px;position: relative;border-radius: 8px;" class="container text-left ourFeatures secMarginBottom bg-white">
  <div class="row">


      @php
         $counter = $counter++;
      @endphp

      <div class="col-sm-9">
        <form class="form-horizontal" role="form" method="POST" action="{{ url('participateQuestionAnswerStore') }}">
          <br>
          <input type="hidden" name="jsonQuestionData" value="{{$response_ques}}">
          <input type="hidden" name="countQuestion" value="{{$countArray}}">
          <input type="hidden" name="counter" value="{{$counter}}">
          @if($questionData)
              <h1 style="color: #CE367F;margin-left: 20px;">{{ $questionData[0]->question_title }}</h1>

                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="optradio">{{ $questionData[0]->question_option_1 }}
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="optradio">{{ $questionData[0]->question_option_2 }}
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="optradio">{{ $questionData[0]->question_option_3 }}
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="optradio">{{ $questionData[0]->question_option_4 }}
                </label>

              <button style="background-color: #CE367F;color: #ffffff;width: 300px;padding: 20px;margin: 20px;" type="submit" class="btn btn-lg">Submit&nbsp;&&nbsp;Next</button>
            <br><br><br><br>
         <!--  @foreach($questionData as $data)

            <h1 style="color: #CE367F;margin-left: 20px;">{{ $data->question_title }}</h1>

                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="optradio">{{ $data->question_option_1 }}
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="optradio">{{ $data->question_option_2 }}
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="optradio">{{ $data->question_option_3 }}
                </label>
                <label class="radio-inline surveyquestion_option">
                  <input type="radio" name="optradio">{{ $data->question_option_4 }}
                </label>

              <button style="background-color: #CE367F;color: #ffffff;width: 300px;padding: 20px;margin: 20px;" type="submit" class="btn btn-lg">Submit&nbsp;&&nbsp;Next</button>
            <br><br><br><br>

        @endforeach -->
        @endif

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
@extends('frontend.layouts.SurveyApp')
@section('title', 'Survey Details')
@section('content')
<!-- Page Content -->


<div style="margin-top: -70px;position: relative;border-radius: 8px;" class="container text-left ourFeatures secMarginBottom bg-white">
  <div class="row">




      <div class="col-sm-9">
        <form>
          <br>
          @if($questionData)
          @foreach($questionData as $data)
            <h1 style="color: #CE367F;margin-left: 20px;">{{ $data->question_title }}</h1>
              <a href="#" type="button" class="btn btn-lg surveyquestion_option">{{ $data->question_option_1 }}</a>
              <a href="#" type="button" class="btn btn-lg surveyquestion_option">{{ $data->question_option_2 }}</a>
              <br>
              <a href="#" type="button" class="btn btn-lg surveyquestion_option">{{ $data->question_option_3 }}</a>
              <a href="#" type="button" class="btn btn-lg surveyquestion_option">{{ $data->question_option_4 }}</a>
              <br><br><br>
          @endforeach
          @endif

            <a href="#" style="background-color: #CE367F;color: #ffffff;width: 300px;padding: 20px;margin: 20px;" type="button" class="btn btn-lg">Submit&nbsp;&&nbsp;Next</a>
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
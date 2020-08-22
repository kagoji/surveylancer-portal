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



<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <!-- <h4 class="modal-title">Modal Header</h4> -->
      </div>
      <div class="modal-body">

          <h5 style="text-align: center;"><b>Dear User</b></h3>
          <p style="text-align: center;">You have to sign up for exciting gifts & offers.</p>
          
          <h5 style="text-align: center;">
            <a href="{{route('surveyer_signUp')}}" type="button" style="background-color: #CE367F;color: #ffffff;height: 45px;width: 200px;" class="btn ">Sign Up</a>
          </h5>
          
          <br>
          <p style="text-align: center;">
            Already have an account?<br><a href="{{route('surveyer_login')}}" type="button" style="color: #CE367F;height: 45px;width: 200px;" class="btn "><b>Sign In</b></a>
          </p>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>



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





      <div class="col-sm-9">
        <form class="form-horizontal" role="form" method="POST" action="{{ url('/AnonymousQuestionAnswerStore') }}">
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

                


              <input type="hidden" name="counter" value="{{$counter}}">
              <input type="hidden" name="questionDataJson" value="{{$questionDataJson}}">
             <input type="hidden" name="countArray" value="{{$countArray}}">

              @if(!isset($message))
              <br>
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
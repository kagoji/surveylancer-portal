@extends('frontend.layouts.SurveyApp')
@section('title', 'Survey Question')
@section('content')
<!-- Page Content -->
<style type="text/css">
  input[type=radio]:checked+label {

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

<div class="questionAnswerStoreWrap">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 col-12">
        <div class="ourFeatures questionAnswerStore">
          <div class="close"> <a href="{{route('survey')}}">X</a></div>
          <form class="form-horizontal" role="form" method="POST" action="{{ url('/VisitorQuestionAnswerStore') }}">
            <div class="questionAnswerBody">

              <div class="topSecSurv">
                <div class="sliderText">
                  <h5>Food <span class="float-right rightText"> 500000 </span> </h5>
                  <h4>Best Street Food</h4>
                  <p>Duration: 2020-04-19 <span>to</span> 2021-04-19</p>
                  <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Voluptate, aperiam ab molestiae ullam dignissimos iure libero commodi corporis saepe ipsum. ipsum dolor, sit amet consectetur adipisicing elit. Rerum accusantium culpa quos sunt consequuntur nemo ut consequatur laboriosam pariatur sed. Porro debitis fugiat ab animi consectetur mollitia quibusdam voluptatum, quia quis ratione ad cumque maiores.</p>
                </div>
              </div>

              {{ csrf_field() }}

              @if(isset($message))

              <script type="text/javascript">
                $(window).load(function() {
                  $('#myModal').modal('show');
                });
              </script>

              <h3 style="text-align: center;color: #CE367F">You have to sign up for exciting gift offer.</h3>

              @endif

              <div class="questionMainBody">
                <div class="overlayWrap"></div>

                @if($questionData)
                @foreach($questionData as $show_questions)


                <div class="questionSingleItem">

                  <div class="questionCount">
                    <div class="text-right">
                      @if($counter <= $countArray) <h5><span>Question {{$counter}} of {{$countArray}}</span></h5>
                        @endif
                    </div>
                  </div>


                  <h3 class="questionTitle">{{ $show_questions->question_title }}</h3>

                  @php
                  if($show_questions->question_type=='single'){
                  @endphp

                  <label class="radio-inline surveyquestion_option">
                    <input type="checkbox" name="question_optn" id="demo11" value="{{ $show_questions->question_option_1 }}">
                    <input hidden name="question_option_1" value="{{ $show_questions->question_option_1 }}">
                    <label for="demo11">{{ $show_questions->question_option_1 }}</label>
                  </label>

                  <label class="radio-inline surveyquestion_option">
                    <input type="checkbox" name="question_optn" id="demo21" value="{{ $show_questions->question_option_2 }}">
                    <input hidden name="question_option_2" value="{{ $show_questions->question_option_2 }}">
                    <label for="demo21">{{ $show_questions->question_option_2 }}</label>
                  </label>


                  <label class="radio-inline surveyquestion_option">
                    <input type="radio" name="question_optn" id="demo1" value="{{ $show_questions->question_option_1 }}">
                    <input hidden name="question_option_1" value="{{ $show_questions->question_option_1 }}">
                    <label for="demo1">{{ $show_questions->question_option_1 }}</label>
                  </label>

                  <label class="radio-inline surveyquestion_option">
                    <input type="radio" name="question_optn" id="demo2" value="{{ $show_questions->question_option_2 }}">
                    <input hidden name="question_option_2" value="{{ $show_questions->question_option_2 }}">
                    <label for="demo2">{{ $show_questions->question_option_2 }}</label>
                  </label>
                  <label class="radio-inline surveyquestion_option">
                    <input type="radio" name="question_optn" id="demo3" value="{{ $show_questions->question_option_3 }}">
                    <input hidden name="question_option_3" value="{{ $show_questions->question_option_3 }}">
                    <label for="demo3">{{ $show_questions->question_option_3 }}</label>
                  </label>

                  @if(isset($show_questions->question_option_4))
                  <label class="radio-inline surveyquestion_option">
                    <input type="radio" name="question_optn" id="demo4" value="{{ $show_questions->question_option_4 }}">
                    <input hidden name="question_option_4" value="{{ $show_questions->question_option_4 }}">
                    <label for="demo4">{{ $show_questions->question_option_4 }}</label>
                  </label>
                  @endif
                  <div class="okBtn">
                    <button class="btn">OK</button>
                  </div>

                  <input type="hidden" name="question_type" value="single">

                  @php
                  }else{
                  @endphp
                  <label class="radio-inline surveyquestion_option">
                    <input type="radio" name="{{$show_questions->question_option_1}}" id="{{$show_questions->question_option_1}}" value="{{ $show_questions->question_option_1 }}">
                    <label for="{{$show_questions->question_option_1}}">{{ $show_questions->question_option_1 }}</label>
                  </label>
                  <label class="radio-inline surveyquestion_option">
                    <input type="radio" name="{{$show_questions->question_option_2}}" id="{{$show_questions->question_option_2}}" value="{{ $show_questions->question_option_2 }}">
                    <label for="{{$show_questions->question_option_2}}">{{ $show_questions->question_option_2 }}</label>
                  </label>
                  <label class="radio-inline surveyquestion_option">
                    <input type="radio" name="{{$show_questions->question_option_3}}" id="{{$show_questions->question_option_3}}" value="{{ $show_questions->question_option_3 }}">
                    <label for="{{$show_questions->question_option_3}}">{{ $show_questions->question_option_3 }}</label>
                  </label>
                  @if(isset($show_questions->question_option_4))
                  <label class="radio-inline surveyquestion_option">
                    <input type="radio" name="{{$show_questions->question_option_4}}" id="{{$show_questions->question_option_4}}" value="{{ $questionData[$counter]->question_option_4 }}">
                    <label for="{{$show_questions->question_option_4}}">{{ $show_questions->question_option_4 }}</label>
                  </label>
                  @endif

                  @php
                  }
                  @endphp

                  <input type="hidden" name="question_position" value="{{ $show_questions->question_position }}">
                  <input type="hidden" name="question_answer_title" value="{{ $show_questions->question_title }}">
                  <input type="hidden" name="campaign_id" value="{{ $show_questions->question_campaign_id }}">


                </div>

                @endforeach
                @endif
                @php
                $counter = $counter + 1;
                @endphp
                <input type="hidden" name="counter" value="{{$counter}}">
                <input type="hidden" name="questionDataJson" value="{{$questionDataJson}}">
                <input type="hidden" name="countArray" value="{{$countArray}}">

                @if(!isset($message))

                <div class="submitBtnWrap">

                  <button type="submit" class="btn btn-lg">Submit</button>
                </div>

                @endif
              </div>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>

</div>


@endsection
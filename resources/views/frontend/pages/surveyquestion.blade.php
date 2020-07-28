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
    <div class="modal-content" style="text-align: center;margin-left: -20%;">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <!-- <h4 class="modal-title">Modal Header</h4> -->
      </div>
      <div class="modal-body">


@if(isset($LancerHistory_details))           
        <h5 style="text-align: center;">Review question you have answered.</h5>
        <br>
        @foreach($LancerHistory_details as $data[0])
          <div style="background-color: #F8F2F3;border-radius: 10px;">
            <br>
            <h6 style="color: #CE367F;">&nbsp;Question:&nbsp;&nbsp;{{ $data[0]->question_answer_title }}</h6>
            <h6 style="color: #00b386;">&nbsp;Your Answer:&nbsp;
              @php
              $camp_id=$data[0]->answer_campaign_id;
              $question_position=$data[0]->answer_question_id;
              $mbl=$data[0]->answer_participate_mobile;

                  if(($data[0]->question_answer_option_1) && ($data[0]->question_answer_option_2) && ($data[0]->question_answer_option_3) && ($data[0]->question_answer_option_4)){
              @endphp
                No Answer
              @php
                  }else{
              @endphp

              {{ $data[0]->question_answer_option_1 }} 
              {{ $data[0]->question_answer_option_2 }} 
              {{ $data[0]->question_answer_option_3 }} 
              {{ $data[0]->question_answer_option_4 }}
              @php
                }
              @endphp
            </h6>
            <br>
          </div>
          <br>
        @endforeach
      @endif
          
          <h5 style="text-align: center;">
             <button style="background-color: #CE367F;color: #ffffff;height: 45px;width: 200px;tex"  type="button" class="btn btn-default" data-dismiss="modal">Submit</button>
          </h5>

      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div> -->
    </div>

  </div>
</div>

<div style="margin-top: -70px;position: relative;border-radius: 8px;" class="container text-left ourFeatures secMarginBottom bg-white">
  <div class="row">


      <div class="col-sm-9">
        <form class="form-horizontal" role="form" method="POST" action="{{ url('/participateQuestionAnswerStore') }}">
          <br>
          {{ csrf_field() }}
          
          @if(isset($message))
                                <script type="text/javascript">
                    $(window).load(function(){        
                      $('#myModal').modal('show');
                    }); 
                </script>


          <h3 class="align-right" style="color: #CE367F;text-align: center;">Successfully submitted.</h3>
         @endif
          @if($questionData)


              <h3 style="color: #CE367F;margin-left: 20px;">{{ $questionData[$counter]->question_title }}</h3>

@php
if($questionData[$counter]->question_type=='single'){
@endphp

                <label class="radio-inline surveyquestion_option">
    <input type="radio" name="question_optn" value="{{ $questionData[$counter]->question_option_1 }}">
    <input hidden name="question_option_1" value="{{ $questionData[$counter]->question_option_1 }}">
                  <label>&nbsp;{{ $questionData[$counter]->question_option_1 }}</label>
                </label>
                <label class="radio-inline surveyquestion_option">
    <input type="radio" name="question_optn" value="{{ $questionData[$counter]->question_option_2 }}">
    <input hidden name="question_option_2" value="{{ $questionData[$counter]->question_option_2 }}">
                  <label>&nbsp;{{ $questionData[$counter]->question_option_2 }}</label>
                </label>
                <label class="radio-inline surveyquestion_option">
    <input type="radio" name="question_optn"  value="{{ $questionData[$counter]->question_option_3 }}">
    <input hidden name="question_option_3" value="{{ $questionData[$counter]->question_option_3 }}">
                  <label>&nbsp;{{ $questionData[$counter]->question_option_3 }}</label>
                </label>
                @if(isset($questionData[$counter]->question_option_4))
                <label class="radio-inline surveyquestion_option">
    <input type="radio" name="question_optn" value="{{ $questionData[$counter]->question_option_4 }}">
    <input hidden name="question_option_4" value="{{ $questionData[$counter]->question_option_4 }}">
                  <label>&nbsp;{{ $questionData[$counter]->question_option_4 }}</label>
                </label>
                @endif

                <input type="hidden"  name="question_type" value="single">

@php
}else{
@endphp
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
@php
   } 
@endphp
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
              @php
              if(isset($is_disclose)){
              $is_disclose=$is_disclose;}
              else{$is_disclose=0;}
              @endphp
              <input type="hidden" name="is_disclose" value="{{$is_disclose}}">

              @if(!isset($message))
                  <br>
                  @if($counter>1)
                  
                  <button onclick="history.go(-1);return false;" style="background-color: #CE367F;color: #ffffff;width: 190px;padding: 20px;margin: 20px;" class="btn btn-lg">Previous</button>

                  <button style="background-color: #CE367F;color: #ffffff;width: 190px;padding: 20px;margin: 20px;" type="submit" class="btn btn-lg">Submit&nbsp;&&nbsp;Next</button>

                  <button style="background-color: #CE367F;color: #ffffff;width: 190px;padding: 20px;margin: 20px;" type="submit" class="btn btn-lg">Skip</button> <br><br><br><br>

                  @endif 
                  @if($counter==1)

                  <button style="background-color: #CE367F;color: #ffffff;width: 300px;padding: 20px;margin: 20px;" type="submit" class="btn btn-lg">Submit&nbsp;&&nbsp;Next</button>

                  <button style="background-color: #CE367F;color: #ffffff;width: 300px;padding: 20px;margin: 20px;" type="submit" class="btn btn-lg">Skip</button> <br><br><br><br>

                  @endif  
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
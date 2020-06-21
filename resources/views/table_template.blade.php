
    <div class="container">
      @php
      if($role=='12') {
      @endphp
        @if(isset($LancerHistory_details))

          <h6>&nbsp;Survey Name: {{ $LancerHistory_det->campaign_title }}</h6>
          <h6>&nbsp;Start Date: {{ $LancerHistory_det->campaign_start_date }}</h6>
          <h6>&nbsp;End Date: {{ $LancerHistory_det->campaign_end_date }}</h6>           
          
          @foreach($LancerHistory_details as $data[0])
            <div style="background-color: #F8F2F3;border-radius: 10px;">
              <br>
              <h6 style="color: #CE367F;">&nbsp;Question:&nbsp;&nbsp;{{ $data[0]->question_answer_title }}</h6>
              <h6 style="color: #00b386;">&nbsp;Your Answer:&nbsp;{{ $data[0]->question_answer_option_1 }} {{ $data[0]->question_answer_option_2 }} {{ $data[0]->question_answer_option_3 }} {{ $data[0]->question_answer_option_4 }}</h6>
              <br>
            </div>
            <br>
          @endforeach
        @endif
      @php
    }
      @endphp



       @php
      if($role=='11') {
      @endphp
        <p>ki</p>
       <!--  @if(isset($L_details))
          @foreach($L_details as $data[0])

              <h6 style="color: #CE367F;">&nbsp;Question:&nbsp;&nbsp;{{ $data[0]->question_title }}</h6>

          @endforeach

        @endif -->

      @php
    }
      @endphp



    </div>

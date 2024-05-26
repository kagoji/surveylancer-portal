<div class="container">
  @php
    if($view_type=='history') {
  @endphp
    @if(isset($LancerHistory_details))

      <h6>&nbsp;Survey Name: {{ $LancerHistory_det->campaign_title }}</h6>
      <h6>&nbsp;Start Date: {{ $LancerHistory_det->campaign_start_date }}</h6>
      <h6>&nbsp;End Date: {{ $LancerHistory_det->campaign_end_date }}</h6>

        @foreach($LancerHistory_details as $data)
        <div style="background-color: #F8F2F3;border-radius: 10px;">
          <br>
          <h6 style="color: #CE367F;">&nbsp;Question:&nbsp;&nbsp;{{ $data->question_answer_title }}</h6>
          
          @if($data->answer_type == 'mcq' || $data->answer_type == 'dropdown' || $data->answer_type == 'rating' || $data->answer_type == 'slider')

            @php
              $question_ans_counter=0;
            @endphp
             @for ($i=1;$i<=11;$i++) 
              @php $option='question_answer_option_' .$i; if(isset($data->$option) &&
                !empty($data->$option))
                $question_ans_counter
              @endphp

              @if( isset($data->$option) && !empty($data->$option))
                @if($question_ans_counter==0)
                &nbsp&nbsp&nbsp{{ $data->$option }}
                @php
                $question_ans_counter++;
                @endphp
                @else
                &nbsp&nbsp&nbsp{{ $data->$option }}
                @endif
              @endif

            @endfor

          @endif
          

          @if($data->answer_type == 'emoji')

          @php
            $question_ans_counter=0;
          @endphp
             @for ($i=1;$i<=11;$i++) 
              @php $option='question_answer_option_' .$i; if(isset($data->$option) &&
                !empty($data->$option))

                $question_ans_counter
              @endphp

              @if( isset($data->$option) && !empty($data->$option))
                @if($question_ans_counter==0)                
                @if($data->$option == 1 )
                &nbsp&nbsp&nbsp<img style="width: 10%"
                          src="/assets/images/emoji_5.png"
                          alt="Emoji image"
                          class="img-fluid">

                      @elseif($data->$option == 2 )
                      &nbsp&nbsp&nbsp<img style="width: 10%"
                                  src="/assets/images/emoji_4.png"
                                  alt="Emoji image"
                                  class="img-fluid">

                      @elseif($data->$option == 3 )
                      &nbsp&nbsp&nbsp<img style="width: 10%"
                                  src="/assets/images/emoji_3.png"
                                  alt="Emoji image"
                                  class="img-fluid">

                          @elseif($data->$option == 4 )
                          &nbsp&nbsp&nbsp<img style="width: 10%"
                                      src="/assets/images/emoji_2.png"
                                      alt="Emoji image"
                                      class="img-fluid">

                              @elseif($data->$option == 5 )
                              &nbsp&nbsp&nbsp<img style="width: 10%"
                                          src="/assets/images/emoji_1.png"
                                          alt="Emoji image"
                                          class="img-fluid">
                      @endif


                @php
                $question_ans_counter++;
                @endphp
                @else
                &nbsp&nbsp&nbsp{{ $data->$option }}
                @endif
              @endif

            @endfor

          @endif

          @if($data->answer_type == 'image')
          @php
              $question_ans_counter=0;
            @endphp
             @for ($i=1;$i<=11;$i++) 
              @php $option='question_answer_option_' .$i; if(isset($data->$option) &&
                !empty($data->$option))
                $imgField = 'question_option_'.$i.'_image';
                $question_ans_counter
              @endphp

              @if( isset($data->$option) && !empty($data->$option))
                @if($question_ans_counter==0)                
                &nbsp&nbsp&nbsp<img style="width: 10%"
                  src="{{ $data->$imgField }}"
                  alt=""
                  class="img-fluid">
                @php
                $question_ans_counter++;
                @endphp
                @else
                {{ $data->$option }}
                @endif
              @endif

            @endfor

          @endif          

          @if($data->answer_type == 'text')

          <h6>&nbsp&nbsp&nbsp{{ $data->question_answer_text_value}}</h6>

          @endif

          @if($data->answer_type == 'audio')

          <h6>
            <audio controls id="audioPlayer">
                <source src="{{ $data->question_answer_audio_value??''}}" type="audio/wav" >                                                                                                                                    
            </audio>
          </h6>

          @endif
        




          <br>
        </div>
        <br>
        @endforeach
    @endif
  @php
  }
  @endphp



  @php
    if($view_type=='assign-history') {

  @endphp

  @if(isset($result_numberOfQuestions))
    @foreach($result_numberOfQuestions as $data[0])

      @php
        $question_id=$data[0]->answer_question_id
      @endphp
      <div style="background-color: #F8F2F3;border-radius: 10px;">
        <br>
        <h6 style="color: #CE367F;">&nbsp;Question:&nbsp;&nbsp;{{ $question_name=$data[0]->question_answer_title }}</h6>

        @php
        $count_option1=0;
        $count_option2=0;
        $count_option3=0;
        $count_option4=0;


        foreach($result_all_content as $datas[0])


        if($question_id==$datas[0]->answer_question_id){


        if($datas[0]->question_answer_option_1){

            $count_option1=$count_option1+1;
            $op_name1=$datas[0]->question_answer_option_1;

        }
        if($datas[0]->question_answer_option_2){

            $count_option2=$count_option2+1;
            $op_name2=$datas[0]->question_answer_option_2;

        }
        if($datas[0]->question_answer_option_3){

          $count_option3=$count_option3+1;
          $op_name3=$datas[0]->question_answer_option_3;

        }
        if($datas[0]->question_answer_option_4){

        $count_option4=$count_option4+1;
        $op_name4=$datas[0]->question_answer_option_4;

        }

        }


        $total= $count_option1 + $count_option2 + $count_option3 + $count_option4;
        @endphp
        <!-- Rana Vai Start:: -->
        <!-- value01===@php echo number_format($count_option1*100/$total)." "; @endphp %
    value02===@php echo number_format($count_option2*100/$total)." "; @endphp %
    value03===@php echo number_format($count_option3*100/$total)." "; @endphp %
    value04===@php echo number_format($count_option4*100/$total)." "; @endphp % -->

        <h6 style="color: #00b386;">&nbsp;Peoples Vote:</h6><br>

        <h6> &nbsp;
          <span style="background-color: #ffffff;margin: 5px;padding:5px;">A: <span style="color: #FFB925;">@php echo
              number_format($count_option1*100/$total)." "; @endphp %</span></span>
          <span style="background-color: #ffffff;margin: 5px;padding:5px;">B: <span style="color: #FFB925;">@php echo
              number_format($count_option2*100/$total)." "; @endphp %</span></span>
          <span style="background-color: #ffffff;margin: 5px;padding:5px;">C: <span style="color: #FFB925;">@php echo
              number_format($count_option3*100/$total)." "; @endphp %</span></span>
          <span style="background-color: #ffffff;margin: 5px;padding:5px;">D: <span style="color: #FFB925;">@php echo
              number_format($count_option4*100/$total)." "; @endphp %</span></span>
        </h6>
        &nbsp;



        <!-- Rana Vai end:: -->
      </div>
      <br>

    @endforeach

  @endif

  @php
  }
  @endphp



</div>
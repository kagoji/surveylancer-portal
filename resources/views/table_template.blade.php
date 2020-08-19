<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js">
</script>
<script type="text/javascript" src="https://code.highcharts.com/highcharts.js"></script>

<div class="containerna" style="width: 400px; height: 350px; margin: 0 auto"></div>
<script  type="text/javascript"  language="JavaScript">
  $(document).ready(function() {
    var chart = {
      plotBackgroundColor: null,
      plotBorderWidth: 0,
      plotShadow: false
    };
    var title = {
      text: 'Browser<br>shares',
      align: 'center',
      verticalAlign: 'middle',
      y: 50
    };
    var tooltip = {
      pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
    };
    var plotOptions = {
      pie: {
        dataLabels: {
          enabled: true,
          distance: -50,

          style: {
            fontWeight: 'bold',
            color: 'white',
            textShadow: '0px 1px 2px black'
          }
        },
        startAngle: -90,
        endAngle: 90,
        center: ['50%', '75%']
      }
    };
    var series = [{
      type: 'pie',
      name: 'Browser share',
      innerSize: '50%',
      data: [
        ['55', 55],
        ['25', 25],
        ['20', 20],
      ]
    }];

    var json = {};
    json.chart = chart;
    json.title = title;
    json.tooltip = tooltip;
    json.series = series;
    json.plotOptions = plotOptions;
    $('.containerna').highcharts(json);
  });
</script>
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
    <h6 style="color: #00b386;">&nbsp;Your Answer:&nbsp;
      @php
      $camp_id=$data[0]->answer_campaign_id;
      $question_position=$data[0]->answer_question_id;
      $mbl=$data[0]->answer_participate_mobile;

      if((!$data[0]->question_answer_option_1) && (!$data[0]->question_answer_option_2) && (!$data[0]->question_answer_option_3) && (!$data[0]->question_answer_option_4)){
      @endphp
      <a style="text-decoration: none;" href='{{url("resubmit/$camp_id/$question_position/$mbl")}}'>Resubmit</a>
      @php
      }
      @endphp

      {{ $data[0]->question_answer_option_1 }}
      {{ $data[0]->question_answer_option_2 }}
      {{ $data[0]->question_answer_option_3 }}
      {{ $data[0]->question_answer_option_4 }}
    </h6>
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

    <!-- <h6> &nbsp;
      <span style="background-color: #ffffff;margin: 5px;padding:5px;">A: <span style="color: #FFB925;">@php echo number_format($count_option1*100/$total)." "; @endphp %</span></span>
      <span style="background-color: #ffffff;margin: 5px;padding:5px;">B: <span style="color: #FFB925;">@php echo number_format($count_option2*100/$total)." "; @endphp %</span></span>
      <span style="background-color: #ffffff;margin: 5px;padding:5px;">C: <span style="color: #FFB925;">@php echo number_format($count_option3*100/$total)." "; @endphp %</span></span>
      <span style="background-color: #ffffff;margin: 5px;padding:5px;">D: <span style="color: #FFB925;">@php echo number_format($count_option4*100/$total)." "; @endphp %</span></span>
    </h6> -->




    <!-- Rana Vai end:: -->
  </div>
  <br>

  @endforeach

  @endif

  @php
  }
  @endphp



</div>
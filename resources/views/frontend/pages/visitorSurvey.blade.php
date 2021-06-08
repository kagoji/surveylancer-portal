@extends('frontend.layouts.VisitorSurveyApp')
@section('title', 'Survey Question')
@section('content')
    <!-- Page Content -->
    <style type="text/css">
        input[type=radio]:checked + label {

            color: #CE367F;

            font-style: normal;

        }
    </style>

    <script type="text/javascript" src="{{asset('frontend/scroll/jquery.min.js')}}"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

    @php


        $now=date('Y-m-d H:i:s');
        $date=date('Y-m-d');

        if(isset($_REQUEST['publisher_id'])){

            $publisher_id=$_REQUEST['publisher_id'];
                    session(['publisher_id' => $publisher_id]);

            $click_id=$publisher_id."_".rand(000000001,999999999);
            $publisher_msisdn='';
            $click_status=1;


            $trafic_data['publisher_id']=$publisher_id;
            $trafic_data['click_id']=$click_id;
            $trafic_data['publisher_campaign_id'] = $camp_id;
            $trafic_data['click_date']=$date;
            $trafic_data['click_status']=$click_status;
            $trafic_data['publisher_msisdn']=$publisher_msisdn;
            $trafic_data['created_at']=$now;
            $trafic_data['updated_at']=$now;

            $trafic_data_insert = \DB::table('trafic_tbl')->insert($trafic_data);


            function click_id_function($length) {
                $key = '';
                $keys = array_merge(range(0, 9),range('a', 'z'),range(0, 9),range('A','Z'));
                for ($i = 0; $i < $length; $i++) { $key .=$keys[array_rand($keys)]; } return $key;
            }
        }

    @endphp

    <div id="myModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <!-- Modal content-->
            <div class="modal-content">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <div class="modal-body">

                    <h5 style="text-align: center;"><b>Dear User</b></h3>
                        <p style="text-align: center;">You have to login for exciting gifts & offers.</p>
                        <p style="text-align: center;">
                            <a href="{{route('survey-login')}}" type="button"
                               style="color: #ffffff;height: 40px;width: 200px;background-color: green;"
                               class="btn "><b>Sign In</b></a>
                        </p>

                        <br>
                        <h5 style="text-align: center;">
                            <span style="font-size: 14px; display: block;">Don't have an account?</span><br>
                            <a href='{{url('/survey-otp')}}' type="button"
                               style="background-color: #CE367F;color: #ffffff;height: 40px;width: 200px;" class="btn ">Sign
                                Up</a>
                        </h5>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>

        </div>
    </div>


    @if($message=='Completed')
        <script>
            $(document).ready(function () {
                $("#myModal").modal("show");

                $("#myBtn").click(function () {
                    $("#myModal").modal("hide");
                });

                $("#myModal").on('hide.bs.modal', function () {
                    //alert('hi.');
                    window.location.href = '{{url("AnonymousStore")}}';
                });
            });
        </script>
        <br><h5 style="text-align: center;color: #CE367F; margin-bottom: 150px;">You have to sign up for exciting gift
            offer.</h5>

    @else

        @if(!is_object($questionInfo))
            @php
                header("Location: " . URL::to('/'), true, 302);
                exit();
            @endphp
        @endif

        <div class="questionAnswerStoreWrap translate survey-body modern-browser">
            <div class="container">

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

                @if(is_object($questionInfo))
                    <div class="row">
                        <div class="col-sm-12 col-12">
                            <article class="survey-page survey-page-white auto-scroll">
                                <form class="form-horizontal" role="form" method="POST"
                                      action="{{ url('/VisitorQuestionAnswerSubmit') }}" novalidate
                                      data-survey-page-form>

                                    {{ csrf_field() }}

                                    <input hidden name="campaign_id" value="{{$campaign_id}}" type="text">

                                    <div class="qutionBodyContent">
                                        <div class="topSecSurv">
                                            @if($questionInfo->select_campaign)
                                                <div class="sliderText">
                                                    <h5>{{$questionInfo->select_campaign->category_name}}
                                                    </h5>
                                                    <h3>{{ $questionInfo->select_campaign->campaign_title }}</h3>
                                                    <p>
                                                        Duration: {{ $questionInfo->select_campaign->campaign_start_date}}
                                                        <span>to</span> {{ $questionInfo->select_campaign->campaign_end_date}}
                                                    </p>
                                                    <p>{{$questionInfo->select_campaign->campaign_description}}</p>
                                                </div>
                                            @else
                                                <div class="alert alert-danger"> Campaign Not Found !</div>
                                            @endif
                                        </div>
                                            
                                            @if(isset($questionInfo->all_question) && count($questionInfo->all_question)>0)
                                            <div class="questions clearfix">
                                                @foreach($questionInfo->all_question as $Questionary)

                                                    @php
                                                        if($Questionary->question_type=='multi'){
                                                    @endphp


                                                    <div class="question-click-shield" tabindex="-1"></div>
                                                    <div class="question-row clearfix overlay" tabindex="-1">
                                                        <div data-question-type="multiple_choice_vertical_two_col"
                                                             data-rq-question-type="multiple_choice_vertical_two_col"
                                                             class="question-container">
                                                            <div
                                                                id="{{ $Questionary->question_position}}question-field-1046553673"
                                                                data-qnumber="{{ $Questionary->question_position}}"
                                                                data-qdispnumber="{{ $Questionary->question_position}}"
                                                                data-question-id="{{ $Questionary->question_position}}1046553673"
                                                                class=" question-multiple-choice qn question vertical_two_col">
                                                                <h3 class="screenreader-only">Question Title</h3>
                                                                <fieldset class=" question-fieldset">
                                                                    <p class="quenstionCountdown">{{ $Questionary->question_position}}
                                                                        / {{ $numOfQuestion }}</p>
                                                                    <legend class="question-legend">
                                                                        <h4 id="question-title-1046553673"
                                                                            class="question-title-container"><span
                                                                                class="required-asterisk notranslate">*</span><span
                                                                                class="question-number notranslate">{{ $Questionary->question_position}}<span
                                                                                    class="question-dot">. </span></span><span
                                                                                class="user-generated notranslate"> {{ $Questionary->question_title }}</span>
                                                                        </h4>
                                                                    </legend>


                                                                    <input hidden type="text" name="count"
                                                                           value="{{$Questionary->question_position}}">

                                                                <!-- question_option_1{{$Questionary->id}} -->
                                                                    <input hidden
                                                                           name="{{$Questionary->question_position}}[]"
                                                                           value="{{$Questionary->question_position}}"
                                                                           type="text">
                                                                    <input hidden
                                                                           name="{{ $Questionary->question_position}}[]"
                                                                           value="{{ $Questionary->question_title }}"
                                                                           type="text">

                                                                    <div class="question-body clearfix notranslate ">
                                                                        <div
                                                                            class="answer-option-colanswer-option-col-2">


                                                                            <div class="answer-option-cell">
                                                                                <div data-sm-checkbox
                                                                                     class="checkbox-button-container ">
                                                                                    <input
                                                                                        id="{{ $Questionary->question_position}}_1"
                                                                                        name="{{ $Questionary->question_position}}[]"
                                                                                        type="checkbox"
                                                                                        class="checkbox-button-input "
                                                                                        value="{{ $Questionary->question_option_1 }}_1"/><label
                                                                                        class="answer-label checkbox-button-label no-touch touch-sensitive clearfix"
                                                                                        for="{{ $Questionary->question_position}}_1"><span
                                                                                            class="checkbox-button-display "></span><span
                                                                                            class="checkbox-button-label-text question-body-font-theme user-generated ">{{ $Questionary->question_option_1}}</span></label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="answer-option-cell">
                                                                                <div data-sm-checkbox
                                                                                     class="checkbox-button-container ">
                                                                                    <input
                                                                                        id="{{ $Questionary->question_position}}_2"
                                                                                        name="{{ $Questionary->question_position}}[]"
                                                                                        type="checkbox"
                                                                                        class="checkbox-button-input "
                                                                                        value="{{ $Questionary->question_option_2 }}_2"/><label
                                                                                        class="answer-label checkbox-button-label no-touch touch-sensitive clearfix"
                                                                                        for="{{ $Questionary->question_position}}_2"><span
                                                                                            class="checkbox-button-display "></span><span
                                                                                            class="checkbox-button-label-text question-body-font-theme user-generated ">{{ $Questionary->question_option_2}}</span></label>
                                                                                </div>
                                                                            </div>
                                                                            @php
                                                                                if(isset($Questionary->question_option_3)){
                                                                                  if($Questionary->question_option_3!=''){
                                                                            @endphp
                                                                            <div class="answer-option-cell">
                                                                                <div data-sm-checkbox
                                                                                     class="checkbox-button-container ">
                                                                                    <input
                                                                                        id="{{ $Questionary->question_position}}_3"
                                                                                        name="{{ $Questionary->question_position}}[]"
                                                                                        type="checkbox"
                                                                                        class="checkbox-button-input "
                                                                                        value="{{ $Questionary->question_option_3 }}_3"/><label
                                                                                        class="answer-label checkbox-button-label no-touch touch-sensitive clearfix"
                                                                                        for="{{ $Questionary->question_position}}_3"><span
                                                                                            class="checkbox-button-display "></span><span
                                                                                            class="checkbox-button-label-text question-body-font-theme user-generated ">{{ $Questionary->question_option_3}}</span></label>
                                                                                </div>
                                                                            </div>

                                                                            @php
                                                                                } }
                                                                                if(isset($Questionary->question_option_4)){
                                                                                  if($Questionary->question_option_4!=''){
                                                                            @endphp
                                                                            <div class="answer-option-cell">
                                                                                <div data-sm-checkbox
                                                                                     class="checkbox-button-container ">
                                                                                    <input
                                                                                        id="{{ $Questionary->question_position}}_4"
                                                                                        name="{{ $Questionary->question_position}}[]"
                                                                                        type="checkbox"
                                                                                        class="checkbox-button-input "
                                                                                        value="{{ $Questionary->question_option_4 }}_4"/><label
                                                                                        class="answer-label checkbox-button-label no-touch touch-sensitive clearfix"
                                                                                        for="{{ $Questionary->question_position}}_4"><span
                                                                                            class="checkbox-button-display "></span><span
                                                                                            class="checkbox-button-label-text question-body-font-theme user-generated ">{{ $Questionary->question_option_4}}</span></label>
                                                                                </div>
                                                                            </div>

                                                                        <!-- @php
                                                                            //}
                                                                            //if(isset($Questionary->question_option_5)){
                                                                        @endphp
                                                                            <div class="answer-option-cell">
                                                                              <div data-sm-checkbox class="checkbox-button-container "><input id="{{ $Questionary->question_position}}_5" name="{{ $Questionary->question_position}}[]" type="checkbox" class="checkbox-button-input " value="{{ $Questionary->question_option_5 }}_5" /><label class="answer-label checkbox-button-label no-touch touch-sensitive clearfix" for="{{ $Questionary->question_position}}_5"><span class="checkbox-button-display "></span><span class="checkbox-button-label-text question-body-font-theme user-generated ">{{ $Questionary->question_option_5}}</span></label></div>
                              </div> -->

                                                                        @php
                                                                            } }
                                                                        @endphp

                                                                        <!-- <div class="answer-option-cell">
                                <div data-sm-checkbox class="checkbox-button-container "><input id="{{ $Questionary->question_position}}1046553673_10800231745" name="1046553673[]" type="checkbox" class="checkbox-button-input " value="10800231745" data-other-answer /><label class="answer-label checkbox-button-label no-touch touch-sensitive clearfix" for="{{ $Questionary->question_position}}1046553673_10800231745"><span class="checkbox-button-display "></span><span class="checkbox-button-label-text question-body-font-theme user-generated ">Other (please specify)</span></label></div><input id="1046553673_other" name="1046553673_other" type="text" class="text other-answer-text" size="50" aria-label="Other (please specify)" data-other-text />
                              </div> -->

                                                                        </div>
                                                                    </div>
                                                                </fieldset>
                                                            </div>
                                                        </div>

                                                        <script>
                                                            $(document).ready(function () {
                                                                $("#{{ $Questionary->question_position}}question-field-1046553673 input[type=checkbox]").on("click", function () {
                                                                    $("#{{ $Questionary->question_position}}Should_Be_Same_ID").removeClass('hide');
                                                                });
                                                            });
                                                        </script>

                                                        <button
                                                            id="{{ $Questionary->question_position}}Should_Be_Same_ID"
                                                            class="new-button ok-button user-generated notranslate hide"
                                                            type="submit">OK
                                                        </button>
                                                    </div>


                                                    @php
                                                        }elseif($Questionary->question_type=='single'){
                                                    @endphp


                                                    <input hidden type="text" name="count"
                                                           value="{{$Questionary->question_position}}">

                                                    <div class="question-click-shield" tabindex="-1"></div>
                                                    <div class="question-row clearfix overlay" tabindex="-1">
                                                        <div data-question-type="single_choice_vertical_two_col"
                                                             data-rq-question-type="single_choice_vertical_two_col"
                                                             class="question-container">
                                                            <div id="question-field-617913915" data-qnumber="5"
                                                                 data-qdispnumber="5" data-question-id="617913915"
                                                                 class=" question-single-choice-radio qn question vertical_two_col">
                                                                <h3 class="screenreader-only">Question Title</h3>
                                                                <fieldset class=" question-fieldset"
                                                                          data-radio-button-group>
                                                                    <p class="quenstionCountdown">{{ $Questionary->question_position}}
                                                                        / {{ $numOfQuestion }}</p>
                                                                    <legend class="question-legend">
                                                                        <h4 id="question-title-617913915"
                                                                            class="question-title-container"><span
                                                                                class="required-asterisk notranslate">*</span><span
                                                                                class="question-number notranslate">{{ $Questionary->question_position}}<span
                                                                                    class="question-dot">.</span></span><span
                                                                                class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                        </h4>
                                                                    </legend>
                                                                    <div class="question-body clearfix notranslate ">
                                                                        <div
                                                                            class="answer-option-colanswer-option-col-2">


                                                                        <!-- question_option_1{{$Questionary->id}} -->
                                                                            <input hidden
                                                                                   name="{{$Questionary->question_position}}[]"
                                                                                   value="{{$Questionary->question_position}}"
                                                                                   type="text">
                                                                            <input hidden
                                                                                   name="{{ $Questionary->question_position}}[]"
                                                                                   value="{{ $Questionary->question_title }}"
                                                                                   type="text">

                                                                            <div class="answer-option-cell">
                                                                                <div data-sm-radio-button
                                                                                     class="radio-button-container "
                                                                                     aria-labelledby="question-title-617913915">
                                                                                    <input
                                                                                        name="{{ $Questionary->question_position}}[]"
                                                                                        value="{{ $Questionary->question_option_1}}_1"
                                                                                        id="{{ $Questionary->question_position}}617913915_7160658931"
                                                                                        aria-labelledby="{{ $Questionary->question_position}}617913915_7160658931_label"
                                                                                        type="radio" role="radio"
                                                                                        class="radio-button-input "
                                                                                        aria-checked="{}"/><label
                                                                                        data-sm-radio-button-label
                                                                                        id="{{ $Questionary->question_position}}617913915_7160658931_label"
                                                                                        class="answer-label radio-button-label no-touch touch-sensitive clearfix"
                                                                                        for="{{ $Questionary->question_position}}617913915_7160658931"><span
                                                                                            class="radio-button-label-text question-body-font-theme user-generated ">{{ $Questionary->question_option_1}}</span></label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="answer-option-cell">
                                                                                <div data-sm-radio-button
                                                                                     class="radio-button-container "
                                                                                     aria-labelledby="question-title-617913915">
                                                                                    <input
                                                                                        name="{{ $Questionary->question_position}}[]"
                                                                                        value="{{ $Questionary->question_option_2}}_2"
                                                                                        id="{{ $Questionary->question_position}}617913915_7160658932"
                                                                                        aria-labelledby="617913915_7160658932_label"
                                                                                        type="radio" role="radio"
                                                                                        class="radio-button-input "
                                                                                        aria-checked="{}"/><label
                                                                                        data-sm-radio-button-label
                                                                                        id="617913915_7160658932_label"
                                                                                        class="answer-label radio-button-label no-touch touch-sensitive clearfix"
                                                                                        for="{{ $Questionary->question_position}}617913915_7160658932"><span
                                                                                            class="radio-button-label-text question-body-font-theme user-generated ">{{ $Questionary->question_option_2}}</span></label>
                                                                                </div>
                                                                            </div>
                                                                            @php
                                                                                if(isset($Questionary->question_option_3)){
                                                                                  if($Questionary->question_option_3!=''){
                                                                            @endphp
                                                                            <div class="answer-option-cell">
                                                                                <div data-sm-radio-button
                                                                                     class="radio-button-container "
                                                                                     aria-labelledby="question-title-617913915">
                                                                                    <input
                                                                                        name="{{ $Questionary->question_position}}[]"
                                                                                        value="{{ $Questionary->question_option_3}}_3"
                                                                                        id="{{ $Questionary->question_position}}617913915_7160658933"
                                                                                        aria-labelledby="617913915_7160658933_label"
                                                                                        type="radio" role="radio"
                                                                                        class="radio-button-input "
                                                                                        aria-checked="{}"/><label
                                                                                        data-sm-radio-button-label
                                                                                        id="617913915_7160658933_label"
                                                                                        class="answer-label radio-button-label no-touch touch-sensitive clearfix"
                                                                                        for="{{ $Questionary->question_position}}617913915_7160658933"><span
                                                                                            class="radio-button-label-text question-body-font-theme user-generated ">{{ $Questionary->question_option_3}}</span></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        @php
                                                                            } }
                                                                            if(isset($Questionary->question_option_4)){
                                                                              if($Questionary->question_option_4!=''){
                                                                        @endphp
                                                                        <div
                                                                            class="answer-option-colanswer-option-col-2">
                                                                            <div class="answer-option-cell">
                                                                                <div data-sm-radio-button
                                                                                     class="radio-button-container "
                                                                                     aria-labelledby="question-title-617913915">
                                                                                    <input
                                                                                        name="{{ $Questionary->question_position}}[]"
                                                                                        value="{{ $Questionary->question_option_4}}_4"
                                                                                        id="{{ $Questionary->question_position}}617913915_7160658934"
                                                                                        aria-labelledby="617913915_7160658934_label"
                                                                                        type="radio" role="radio"
                                                                                        class="radio-button-input "
                                                                                        aria-checked="{}"/><label
                                                                                        data-sm-radio-button-label
                                                                                        id="617913915_7160658934_label"
                                                                                        class="answer-label radio-button-label no-touch touch-sensitive clearfix"
                                                                                        for="{{ $Questionary->question_position}}617913915_7160658934"><span
                                                                                            class="radio-button-label-text question-body-font-theme user-generated ">{{ $Questionary->question_option_4}}</span></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        @php
                                                                            } }
                                                                        @endphp
                                                                    </div>
                                                                </fieldset>
                                                            </div>
                                                        </div>
                                                        <button id="617913915-ok"
                                                                class="new-button ok-button user-generated notranslate hide"
                                                                type="submit">OK
                                                        </button>
                                                    </div>

                                                    @php
                                                        }elseif($Questionary->question_type=='singleWithOption'){
                                                    @endphp


                                                    <div class="question-click-shield" tabindex="-1"></div>
                                                    <div class="question-row clearfix overlay" tabindex="-1">
                                                        <div data-question-type="single_choice_vertical_two_col"
                                                             data-rq-question-type="single_choice_vertical_two_col"
                                                             class="question-container">
                                                            <div id="question-field-617913919" data-qnumber="9"
                                                                 data-qdispnumber="9" data-question-id="617913919"
                                                                 class=" question-single-choice-radio qn question vertical_two_col">
                                                                <h3 class="screenreader-only">Question Title</h3>
                                                                <fieldset class=" question-fieldset"
                                                                          data-radio-button-group>
                                                                    <legend class="question-legend">
                                                                        <h4 id="question-title-617913919"
                                                                            class="question-title-container"><span
                                                                                class="required-asterisk notranslate">*</span><span
                                                                                class="question-number notranslate">{{ $Questionary->question_position}}<span
                                                                                    class="question-dot">.</span></span><span
                                                                                class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                        </h4>
                                                                    </legend>
                                                                    <div class="question-body clearfix notranslate ">
                                                                        <div
                                                                            class="answer-option-colanswer-option-col-2">
                                                                            <div class="answer-option-cell">
                                                                                <div data-sm-radio-button
                                                                                     class="radio-button-container "
                                                                                     aria-labelledby="question-title-617913919">
                                                                                    <input id="617913919_7160658959"
                                                                                           aria-labelledby="617913919_7160658959_label"
                                                                                           name="617913919" type="radio"
                                                                                           role="radio"
                                                                                           class="radio-button-input "
                                                                                           value="7160658959"
                                                                                           aria-checked="{}"/><label
                                                                                        data-sm-radio-button-label
                                                                                        id="617913919_7160658959_label"
                                                                                        class="answer-label radio-button-label no-touch touch-sensitive clearfix"
                                                                                        for="617913919_7160658959"><span
                                                                                            class="radio-button-label-text question-body-font-theme user-generated ">Debit card</span></label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="answer-option-cell">
                                                                                <div data-sm-radio-button
                                                                                     class="radio-button-container "
                                                                                     aria-labelledby="question-title-617913919">
                                                                                    <input id="617913919_7160658958"
                                                                                           aria-labelledby="617913919_7160658958_label"
                                                                                           name="617913919" type="radio"
                                                                                           role="radio"
                                                                                           class="radio-button-input "
                                                                                           value="7160658958"
                                                                                           aria-checked="{}"/><label
                                                                                        data-sm-radio-button-label
                                                                                        id="617913919_7160658958_label"
                                                                                        class="answer-label radio-button-label no-touch touch-sensitive clearfix"
                                                                                        for="617913919_7160658958"><span
                                                                                            class="radio-button-label-text question-body-font-theme user-generated ">Credit card</span></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="answer-option-colanswer-option-col-2">
                                                                            <div class="answer-option-cell">
                                                                                <div data-sm-radio-button
                                                                                     class="radio-button-container "
                                                                                     aria-labelledby="question-title-617913919">
                                                                                    <input id="617913919_7160658960"
                                                                                           aria-labelledby="617913919_7160658960_label"
                                                                                           name="617913919" type="radio"
                                                                                           role="radio"
                                                                                           class="radio-button-input "
                                                                                           value="7160658960"
                                                                                           aria-checked="{}"/><label
                                                                                        data-sm-radio-button-label
                                                                                        id="617913919_7160658960_label"
                                                                                        class="answer-label radio-button-label no-touch touch-sensitive clearfix"
                                                                                        for="617913919_7160658960"><span
                                                                                            class="radio-button-label-text question-body-font-theme user-generated ">PayPal</span></label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="answer-option-cell">
                                                                                <div data-sm-radio-button
                                                                                     class="radio-button-container "
                                                                                     aria-labelledby="question-title-617913919">
                                                                                    <input id="617913919_7160658961"
                                                                                           aria-labelledby="617913919_7160658961_label"
                                                                                           name="617913919" type="radio"
                                                                                           role="radio"
                                                                                           class="radio-button-input "
                                                                                           value="7160658961"
                                                                                           aria-checked="{}"/><label
                                                                                        data-sm-radio-button-label
                                                                                        id="617913919_7160658961_label"
                                                                                        class="answer-label radio-button-label no-touch touch-sensitive clearfix"
                                                                                        for="617913919_7160658961"><span
                                                                                            class="radio-button-label-text question-body-font-theme user-generated ">Google Checkout</span></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="other-answer-container other-answer-option-container">
                                                                            <div data-sm-radio-button
                                                                                 class="radio-button-container "
                                                                                 aria-labelledby="question-title-617913919">
                                                                                <input id="617913919_7160658964"
                                                                                       aria-labelledby="617913919_7160658964_label"
                                                                                       name="617913919" type="radio"
                                                                                       role="radio"
                                                                                       class="radio-button-input "
                                                                                       value="7160658964"
                                                                                       aria-checked="{}"
                                                                                       data-other-answer/><label
                                                                                    data-sm-radio-button-label
                                                                                    id="617913919_7160658964_label"
                                                                                    class="answer-label radio-button-label no-touch touch-sensitive clearfix"
                                                                                    for="617913919_7160658964"><span
                                                                                        class="radio-button-label-text question-body-font-theme user-generated ">Other (please specify)</span></label>
                                                                            </div>
                                                                            <input id="617913919_other"
                                                                                   name="617913919_other" type="text"
                                                                                   class="text other-answer-text"
                                                                                   size="50"
                                                                                   aria-label="Other (please specify)"
                                                                                   data-other-text/>
                                                                        </div>
                                                                    </div>
                                                                </fieldset>
                                                            </div>
                                                        </div>
                                                        <button id="617913919-ok"
                                                                class="new-button ok-button user-generated notranslate hide"
                                                                type="submit">OK
                                                        </button>
                                                    </div>

                                                    @php
                                                        }
                                                    @endphp


                                                @endforeach
                                            </div>
                                        @endif
                                    <!-- Default checked -->
                                        @if($questionInfo->select_campaign)
                                            <br>
                                            <div class="survey-submit-actions clearfix">
                                                <div class="checkBoxWrap">
                                                    <div class="checkboxHeader">
                                                        <div class="checkboxItem">
                                                            <input type="checkbox" id="agreeAll" checked>
                                                            <label for="agreeAll">
                                                                Agree All
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="checkboxBody">
                                                        <div class="checkboxItem">
                                                            <input type="checkbox" id="item11" checked
                                                                   name="permission_for_analysis">
                                                            <label for="item11">
                                                                I agree to the Privacy Policy and the Terms and
                                                                Conditions
                                                            </label>
                                                        </div>
                                                        <div class="checkboxItem">
                                                            <input type="checkbox" id="item12" checked>
                                                            <label for="item12">
                                                                I agree to the collection and sharing of data for
                                                                research purpose
                                                            </label>
                                                        </div>
                                                        <div class="checkboxItem">
                                                            <input type="checkbox" id="item13" checked>
                                                            <label for="item13">
                                                                I agree to the use of third party cookies for research
                                                                purposes
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <br>
                                                <br>

                                                <div class="text-center">
                                                    <button type="submit" data-submit-page-button
                                                            class="btn small done-button survey-page-button user-generated notranslate">
                                                        DONE
                                                    </button>
                                                </div>

                                            </div>
                                        @endif
                                    </div>


                                    <input type="hidden" id="survey_data" name="survey_data"
                                           value="4FoTYerhlqpl9PSGmuD5IbEFSzB2G86C7XCJUaIshr_2F_2FswLj_2BjpXHY0c7AkDYj1gX_2Fj2KgCMtGJACE7_2BXx2tj8_2F1793GVu0DN47RDLgDu11D5fZjZ5_2FznP4MmWIBKWKU63SdbNYO4N_2BGTlgA72L_2B2KXe8ZONHFmYrd1unqIna5pSFvK6D_2FoBlN4C7VKo8Mjt_2BNgBx6WeMX0tDUyEas_2FPIhool1B_2BokEsSDnF2WjV5HPQf4VY8c0DJoXl_2FA4FoWp4ohKAhfruYkitZsPna_2FzBipnXWla4ZCONKLHQzl6EWxX3wtizSf5RXNEvXkXS8n3dn9YdyBhi_2BS_2FHI_2BNcBPb0OOiiSTAwLUJNwOwTyRIE2UmZfiDhTtJZ_2BoIUrLRzSjAy2xGHBX74OF_2FW57KHxIX9q0S1TocISQZg0HqR0jK1sdiSh1GNANN_2FQawLrYx9ds4D4p_2FboxiHuI9nptrftJAGoa_2FVD7_2Bwl3l8_2BOs7JHoSSazTWbYOcbRC_2F9sgOh15UhEIwLBwTBb8o_2FcuD2F1N47agvqDnGnuh_2Bm_2FLkxJTqmq94mWT_2BYqum_2FjS3PCzA9LTZ2d"/>
                                    <input type="hidden" data-response-quality id="response_quality_data"
                                           name="response_quality_data" value="{}"/><input type="hidden"
                                                                                           id="is_previous"
                                                                                           name="is_previous"
                                                                                           value="false"/><input
                                        type="hidden" id="disable_survey_buttons_on_submit"
                                        name="disable_survey_buttons_on_submit" value=""/>

                                </form>
                            </article>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif


@endsection

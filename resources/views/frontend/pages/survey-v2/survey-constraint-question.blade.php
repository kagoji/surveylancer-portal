@extends('frontend.layouts.VisitorSurveyApp')
@section('title', 'Survey Question')
@section('content')
    <!-- Page Content -->
    <style type="text/css">
        input[type=radio]:checked+label {
            color: #CE367F;
            font-style: normal;
        }
        .focusDiv:focus {
            outline: none;
            box-shadow: 0 0 5px blue;
        }
        .thanks {
            font-size: 32px !important;
            line-height: 40px;
            font-weight: 700 !important;
            color: #CE367F !important;
            max-width: 650px;
            width: 100%;
            margin-left: auto;
            margin-right: auto;
        }
        #question-alert{
            background: #00ff94;
            padding: 15px;
            border-radius: 5px;
            color: #000;
            font-weight: 400;
            font-size: 14px;
            line-height: 1;
            display: none;
        }
        .question-row-innr{
            margin: 50px 0;
            padding: 60px 30px 40px;
            box-shadow: 0px 10px 100px 0px rgb(0 0 0 / 0.2);
            border-radius: 20px;
            transition: all 0.5s;
        }
        .question-row-innr.active{
            box-shadow: 0px 10px 100px 0px rgb(0 0 0 / 0.2) !important;
            transform: inherit !important;
            transition: all 0.5s !important;
            -ms-transition: all 0.5s !important;
            -webkit-transition: all 0.5s !important;
        }
        /* Slide-in animation */
        .question-row-innr.slide-in {
            animation: slideIn 0.5s ease backwards;
        }

        /* Slide-out animation */
        .question-row-innr.slide-active {
            animation: slideOut 0.5s ease backwards;
        }

        /* Keyframes for slide animations */
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(-100%);
                opacity: 0;
            }
        }
        .survey-page .question-container .quenstionCountdown {
            color: #CE367F;
            opacity: 1;
            font-weight: 500;
        }
        .question-fileds-input input[type=checkbox]+label:before {
            top: 13px;
        }
        .question-fileds-input label{
            padding:12px 20px 10px 50px !important;
            background: #fff;
            box-shadow: 0px 3px 15px 0px rgb(0 0 0 / 10%);
            border-radius: 35px;
            border: 1px solid #ced4da;
            transition: all 0.5s;
            -ms-transition: all 0.5s;
            -webkit-transition: all 0.5s;
        }
        .question-fileds-input select{
            padding:13px 20px 15px 20px !important;
            background: #fff;
            box-shadow: 0px 3px 15px 0px rgb(0 0 0 / 10%);
            border-radius: 35px;
        }
        .question-fileds-input select:focus{
            box-shadow:none !important;
            border-color:#CE367F !important;
        }
        .question-fileds-input label:hover,
        .question-fileds-input label:focus{
            border-color:#CE367F !important;
        }
        .question-fileds-input label:hover span{
            color:#CE367F !important;
        }
        .question-fileds-input label:hover:before{
            border-color:#CE367F !important;
        }
        .question-fileds-input input[type=checkbox]+label:before,
        .question-fileds-input input[type=radio]+label:before{
            left:20px !important;
        }
        .question-fileds-input select.form-control:not([size]):not([multiple]) {
            height: calc(3rem + 1px);
        }
        .question-modal-wrap.modal{
            z-index: 9999 !important;
            background-color: #000;
            overflow: initial !important;
        }
        .question-modal-wrap{
            max-width: 1200px !important;
            width: 100% !important;
        }
        body.modal-open{
            padding-right:0 !important;
        }
        .campain-modal-btn {
            background: #CE367F !important;
            border-color: #CE367F !important;
            padding: 15px 40px;
            border-radius: 30px;
            border: 0 !important;
            color: #fff;
            font-size: 18px;
            line-height: 1;
        }
        .campain-modal-btn:focus {
            box-shadow: none !important;
            outline: none;
        }
        /* .question-row-innr{
            margin:0 !important;
            background:#fff !important;
            padding-top:50px !important;
        } */
        .question-row-innr {
            margin: 0 !important;
            background: #fff !important;
            padding-top: 50px !important;
            position: relative;
            z-index: 999999999;
        }
        .question-modal-wrap .modal-header {
            padding: 0 !important;
            border: 0;
        }
        .question-modal-wrap .modal-content{
            background-color: transparent !important;
            border:none !important;
        }
        .question-modal-wrap .modal-header .close {
            padding: 0;
            margin: 0;
            background: #CE367F;
            color: #fff;
            width: 30px;
            height: 30px;
            border-radius: 20px;
            z-index: 99999999 !important;
            position: absolute;
            right: 0;
            top: -30px;
            opacity: 1;
        }
        .ok-button{
            background:#CE367F;
            color:#fff;
        }
        .questionAnswerStoreWrap .survey-submit-actions.clearfix .btn{
            background:#CE367F;
            color:#fff;
        };

        /* .auto-submit-input {
            pointer-events: auto;
        } */
        @media(max-width:767px){
            .survey-page-button{
                margin-top:20px !important;
            }
        }
        @media(max-width:479px){
            .question-row-innr {
                padding: 60px 15px 40px;
            }
            .question-modal-wrap .modal-header .close {
                right: 15px;
                top: -30px;
            }
            .radio-button-label-text,
            .checkbox-button-label-text {
                font-size: 14px;
            }
            .question-fileds-input label{
                padding-left:40px;
            }
            .question-fileds-input input[type=checkbox]+label:before,
            .question-fileds-input input[type=radio]+label:before {
                left: 15px !important;
            }
            .questionAnswerStoreWrap .survey-page h4, .questionAnswerStoreWrap .survey-page .h4 {
                font-size: 14px;
                line-height:1.3;
            }
            .survey-page-button{
                margin-top:20px !important;
            }
            /* .question-body.question-fileds-input{
                position: relative;
                overflow: hidden;
            } */
            .imgSelectQuestion{
                width: 100%;
                overflow-y: scroll;
            }

        }
         /* Modal backdrop styling */
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            z-index: 9998;
        }

        .modal-backdrop.active {
            opacity: 1;
            visibility: visible;
        }

        /* Modal content styling */
        .custom-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.8);
            width: 50%;
            background:transparent;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            opacity: 0;
            visibility: hidden;
            border-radius: 10px;
            z-index: 9999;
            transition: transform 0.3s ease, opacity 0.3s ease, visibility 0.3s ease;
        }

        .custom-modal.active {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, -50%) scale(1);
        }

        /* Close button styling */
        .close-btn {
            background: #CE367F;
            color: white;
            border: none;
            padding: 10px 10px;
            border-radius: 5px;
            cursor: pointer;
            position: absolute;
            top: -35px;
            right: 20px;
            width: 30px;
            height: 30px;
            border-radius: 20px;
        }
        .close-btn:focus{
            outline:none;
        }
        .close-btn span {
            display: inline-block;
            vertical-align: baseline;
            font-size: 30px;
            line-height: 29px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
        }

        .ratingcountdown{
            top: 0px !important;
            right: 15px !important;
        }



    </style>

    <script type="text/javascript" src="{{ asset('frontend/scroll/jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{asset('frontend/js/bootstrap-3.3.7.min.js')}}"></script>

    @php

    $now = date('Y-m-d H:i:s');
    $date = date('Y-m-d');

    if (isset($_REQUEST['publisher_id'])) {
        $publisher_id = $_REQUEST['publisher_id'];
        session(['publisher_id' => $publisher_id]);

        $click_id = $publisher_id . '_' . rand(000000001, 999999999);
        $publisher_msisdn = '';
        $click_status = 1;

        $trafic_data['publisher_id'] = $publisher_id;
        $trafic_data['click_id'] = $click_id;
        $trafic_data['publisher_campaign_id'] = $camp_id;
        $trafic_data['click_date'] = $date;
        $trafic_data['click_status'] = $click_status;
        $trafic_data['publisher_msisdn'] = $publisher_msisdn;
        $trafic_data['created_at'] = $now;
        $trafic_data['updated_at'] = $now;

        $trafic_data_insert = \DB::table('trafic_tbl')->insert($trafic_data);

        function click_id_function($length)
        {
            $key = '';
            $keys = array_merge(range(0, 9), range('a', 'z'), range(0, 9), range('A', 'Z'));
            for ($i = 0; $i < $length; $i++) {
                $key .= $keys[array_rand($keys)];
            }
            return $key;
        }
    }

    @endphp

    <div class="questionAnswerStoreWrap translate survey-body modern-browser">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    @if ($errors->count() > 0)
                        <div class="alert alert-danger">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <h6>The following errors have occurred:</h6>
                            <ul>
                                @foreach ($errors->all() as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (Session::has('message'))
                        <div class="alert alert-success" role="alert">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            {{ Session::get('message') }}
                        </div>
                    @endif

                    @if (Session::has('success'))
                        <div class="alert alert-success" role="alert">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            {{ Session::get('success') }}
                        </div>
                    @endif

                    @if (Session::has('errormessage'))
                        <div class="alert alert-danger" role="alert">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            {{ Session::get('errormessage') }}
                        </div>
                    @endif

                </div>
            </div>

            <div class="row">
                <div class="col-sm-12 col-12" >
                    <article class="survey-page survey-page-white auto-scroll">
                        <div class="topSecSurv">
                            @if (isset($survey_campaign_info['campaign_info']->id))
                                <div class="sliderText">
                                    <h5>{{ $survey_campaign_info['campaign_info']->category_name }}
                                    </h5>
                                    <h3>{{ $survey_campaign_info['campaign_info']->campaign_title }}</h3>
                                    <p>
                                        Duration:
                                        {{ $survey_campaign_info['campaign_info']->campaign_start_date }}
                                        <span>to</span>
                                        {{ $survey_campaign_info['campaign_info']->campaign_end_date }}
                                    </p>
                                    <p>{{ $survey_campaign_info['campaign_info']->campaign_description }}</p>
                                </div>
                            @else
                                <div class="alert alert-danger"> Campaign Not Found !</div>
                            @endif
                        </div>
                        <div id="question-alert">Question Submitted Successfully</div>

                          <!-- Open Modal Button -->
                        <button class="open-modal-btn campain-modal-btn">Campaign Start</button>

                        <!-- Modal Backdrop -->
                        <div class="modal-backdrop" id="modalBackdrop"></div>

                        <!-- Modal -->
                        <div class="custom-modal question-modal-wrap" id="customModal">
               
                            <button class="close-btn" id="closeModalBtn"><span aria-hidden="true">×</span></button>

                            <div id="condition-question">
                            <form id="questionForm" class="form-horizontal " role="form"
                            action="{{route('surveyCampaignAnserProcess') }}"
                            method="POST" novalidate data-survey-page-form>

                            {{ csrf_field() }}

                            <input hidden name="campaign_id" value="{{ $campaign_id }}" type="text">
                            <input hidden name="is_last" value="{{ isset($is_last)?$is_last:0 }}" type="text">
                            <input hidden name="campaign_title"
                                value="{{ isset($survey_campaign_info['campaign_info']->campaign_name) ? $survey_campaign_info['campaign_info']->campaign_name : '' }}"
                                type="text">
                            <input hidden name="disclose_name"
                                value="{{ \Auth::check() && isset($_REQUEST['is_disclose']) && $_REQUEST['is_disclose'] == 1 ? 1 : 0 }}"
                                type="text">

                            `
                            <div class="qutionBodyContent">
                                

                                @if (isset($survey_campaign_info['all_question']) && count($survey_campaign_info['all_question']) > 0)
                                    <div class="questions clearfix">
                                        @php
                                            $numOfQuestion = count($survey_campaign_info['all_question']);
                                            $is_matrix=0; #Matrix Init
                                            $is_set=[]; #Matrix Init
                                            $matrix_size_count=-1; #Matrix Init
                                        @endphp

                                        @foreach ($survey_campaign_info['all_question'] as $key => $Questionary)

                                            @php
                                                if($Questionary->answer_type !="matrix")
                                                    $is_matrix=0; #Matrix ReInit
                                                else{
                                                    if(!empty($Questionary->matrix_question_set)&& !in_array($Questionary->matrix_question_set,$is_set)){
                                                        $is_set=[];
                                                        $matrix_size_count=-1;
                                                    }
                                                }
                                            @endphp

                                            <input type="hidden" name="answer_question_id[]"
                                                value="{{ $Questionary->id }}">
                                            <input type="hidden" name="answer_flow_id[]"
                                                value="{{ $Questionary->flow_id }}">
                                            <input type="hidden" name="question_answer_title[]"
                                                value="{{ $Questionary->question_title }}">
                                            <input type="hidden" name="question_type[]"
                                                value="{{ $Questionary->question_type }}">
                                            <input type="hidden" name="question_option_answer_type[]"
                                                   value="{{$Questionary->answer_type}}">
                                            <input type="hidden" name="question_points[]"
                                                value="{{ $Questionary->question_points }}">

                                                @if($Questionary->question_type == 'multi')
                                            
                                                <div class="question-row-innr  clearfix" tabindex="0">
                                                    <div data-question-type="multiple_choice_vertical_two_col"
                                                            data-rq-question-type="multiple_choice_vertical_two_col"
                                                            class="question-container">
                                                        <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field"
                                                                data-qnumber="{{ $Questionary->question_position }}"
                                                                data-qdispnumber="{{ $Questionary->question_position }}"
                                                                data-question-id="{{ $Questionary->question_position }}1046553673"
                                                                class=" question-multiple-choice qn question vertical_two_col">
                                                            <h3 class="screenreader-only">Question Title</h3>
                                                            <fieldset class=" question-fieldset">
    
                                                                <p class="quenstionCountdown">
                                                                    {{ $answer_campaign}} / {{ $total_campaign }}</p>
                                                                <legend class="question-legend">
                                                                    <h4 id="question-title-1046553673"
                                                                        class="question-title-container"><span
                                                                                class="question-number notranslate"> Q 
                                                                            <span class="question-dot">. </span></span><span
                                                                                class="user-generated notranslate">
                                                                            {{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                </legend>
    
    
                                                                <div class="question-body question-fileds-input clearfix notranslate ">
                                                                    <div class="answer-option-colanswer-option-col-2">
    
                                                                        @for ($i = 1; $i <= 11; $i++)
                                                                            @php
                                                                                $options = 'question_option_' . $i;
                                                                            @endphp
                                                                            @if (isset($Questionary->$options) &&
                                                                            !empty($Questionary->$options))
                                                                                <div
                                                                                        class="answer-option-cell">
                                                                                    <div data-sm-checkbox
                                                                                            class="checkbox-button-container ">
                                                                                        <input
                                                                                                id="question_{{ $Questionary->id }}_{{ $i }}"
                                                                                                name="question_{{ $Questionary->id }}[]"
                                                                                                type="checkbox"
                                                                                                class="checkbox-button-input"
                                                                                                value="{{ $Questionary->$options }}_{{ $i }}"/><label
                                                                                                class="answer-label checkbox-button-label
                                                                            no-touch touch-sensitive clearfix"
                                                                                                for="question_{{ $Questionary->id }}_{{ $i }}"><span
                                                                                                    class="checkbox-button-display
                                                                            "></span><span
                                                                                                    class="checkbox-button-label-text
                                                                            question-body-font-theme user-generated
                                                                            ">{{ $Questionary->$options }}</span></label>
                                                                                    </div>
                                                                                </div> @endif
                                                                        @endfor
    
    
                                                                    </div>
                                                                </div>
                                                            </fieldset>
                                                        </div>
    
                                                    </div>
                                                    <!-- <script>
                                                        $(document).ready(function () {
                                                            $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field input[type=checkbox]")
                                                                .on("click", function () {
                                                                    $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field_Should_Be_Same_ID")
                                                                        .removeClass("hide");
                                                                });
    
                                                        });
                                                    </script>
                                                    <button
                                                            id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field_Should_Be_Same_ID"
                                                            class="new-button ok-button user-generated notranslate hide"
                                                            type="submit">OK
                                                    </button> -->
                                                    <button
                                                        id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field_Should_Be_Same_ID"
                                                        class="new-button ok-button user-generated notranslate hide"
                                                        type="button">OK
                                                    </button>

                                                    <script>
                                                        $(document).ready(function () {
                                                            // Show the OK button when a checkbox is clicked
                                                            $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field input[type=checkbox]")
                                                                .on("click", function () {
                                                                    console.log("Checkbox clicked");
                                                                    $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field_Should_Be_Same_ID")
                                                                        .removeClass("hide");
                                                                });

                                                            // Event listener for the "OK" button click
                                                            $("#customModal").on(
                                                                "click",
                                                                "#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field_Should_Be_Same_ID",
                                                                function (event) {
                                                                    event.preventDefault(); // Prevent default form submission
                                                                    console.log("OK button clicked");

                                                                    // Retrieve action URL and form data
                                                                    const actionUrl = $("#questionForm").attr("action");
                                                                    const formData = $("#questionForm").serialize();

                                                                    // AJAX request to load the next question or perform any other action
                                                                    $.ajax({
                                                                        url: actionUrl,
                                                                        type: "POST",
                                                                        data: formData,
                                                                        success: function (response) {
                                                                            console.log("AJAX request successful");
                                                                            $("#condition-question").html(response);

                                                                            // Rebind event listeners if necessary
                                                                            bindEventListeners();
                                                                        },
                                                                        error: function (xhr) {
                                                                            console.error("Error loading question:", xhr.responseText);
                                                                            alert("An error occurred. Please try again.");
                                                                        }
                                                                    });
                                                                }
                                                            );

                                                            
                                                        });
                                                    </script>
                                                    
                                                </div>



                                        @elseif($Questionary->question_type == "single") {{-- Single Question Block --}}
                                            @if($Questionary->answer_type == "rating") {{-- Rating Type Question --}}
                                                <div class="question-row-innr active  clearfix" tabindex="0" id="question_{{$Questionary->question_position}}">
                                                    <div class="question-container">
                                                        <div class="question-fieldset question-legend">
                                                            <p class="quenstionCountdown ratingcountdown">{{ $answer_campaign}} / {{ $total_campaign }}</p>
                                                            <h4 class="question-title-container">
                                                                <span class="required-asterisk notranslate">*</span>
                                                                <span class="question-number notranslate">&nbsp;Q
                                                                    <span class="question-dot">.</span>
                                                                </span>
                                                                <span class="user-generated notranslate">{{ $Questionary->question_title }}</span>
                                                            </h4>
                                                        </div>
                                                        <div class="likelyQuestion">
                                                            <div class="likelyQuestionInner">
                                                                <h6 class="likelyPara">
                                                                    <span>NOT AT ALL LIKELY</span>
                                                                    <span>EXTREMELY LIKELY</span>
                                                                </h6>
                                                                <div class="likelyWrap">
                                                                    <div class="likeItem">
                                                                        @for($i=11;$i>=1;$i--)
                                                                            @php
                                                                                $options ='question_option_'.$i;
                                                                            @endphp
                                                                            @if(isset($Questionary->$options) && !empty($Questionary->$options))
                                                                                <input class='auto-submit-input' type="radio" name="question_{{$Questionary->id}}[]"
                                                                                    value="{{$Questionary->$options}}_{{$i}}" id="question_{{$Questionary->id}}_{{$i}}">
                                                                                <label for="question_{{$Questionary->id}}_{{$i}}">{{$i-1}}</label>
                                                                            @endif
                                                                        @endfor
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                            @elseif($Questionary->answer_type == "dropdown") {{-- Dropdown Type Question --}}
                                                <div class="question-row-innr clearfix" tabindex="0" id="question_{{$Questionary->question_position}}">
                                                    <div class="question-container">
                                                        <div class="question-multiple-choice">
                                                            <h3 class="screenreader-only">Question Title</h3>
                                                            <fieldset class="question-fieldset">
                                                                <p class="quenstionCountdown" style='top:0;right:25px'>{{ $answer_campaign}} / {{ $total_campaign }}</p>
                                                                <legend class="question-legend">
                                                                    <h4 class="question-title-container">
                                                                        <span class="required-asterisk notranslate">*</span>
                                                                        <span class="question-number notranslate">Q.<span class="question-dot">. </span></span>
                                                                        <span class="user-generated notranslate">{{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                </legend>
                                                                <div class="question-body question-fileds-input clearfix">
                                                                    <div class="dropdownSelector">
                                                                        <select class="form-control auto-submit-input" name="question_{{$Questionary->id}}[]">
                                                                            <option value="0">Select An Answer</option>
                                                                            @for($i=1;$i<=11;$i++)
                                                                                @php
                                                                                    $options ='question_option_'.$i;
                                                                                @endphp
                                                                                @if(isset($Questionary->$options) && !empty($Questionary->$options))
                                                                                    <option class='auto-submit-input' value="{{$Questionary->$options}}_{{$i}}">{{$Questionary->$options}}</option>
                                                                                @endif
                                                                            @endfor
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                </div>

                                                @elseif ($Questionary->answer_type=="text") {{-- TextType QUestion --}}
                                                    {{-- <div class="question-click-shield" tabindex="-1"></div> --}}
                                                    <div class="question-row-innr clearfix"  tabindex="0">
                                                        <div data-question-type="open_ended_essay" data-rq-question-type="open_ended"
                                                            class="question-container">
                                                            <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}" data-qnumber="{{ $Questionary->question_position }}" data-qdispnumber="{{ $Questionary->question_position }}"
                                                                data-question-id="617913912" class=" question-essay qn question essay">
                                                                <h3 class="screenreader-only">Question Title</h3>
                                                                <div class=" question-fieldset question-legend">
                                                                    {{-- <p class="quenstionCountdown">{{ $Questionary->question_position }} / {{ $numOfQuestion }}</p> --}}
                                                                    <p class="quenstionCountdown">{{ $answer_campaign}} / {{ $total_campaign }}</p>
                                                                    <h4 id="question-title-617913912" class="question-title-container"><span
                                                                            class="required-asterisk notranslate">*</span><span
                                                                            class="question-number notranslate">Q.<span class="question-dot">.</span></span><span
                                                                            class="user-generated notranslate">{{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                    <div class="question-body question-fileds-input clearfix notranslate ">
                                                                        <div class="textarea-container"><textarea class="auto-submit-input"
                                                                                aria-labelledby="question-title-617913912"
                                                                                class="form-control"
                                                                                id="question_{{ $campaign_id }}_{{ $Questionary->question_position }}"
                                                                                aria-required="true" name="question_{{$Questionary->id}}[]" class="textarea"
                                                                                spellcheck="true" rows="3" cols="50"
                                                                                data-sm-textarea></textarea></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                @elseif ($Questionary->answer_type=="image") {{-- image Type QUestion --}}

                                                <div class="question-row-innr clearfix" tabindex="0">
                                                    <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}" data-question-type="single_choice_vertical_two_col"
                                                            data-rq-question-type="single_choice_vertical_two_col"
                                                            class="question-container">
                                                        <div data-qnumber="{{ $Questionary->question_position }}" data-qdispnumber="{{ $Questionary->question_position }}"
                                                                data-question-id="{{ $Questionary->question_position }}"
                                                                class=" question-single-choice-radio qn question vertical_two_col">
                                                            <h3 class="screenreader-only">Question Title</h3>
                                                            <fieldset class=" question-fieldset" data-radio-button-group="">
                                                                {{-- <p class="quenstionCountdown">{{ $Questionary->question_position }} / {{ $numOfQuestion }}</p> --}}
                                                                <p class="quenstionCountdown">{{ $answer_campaign}} / {{ $total_campaign }}</p>
                                                                <legend class="question-legend">
                                                                    <h4 class="question-title-container">
                                                                        <span class="required-asterisk notranslate">*</span><span
                                                                            class="question-number notranslate">Q.<span
                                                                            class="question-dot">.</span></span><span
                                                                            class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                </legend>
                                                                <div class="question-body question-fileds-input clearfix notranslate ">
                                                                    <div class="answer-option-colanswer-option-col-2">
                                                                        <div class="imgSelectQuestion">
                                                                            @for($i=1;$i<=11;$i++)
                                                                                @php
                                                                                    $options ='question_option_'.$i;
                                                                                    $options_image ='question_option_'.$i.'_image';

                                                                                @endphp
                                                                                @if(isset($Questionary->$options) && !empty($Questionary->$options)&&isset($Questionary->$options_image) && !empty($Questionary->$options_image))
                                                                                    <div class="imgSelectItem">
                                                                                        <input type="radio" class="auto-submit-input" name="question_{{$Questionary->id}}[]"
                                                                                        value="{{$Questionary->$options}}_{{$i}}"
                                                                                        id="question_{{$Questionary->id}}_{{$i}}">
                                                                                        <label for="question_{{$Questionary->id}}_{{$i}}">
                                                                                            <img src="{{$Questionary->$options_image}}"
                                                                                                    alt="{{$Questionary->$options}}"
                                                                                                    class="img-fluid">
                                                                                        </label>
                                                                                    </div>
                                                                                @endif
                                                                            @endfor

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                </div>

                                                @elseif ($Questionary->answer_type=="emoji") {{-- emoji Type QUestion --}}

                                                <div class="question-row-innr clearfix" tabindex="0">
                                                    <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}" data-question-type="single_choice_vertical_two_col"
                                                            data-rq-question-type="single_choice_vertical_two_col"
                                                            class="question-container">
                                                        <div data-qnumber="{{ $Questionary->question_position }}" data-qdispnumber="{{ $Questionary->question_position }}"
                                                                data-question-id="{{ $Questionary->question_position }}"
                                                                class=" question-single-choice-radio qn question vertical_two_col">
                                                            <h3 class="screenreader-only">Question Title</h3>
                                                            <fieldset class=" question-fieldset" data-radio-button-group="">
                                                                {{-- <p class="quenstionCountdown">{{ $Questionary->question_position }} / {{ $numOfQuestion }}</p> --}}
                                                                <p class="quenstionCountdown">{{ $answer_campaign}} / {{ $total_campaign }}</p>
                                                                <legend class="question-legend">
                                                                    <h4 class="question-title-container">
                                                                        <span class="required-asterisk notranslate">*</span><span
                                                                            class="question-number notranslate">Q.<span
                                                                            class="question-dot">.</span></span><span
                                                                            class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                </legend>
                                                                <div class="question-body question-fileds-input clearfix notranslate ">
                                                                    <div class="answer-option-colanswer-option-col-2">
                                                                        <div class="imgSelectQuestion">
                                                                            @for($i=1;$i<=11;$i++)
                                                                                @php
                                                                                    $options ='question_option_'.$i;
                                                                                    $options_image ='question_option_'.$i.'_image';

                                                                                @endphp
                                                                                @if(isset($Questionary->$options) && !empty($Questionary->$options))
                                                                                <div class="imgSelectItem">
                                                                                    <div data-sm-radio-button
                                                                                         class="radio-button-container "
                                                                                         aria-labelledby="question-title-617913915">
                                                                                        <input class="auto-submit-input"
                                                                                                name="question_{{ $Questionary->id }}[]"
                                                                                                value="{{ $Questionary->$options }}_{{ $i }}"
                                                                                                id="question_{{ $Questionary->id }}_{{ $i }}"
                                                                                                aria-labelledby="question_{{ $Questionary->id }}_label"
                                                                                                type="radio"
                                                                                                role="radio"
                                                                                                class="radio-button-input "
                                                                                                aria-checked="{}"/>
                                                                                        <label
                                                                                                data-sm-radio-button-label
                                                                                                class="answer-label radio-button-label no-touch touch-sensitive clearfix"
                                                                                                for="question_{{ $Questionary->id }}_{{ $i }}">

                                                                                            @if($Questionary->$options.'_'.$i == 1 )
                                                                                            <img
                                                                                                    src="/assets/images/emoji_5.png"
                                                                                                    alt="Emoji image"
                                                                                                    class="img-fluid">

                                                                                                @elseif($Questionary->$options.'_'.$i == 2 )
                                                                                                    <img
                                                                                                            src="/assets/images/emoji_4.png"
                                                                                                            alt="Emoji image"
                                                                                                            class="img-fluid">

                                                                                                @elseif($Questionary->$options.'_'.$i == 3 )
                                                                                                    <img
                                                                                                            src="/assets/images/emoji_3.png"
                                                                                                            alt="Emoji image"
                                                                                                            class="img-fluid">

                                                                                                    @elseif($Questionary->$options.'_'.$i == 4 )
                                                                                                        <img
                                                                                                                src="/assets/images/emoji_2.png"
                                                                                                                alt="Emoji image"
                                                                                                                class="img-fluid">

                                                                                                        @elseif($Questionary->$options.'_'.$i == 5 )
                                                                                                            <img
                                                                                                                    src="/assets/images/emoji_1.png"
                                                                                                                    alt="Emoji image"
                                                                                                                    class="img-fluid">
                                                                                                @endif
                                                                                        </label>
                                                                                    </div>
                                                                                </div>
                                                                                @endif
                                                                            @endfor

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </fieldset>
                                                        </div>
                                                    </div>

                                                </div>



                                                @elseif ($Questionary->answer_type=="flash_image") {{-- flash_image Type QUestion --}}
                                                    {{-- <div class="question-click-shield" tabindex="-1"
                                                            style="height: 201px; width: 840px; display: block;"></div> --}}
                                                    <div class="question-row-innr clearfix" tabindex="-1">
                                                        <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}" data-question-type="single_choice_vertical_two_col"
                                                                data-rq-question-type="single_choice_vertical_two_col"
                                                                class="question-container">
                                                            <div data-qnumber="{{ $Questionary->question_position }}" data-qdispnumber="{{ $Questionary->question_position }}"
                                                                    data-question-id="617913915"
                                                                    class=" question-single-choice-radio qn question vertical_two_col">
                                                                <h3 class="screenreader-only">Question Title</h3>
                                                                <fieldset class=" question-fieldset" data-radio-button-group="">
                                                                    {{-- <p class="quenstionCountdown">{{ $Questionary->question_position }} / {{ $numOfQuestion }}</p> --}}
                                                                    <p class="quenstionCountdown">{{ $answer_campaign}} / {{ $total_campaign }}</p>
                                                                    <legend class="question-legend">
                                                                        <h4 class="question-title-container">
                                                                            <span class="required-asterisk notranslate">*</span><span
                                                                                class="question-number notranslate">Q.<span
                                                                                class="question-dot">.</span></span><span
                                                                                class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                        </h4>
                                                                    </legend>
                                                                    <div class="question-body question-fileds-input clearfix notranslate ">
                                                                        <div class="answer-option-colanswer-option-col-2">
                                                                            <div class="flashImgWrap">
                                                                                <div class="flashImgInner">
                                                                                    <div class="flashImg" id="flash_{{ $campaign_id }}_{{ $Questionary->question_position }}">
                                                                                        @if(!empty($Questionary->question_image))
                                                                                        <img class="auto-submit-input"  src="{{$Questionary->question_image}}"
                                                                                                    alt="{{$Questionary->question_title}}"
                                                                                                    class="img-fluid">
                                                                                        @else
                                                                                            {{$Questionary->question_title}}
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </fieldset>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @elseif ($Questionary->answer_type=="slider") {{-- slider Type QUestion --}}

                                                <div class="question-row-innr clearfix overlay" tabindex="0">
                                                    <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}" data-question-type="single_choice_vertical_two_col"
                                                            data-rq-question-type="single_choice_vertical_two_col"
                                                            class="question-container">
                                                        <div data-qnumber="{{ $Questionary->question_position }}" data-qdispnumber="{{ $Questionary->question_position }}"
                                                                data-question-id="617913915"
                                                                class=" question-single-choice-radio qn question vertical_two_col">
                                                            <h3 class="screenreader-only">Question Title</h3>
                                                            <fieldset class=" question-fieldset" data-radio-button-group="">
                                                                {{-- <p class="quenstionCountdown">{{ $Questionary->question_position }} / {{ $numOfQuestion }}</p> --}}
                                                                <p class="quenstionCountdown">{{ $answer_campaign}} / {{ $total_campaign }}</p>
                                                                <legend class="question-legend">
                                                                    <h4 class="question-title-container">
                                                                        <span class="required-asterisk notranslate">*</span><span
                                                                            class="question-number notranslate">Q<span
                                                                            class="question-dot">.</span></span><span
                                                                            class="user-generated notranslate">&nbsp;{{$Questionary->question_title}}</span>
                                                                    </h4>
                                                                </legend>
                                                                <div class="question-body question-fileds-input clearfix notranslate ">
                                                                    <div class="answer-option-colanswer-option-col-2">
                                                                        <div class="rangeSelect">
                                                                            @php
                                                                                #MaxRangeCalculate
                                                                                $max_range=0;
                                                                            @endphp
                                                                            @for($i=1;$i<=11;$i++)
                                                                                @php
                                                                                    $options ='question_option_'.$i;
                                                                                @endphp
                                                                                @if(isset($Questionary->$options) && !empty($Questionary->$options))
                                                                                    @php
                                                                                        $max_range++;
                                                                                    @endphp                                                                                    
                                                                                @endif
                                                                            @endfor

                                                                            <div class="slideContainer">
                                                                                <div class="rangeInner">
                                                                                    <h6 class="range d-flex justify-content-between">
                                                                                        <span>1</span>
                                                                                        <span>{{$max_range}}</span>
                                                                                    </h6>
                                                                                    <input type="range" min="1" max="{{$max_range}}" value="{{($max_range>1)?ceil($max_range/2):$max_range}}"
                                                                                            class="slider" id="myRange_{{$Questionary->question_position}}">

                                                                                    <input name="question_{{$Questionary->id}}[]"                                                                                                               value=""
                                                                                            id="question_range_{{$Questionary->question_position}}"
                                                                                            value=""
                                                                                            type="hidden"
                                                                                            class="checkbox-button-input ">

                                                                                </div>
                                                                                <p class="rangeValue"><span id="demo_{{$Questionary->question_position}}"></span></p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </fieldset>
                                                        </div>
                                                    </div>

                                                     <!-- <input type="submit" id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_range_ok" class="auto-submit-input new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;" value="OK" />  -->
                                                     <button type="button" id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_range_ok" class=" new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;">OK</button>
                                                </div>

                                                <script>
                                                    $(document).ready(function () {
                                                        $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }} input[type=range]").on(
                                                            "change",
                                                            function () {
                                                                console.log("SSSSSS");
                                                                var option = $("#myRange_{{ $Questionary->question_position }}").val();
                                                                $("#question_range_{{ $Questionary->question_position }}").val(option + '_' + option);
                                                                $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_range_ok")
                                                                    .removeClass('hide');
                                                                    
                                                            });

                                                            
                                                    });

                                                    // Event listener for the "OK" button click
                                                    $('#customModal').on("click", "#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_range_ok", function (event) {
                                                                event.preventDefault(); // Prevent default form submission
                                                                console.log("SSS4444");
                                                                // Optionally, handle the AJAX submission of the form here, e.g.:
                                                                const actionUrl = $("#questionForm").attr("action");
                                                                const formData = $("#questionForm").serialize();

                                                                console.log(actionUrl);

                                                                // AJAX request to load the next question or perform any other action
                                                                $.ajax({
                                                                    url: actionUrl,
                                                                    type: "POST",
                                                                    data: formData,
                                                                    success: function (response) {
                                                                        $("#condition-question").html(response);
                                                                        // Rebind event listeners to new elements if necessary
                                                                        handleNewQuestion(response);
                                                                    },
                                                                    error: function (xhr) {
                                                                        console.error("Error loading question:", xhr.responseText);
                                                                    }
                                                                });
                                                            });
                                                    var slider = document.getElementById("myRange_{{ $Questionary->question_position }}");
                                                    var output = document.getElementById("demo_{{ $Questionary->question_position }}");
                                                    output.innerHTML = slider.value;
    
                                                    slider.oninput = function () {
                                                        output.innerHTML = this.value;
                                                    }
                                                </script>

                                                {{-- <script>
                                                    $(document).ready(function () {
                                                        $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }} input[type=range]").on("change", function () {
                                                            var option = $("#myRange_{{$Questionary->question_position}}").val();
                                                            $("#question_range_{{$Questionary->question_position}}").val(option+'_'+option);
                                                            $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_range_ok").removeClass('hide');
                                                        });
                                                    });
                                                    var slider = document.getElementById("myRange_{{$Questionary->question_position}}");
                                                    var output = document.getElementById("demo_{{$Questionary->question_position}}");
                                                    output.innerHTML = slider.value;

                                                    slider.oninput = function () {
                                                        output.innerHTML = this.value;
                                                    }
                                                </script> --}}

                                                @elseif ($Questionary->answer_type=="audio") {{-- audio Type QUestion --}}
                                                {{-- <div class="question-click-shield" tabindex="-1"
                                                        style="height: 201px; width: 840px; display: block;"></div> --}}
                                                <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}" class="question-row question-row-innr clearfix" tabindex="0">
                                                    <div data-question-type="single_choice_vertical_two_col"
                                                            data-rq-question-type="single_choice_vertical_two_col"
                                                            class="question-container">
                                                        <div data-qnumber="{{ $Questionary->question_position }}" data-qdispnumber="{{ $Questionary->question_position }}"
                                                                data-question-id="617913915"
                                                                class=" question-single-choice-radio qn question vertical_two_col">
                                                            <h3 class="screenreader-only">Question Title</h3>
                                                            <fieldset class=" question-fieldset" data-radio-button-group="">
                                                                {{-- <p class="quenstionCountdown">{{ $Questionary->question_position }} / {{ $numOfQuestion }}</p> --}}
                                                                <p class="quenstionCountdown">{{ $answer_campaign}} / {{ $total_campaign }}</p>
                                                                <legend class="question-legend">
                                                                    <h4 class="question-title-container">
                                                                        <span class="required-asterisk notranslate">*</span><span
                                                                            class="question-number notranslate">{{ $Questionary->question_position }}<span
                                                                            class="question-dot">.</span></span><span
                                                                            class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                </legend>
                                                                <div class="question-body question-fileds-input clearfix notranslate ">
                                                                    <div class="answer-option-colanswer-option-col-2">
                                                                        <div class="recordedAudioWrap">
                                                                            <div class="recordedInner">
                                                                                <div class="recordAudio">
                                                                                    <audio controls>
                                                                                        <source src="https://www.w3schools.com/html/horse.ogg"
                                                                                                type="audio/ogg">
                                                                                        <source src="https://www.w3schools.com/html/horse.mp3"
                                                                                                type="audio/mpeg">
                                                                                        Your browser does not support the audio element.
                                                                                    </audio>
                                                                                </div>
                                                                                <div class="recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }}">
                                                                                    <button class="btn btn-primary" type="button">
                                                                                        Record
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                    <script>
                                                    

                                                    // <script>
                                                    //     $(document).ready(function () {
                                                    //         $(".recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }} .btn").on("click", function () {
                                                    //             $("#recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }}_ok").removeClass('hide');
                                                    //         });
                                                    //     });
                                                    // </script>

                                              
                                                    <input type="submit" id="recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }}_ok" class="new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;" value="NEXT" /> -->
                                                </div>

                                                @else {{-- single mcq Type QUestion --}}
                                                    {{-- <div class="question-click-shield" tabindex="-1"></div> --}}
                                                    <div class="question-row-innr clearfix"  tabindex="0" style='transition: all 0.5s'>
                                                        <div data-question-type="single_choice_vertical_two_col"
                                                            data-rq-question-type="single_choice_vertical_two_col"
                                                            class="question-container">
                                                            <div id="campaign_{{$campaign_id}}_{{$Questionary->id}}_question-field"
                                                                data-qnumber="5"
                                                                data-qdispnumber="5" data-question-id="617913915"
                                                                class="question-single-choice-radio qn question vertical_two_col">
                                                                <h3 class="screenreader-only">Question Title</h3>
                                                                <fieldset class="question-fieldset">
                                                                    <p class="quenstionCountdown">{{ $answer_campaign}} / {{ $total_campaign }}</p>
                                                                <fieldset class="question-fieldset" data-radio-button-group>
                                                                    <legend class="question-legend">
                                                                        <h4 id="question-title-617913915"
                                                                            class="question-title-container"><span
                                                                                    class="required-asterisk notranslate">*</span><span
                                                                                    class="question-number notranslate">Q
                                                                                <span
                                                                                        class="question-dot">.</span></span><span
                                                                                    class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                        </h4>
                                                                    </legend>
                                                                    <div class="question-body question-fileds-input clearfix notranslate ">
                                                                        <div class="answer-option-colanswer-option-col-2">


                                                                            @for($i=1;$i<=11;$i++)
                                                                                @php
                                                                                    $options ='question_option_'.$i;
                                                                                @endphp
                                                                                @if(isset($Questionary->$options) && !empty($Questionary->$options))
                                                                                    <div class="answer-option-cell">
                                                                                        <div data-sm-radio-button
                                                                                            class="radio-button-container "
                                                                                            aria-labelledby="question-title-617913915">
                                                                                            <input
                                                                                                    name="question_{{$Questionary->id}}[]"
                                                                                                    value="{{$Questionary->$options}}_{{$i}}"
                                                                                                    id="question_{{$Questionary->id}}_{{$i}}"
                                                                                                    aria-labelledby="question_{{$Questionary->id}}_label"
                                                                                                    type="radio"
                                                                                                    role="radio"
                                                                                                    class="radio-button-input auto-submit-input"
                                                                                                    aria-checked="{}"/><label
                                                                                                    data-sm-radio-button-label
                                                                                                    class="answer-label auto-submit-input radio-button-label no-touch touch-sensitive clearfix"
                                                                                                    for="question_{{$Questionary->id}}_{{$i}}"><span
                                                                                                        class="radio-button-label-text question-body-font-theme user-generated ">{{$Questionary->$options}}</span></label>
                                                                                        </div>
                                                                                    </div>
                                                                                @endif
                                                                            @endfor
                                                                        </div>
                                                                    </div>
                                                                </fieldset>
                                                            </div>
                                                        </div>

                                                    </div>
                                                @endif
                                            @else
                                                Missed Question option
                                            @endif

                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <!-- Default checked -->
                        </div>
                        <!----End Of Modal--->
                            
                        </form>
                                @if(isset($is_complete)&&($is_complete==1))
                                <br>
                                    <input hidden id="survey_user_type" name="survey_user_type"
                                        value="{{ \Auth::check() ? 'participate' : 'anonymous' }}" type="text">
                                    <div class="survey-submit-actions clearfix">
                                        <div class="">
                                            <h4 class="thanks"><strong>Thanks for your contribution!</strong></h4>
                                        </div>
                                        <div class="checkBoxWrap" style='margin:0 !important'>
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
                                                        name="permission_for_analysis" value="yes">
                                                    <label for="item11">
                                                        I agree to the Privacy Policy and the Terms and
                                                        Conditions
                                                    </label>
                                                </div>
                                                <div class="checkboxItem">
                                                    <input type="checkbox" id="item12" value="yes" checked>
                                                    <label for="item12">
                                                        I agree to the collection and sharing of data for
                                                        research purpose
                                                    </label>
                                                </div>
                                                <div class="checkboxItem">
                                                    <input type="checkbox" id="item13" value="yes" checked>
                                                    <label for="item13">
                                                        I agree to the use of third party cookies for
                                                        research
                                                        purposes
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <br>
                                        <br>

                                        <div class="text-center">

                                            <button type="button" class="btn small done-button survey-page-button user-generated notranslate">
                                                DONE
                                            </button>


                                        </div>

                                    </div>
                                @endif
                            </div>
                            </div>
                            </div>
                        </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>

    </div>
</div>


<div id="myModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
        <div class="modal-content">
            <button type="button" class="close close2" data-dismiss="modal">&times;</button>
            <div class="modal-body">

                <h3 style="text-align: center;"><b>Dear User</b></h3>
                <p style="text-align: center;">You have to sign in for exciting gifts & offers.</p>
                <p style="text-align: center;">
                    <button type="button" style="color: #ffffff;height: 40px;width: 200px;background-color: green;"
                        class="btn SurveySignBtn " data-rebtn="sign-in"><b>Sign In</b></button>
                </p>

                <br>
                <h5 style="text-align: center;">
                    <span style="font-size: 14px; display: block;">Don't have an account?</span><br>
                    <button type="button" data-rebtn="sign-up"
                        style="background-color: #CE367F;color: #ffffff;height: 40px;width: 200px;"
                        class="btn SurveySignBtn">Sign
                        Up</button>
                </h5>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default close2" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>



@endsection

@section('js')
    <script type="text/javascript">
        $(document).ready(function() {

            //Modal Close button
            $('.close2').click(function() {
                //Code to be executed when close is clicked
                console.log('close');
                var redirect_url = "{{ route('surveyCampaignAnserSubmit') }}";
                window.location.href = redirect_url;
            });
            // Done button
            $('.done-button').on('click', function() {
                console.log('donebtn');
                var user_type = $('#survey_user_type').val();

                var aggreeAll = $('#agreeAll').is(':checked');

                console.log('aggreeAll',aggreeAll);

                if(aggreeAll){
                    if (user_type == 'anonymous') {
                        const modalBackdrop = document.getElementById('modalBackdrop');
                        const customModal = document.getElementById('customModal');
                        modalBackdrop.classList.remove('active');
                        customModal.classList.remove('active');
                        $('#myModal').modal('show');
                    } else {
                        
                        var redirect_url = "{{ route('surveyCampaignAnserSubmit') }}";
                        console.log('redirect_url');
                        window.location.href = redirect_url;
                    }
                }else{
                    alert("Please check agree all !!")
                }


            });

            //Modal signup and signin
            $('.SurveySignBtn').on('click', function() {

                console.log('signbtn');
                var redirect = $(this).data("rebtn");
                var redirect_url = '';
                if (redirect == 'sign-in')
                    redirect_url = '{{ route('survey-login') }}';
                else redirect_url = '{{ route('survey-otp') }}';

                window.location.href = redirect_url;

            });

        });
    </script>




<!-- Conditional Question Javascript  for mobile screen-->
<script>
var windowWidth = $(window).width();
if (windowWidth <= 767) { 
    $(document).ready(function () {
        function isOnScreen(element) {
            if (!element || !element.getBoundingClientRect) {
                console.error("Invalid element passed to isOnScreen.");
                return false;
            }

            const rect = element.getBoundingClientRect();
            const windowWidth = window.innerWidth || document.documentElement.clientWidth;
            const windowHeight = window.innerHeight || document.documentElement.clientHeight;

            return (
                rect.top >= 0 &&
                rect.left >= 0 &&
                rect.bottom <= windowHeight &&
                rect.right <= windowWidth
            );
        }

        function switchToNextQuestion(currentElement) {
            const currentQuestion = $(currentElement).closest(".question-row-innr");
            if (!isOnScreen(currentQuestion[0])) {
                console.error("Current question is not on screen.");
                return;
            }

            // Add slide-out animation
            currentQuestion.addClass("slide-active");

            // Wait for animation to complete before marking as completed
            setTimeout(function () {
                currentQuestion.removeClass("slide-active").addClass("completed").fadeOut();
                console.log("Slide-out animation completed.");
            }, 500); // Adjusted duration for smooth animation
        }

        // Handle change event on input fields
        $(".auto-submit-input").on("change", function (event) {

            console.log("DDDD");
            event.preventDefault(); // Prevent default form submission

            const actionUrl = $("#questionForm").attr("action");
            const formData = $("#questionForm").serialize();

            // Slide to the next question
            //switchToNextQuestion($(this));

            // AJAX request to submit data and load the next question
            $.ajax({
                url: actionUrl,
                type: "POST",
                data: formData,
                success: function (response) {
                    $("#condition-question").html(response);

                    //Rebind event listeners for dynamically loaded elements
                    // $(".auto-submit-input").off("change").on("change", function () {
                    //     switchToNextQuestion($(this));
                    // });
                    handleNewQuestion(response);
                    
                },
                error: function (xhr) {
                    console.error("Error loading question:", xhr.responseText);
                }
            });
        });


        // Trigger slide-in animation for the first question on page load
        $(".question-row-innr.active").addClass("slide-in");
    });
}
</script>

<script>
 $(document).ready(function () {
    
    // Function to handle slide animation
    function slideToNextQuestion(currentElement) {
        const currentQuestion = $(currentElement).closest('.question-row-innr');

        // Remove active class from all questions
        $('.question-row-innr').removeClass('active');
        console.log('Next Init')

        // Add slide-out animation class to the current question
        currentQuestion.addClass('slide-active');

        // Wait for the slide-out animation to complete
        setTimeout(function () {
            currentQuestion.removeClass('slide-active').addClass('completed'); // Mark the question as completed
            console.log('Next Time Out')
        }, 500); // Matches CSS transition duration
    }

    // Function to handle new question loading and active class
    function handleNewQuestion(response) {
        const newQuestionContainer = $('#condition-question');

        if (response) {
            newQuestionContainer.html(response);
            console.log('handle Init');

            // Add slide-in animation to the new question
            const newQuestionRow = newQuestionContainer.find('.question-row-innr').first();

            if (newQuestionRow.length > 0) {
                newQuestionRow.addClass('slide-in');

                // Ensure only the current question gets the active class
                setTimeout(function () {
                    newQuestionRow.removeClass('slide-in').addClass('active'); // Set the new question as active
                    console.log('handle timeout');
                }, 500); // Matches CSS transition duration
            } else {
                console.error("New question element not found in response!");
            }
        } else {
            console.error("Empty response received!");
        }
    }

    // Add a debounce mechanism to prevent multiple AJAX calls
    let isAjaxRunning = false;

    // Avoid multiple event listeners with input select
    $(document).off("change", ".auto-submit-input").on("change", ".auto-submit-input", function (event) {
        event.preventDefault();

        console.log("CCCCC");

        // Prevent multiple simultaneous AJAX calls
        if (isAjaxRunning) {
            console.log("AJAX call already in progress.");
            return;
        }

        const actionUrl = $('#questionForm').attr('action'); // Form action URL
        const formData = $('#questionForm').serialize(); // Serialize form data
        const csrfToken = $('meta[name="csrf-token"]').attr('content'); // CSRF token
        const currentElement = this; // Current input element
        // const input_val = $('.auto-submit-input').val();

        // alert(input_val);

        // if (!input_val) {
        //     console.error("Input value is missing!");
        //     return;
        // }

        // Trigger slide-out animation for current question
        //slideToNextQuestion(currentElement);

        // Set flag to indicate AJAX call in progress
        isAjaxRunning = true;

        // Perform AJAX request
        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            success: function (response) {
                // alert("Ok");
                // Reset the AJAX running flag
                isAjaxRunning = false;

                // Handle new question with active class
                handleNewQuestion(response);
            },
            error: function (xhr) {
                // Reset the AJAX running flag
                isAjaxRunning = false;

                alert('An error occurred. Please try again.');
                console.error("AJAX Error:", xhr.responseText);
            }
        });
        
    });

    
    // Trigger slide-in animation for the first question
    $(".question-row-innr.active").addClass("slide-in");
});


 </script> 


<!-- JavaScript for modal-->
<script>
    // Selecting elements
    const openModalBtn = document.querySelector('.open-modal-btn');
    const modalBackdrop = document.getElementById('modalBackdrop');
    const customModal = document.getElementById('customModal');
    const closeModalBtn = document.getElementById('closeModalBtn');

    // Open modal
    openModalBtn.addEventListener('click', () => {
      modalBackdrop.classList.add('active');
      customModal.classList.add('active');
    });

    // Close modal
    closeModalBtn.addEventListener('click', () => {
      modalBackdrop.classList.remove('active');
      customModal.classList.remove('active');
    });

    // Prevent modal close when clicking outside the modal
    modalBackdrop.addEventListener('click', (event) => {
      event.stopPropagation(); // Do nothing
    });
  </script>




@endsection



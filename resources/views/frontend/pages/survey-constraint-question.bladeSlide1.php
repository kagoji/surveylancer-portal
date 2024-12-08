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
        .question-row {
            display: none;
        }

        .question-row:first-of-type {
            display: block;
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
        /* .question-row-innr{
            position: fixed;
            top: 50%;
            left: 50%;
            z-index: 9999999999 !important;
        } */

        /* Slide-in animation */
        .question-row.slide-in {
            animation: slideIn 0.5s ease forwards;
        }

        /* Slide-out animation */
        .question-row.slide-active {
            animation: slideOut 0.5s ease forwards;
        }

        /* Keyframes for slide animations */
        @keyframes slideIn {
            from {
                transform: translateX(-100%);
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
                transform: translateX(100%);
                opacity: 0;
            }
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
                        <div id="condition-question">
                        <form id="questionForm" class="form-horizontal " role="form"
                            action="{{url('/question/constraint/answer/process') }}"
                            method="POST" novalidate data-survey-page-form>

                            {{ csrf_field() }}

                            <input hidden name="campaign_id" value="{{ $campaign_id }}" type="text">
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
                                            <input type="hidden" name="question_answer_title[]"
                                                value="{{ $Questionary->question_title }}">
                                            <input type="hidden" name="question_type[]"
                                                value="{{ $Questionary->question_type }}">
                                            <input type="hidden" name="question_option_answer_type[]"
                                                   value="{{$Questionary->answer_type}}">
                                            <input type="hidden" name="question_points[]"
                                                value="{{ $Questionary->question_points }}">





                                        @if($Questionary->question_type == "single") {{-- Single Question Block --}}
                                            @if($Questionary->answer_type == "rating") {{-- Rating Type Question --}}
                                                <div class="question-row question-row-innr  clearfix" tabindex="0" id="question_{{$Questionary->question_position}}">
                                                    <div class="question-container">
                                                        <div class="question-fieldset question-legend">
                                                            <p class="quenstionCountdown">{{ $answer_campaign}} / {{ $total_campaign }}</p>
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


                                                {{-- <div class="question-row clearfix" tabindex="-1">
                                                    <div id="campaign_{{$campaign_id}}_{{$Questionary->question_position}}_question-field" data-question-type="single_choice_vertical_two_col" data-rq-question-type="single_choice_vertical_two_col" class="question-container">
                                                        <div class=" question-fieldset question-legend">
                                                            {{-- <p class="quenstionCountdown">{{ $Questionary->question_position}} / {{ $numOfQuestion }}</p> --}}
                                                            {{-- <p class="quenstionCountdown">{{ $key+1}} / {{ $numOfQuestion }}</p>
                                                            <h4 class="question-title-container"><span class="required-asterisk notranslate">*</span><span class="question-number notranslate">&nbsp;{{ $Questionary->question_position}}<span class="question-dot">.</span></span><span class="user-generated notranslate">{{ $Questionary->question_title }}</span>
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
                                                                                <input type="radio" name="question_{{$Questionary->id}}[]"
                                                                                value="{{$Questionary->$options}}_{{$i}}"
                                                                                id="question_{{$Questionary->id}}_{{$i}}">
                                                                                <label for="question_{{$Questionary->id}}_{{$i}}">{{$i-1}}</label>
                                                                            @endif
                                                                        @endfor

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div> 
                                                    <script>
                                                        $(document).ready(function () {
                                                            $("#campaign_{{$campaign_id}}_{{$Questionary->question_position}}_question-field input[type=radio]").on("click", function () {
                                                                $("#campaign_{{$campaign_id}}_{{$Questionary->question_position}}_question-field_ok").removeClass('hide');
                                                            });
                                                        });
                                                    </script>

                                                    <input type="submit" id="campaign_{{$campaign_id}}_{{$Questionary->question_position}}_question-field_ok" class="new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;" value="NEXT" />
                                                </div> --}}

                                                <script>
                                                    $(document).ready(function () {
                                                        // Function to handle slide animation
                                                        function slideToNextQuestion(currentElement) {
                                                            const currentQuestion = $(currentElement).closest('.question-row');

                                                            // Remove active class from all questions
                                                            $('.question-row').removeClass('active');

                                                            // Add slide-out animation class to the current question
                                                            currentQuestion.addClass('slide-active');

                                                            // Wait for the slide-out animation to complete
                                                            setTimeout(function () {
                                                                currentQuestion.removeClass('slide-active').addClass('completed'); // Mark the question as completed
                                                            }, 500); // Matches CSS transition duration
                                                        }

                                                        // Function to handle new question loading and active class
                                                        function handleNewQuestion(response) {
                                                            $('#condition-question').html(response);

                                                            // Add slide-in animation to the new question
                                                            const newQuestionRow = $('#condition-question .question-row').first();

                                                            if (newQuestionRow.length > 0) {
                                                                newQuestionRow.addClass('slide-in');

                                                                // Ensure only the current question gets the active class
                                                                setTimeout(function () {
                                                                    newQuestionRow.removeClass('slide-in').addClass('active'); // Set the new question as active
                                                                }, 500); // Matches CSS transition duration
                                                            } else {
                                                                console.error("New question element not found!");
                                                            }
                                                        }

                                                        // Event listener for inputs
                                                        $(document).on("change", ".auto-submit-input", function (event) {
                                                            event.preventDefault();

                                                            const actionUrl = $('#questionForm').attr('action'); // Form action URL
                                                            const formData = $('#questionForm').serialize(); // Serialize form data
                                                            const csrfToken = $('meta[name="csrf-token"]').attr('content'); // CSRF token
                                                            const currentElement = this; // Current input element

                                                            // Trigger slide-out animation for current question
                                                            slideToNextQuestion(currentElement);

                                                            // Perform AJAX request
                                                            $.ajax({
                                                                url: actionUrl,
                                                                type: 'POST',
                                                                data: formData,
                                                                headers: {
                                                                    'X-CSRF-TOKEN': csrfToken
                                                                },
                                                                success: function (response) {
                                                                    // Handle new question with active class
                                                                    handleNewQuestion(response);
                                                                },
                                                                error: function (xhr) {
                                                                    alert('An error occurred. Please try again.');
                                                                    console.error(xhr.responseText);
                                                                }
                                                            });
                                                        });
                                                    });
                                             </script>

                                            @elseif($Questionary->answer_type == "dropdown") {{-- Dropdown Type Question --}}
                                                <div class="question-row question-row-innr clearfix overlay" tabindex="0" id="question_{{$Questionary->question_position}}">
                                                    <div class="question-container">
                                                        <div class="question-multiple-choice">
                                                            <h3 class="screenreader-only">Question Title</h3>
                                                            <fieldset class="question-fieldset">
                                                                <p class="quenstionCountdown">{{ $answer_campaign}} / {{ $total_campaign }}</p>
                                                                <legend class="question-legend">
                                                                    <h4 class="question-title-container">
                                                                        <span class="required-asterisk notranslate">*</span>
                                                                        <span class="question-number notranslate">Q<span class="question-dot">. </span></span>
                                                                        <span class="user-generated notranslate">{{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                </legend>
                                                                <div class="question-body clearfix">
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

                                                <script>
                                                    $(document).ready(function () {
                                                        // Function to handle slide animation
                                                        function slideToNextQuestion(currentElement) {
                                                            const currentQuestion = $(currentElement).closest('.question-row');

                                                            // Remove active class from all questions
                                                            $('.question-row').removeClass('active');

                                                            // Add slide-out animation class to the current question
                                                            currentQuestion.addClass('slide-active');

                                                            // Wait for the slide-out animation to complete
                                                            setTimeout(function () {
                                                                currentQuestion.removeClass('slide-active').addClass('completed'); // Mark the question as completed
                                                            }, 500); // Matches CSS transition duration
                                                        }

                                                        // Function to handle new question loading and active class
                                                        function handleNewQuestion(response) {
                                                            $('#condition-question').html(response);

                                                            // Add slide-in animation to the new question
                                                            const newQuestionRow = $('#condition-question .question-row').first();

                                                            if (newQuestionRow.length > 0) {
                                                                newQuestionRow.addClass('slide-in');

                                                                // Ensure only the current question gets the active class
                                                                setTimeout(function () {
                                                                    newQuestionRow.removeClass('slide-in').addClass('active'); // Set the new question as active
                                                                }, 500); // Matches CSS transition duration
                                                            } else {
                                                                console.error("New question element not found!");
                                                            }
                                                        }

                                                        // Event listener for inputs
                                                        $(document).on("change", ".auto-submit-input", function (event) {
                                                            event.preventDefault();

                                                            const actionUrl = $('#questionForm').attr('action'); // Form action URL
                                                            const formData = $('#questionForm').serialize(); // Serialize form data
                                                            const csrfToken = $('meta[name="csrf-token"]').attr('content'); // CSRF token
                                                            const currentElement = this; // Current input element

                                                            // Trigger slide-out animation for current question
                                                            slideToNextQuestion(currentElement);

                                                            // Perform AJAX request
                                                            $.ajax({
                                                                url: actionUrl,
                                                                type: 'POST',
                                                                data: formData,
                                                                headers: {
                                                                    'X-CSRF-TOKEN': csrfToken
                                                                },
                                                                success: function (response) {
                                                                    // Handle new question with active class
                                                                    handleNewQuestion(response);
                                                                },
                                                                error: function (xhr) {
                                                                    alert('An error occurred. Please try again.');
                                                                    console.error(xhr.responseText);
                                                                }
                                                            });
                                                        });
                                                    });
                                             </script>

                                                @elseif ($Questionary->answer_type=="text") {{-- TextType QUestion --}}
                                                    {{-- <div class="question-click-shield" tabindex="-1"></div> --}}
                                                    <div class="question-row question-row-innr clearfix overlay"  tabindex="0">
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
                                                                            class="question-number notranslate">Q<span class="question-dot">.</span></span><span
                                                                            class="user-generated notranslate">{{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                    <div class="question-body clearfix notranslate ">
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
                                                        
                                                        <script>
                                                    $(document).ready(function () {
                                                        // Function to handle slide animation
                                                        function slideToNextQuestion(currentElement) {
                                                            const currentQuestion = $(currentElement).closest('.question-row');

                                                            // Remove active class from all questions
                                                            $('.question-row').removeClass('active');

                                                            // Add slide-out animation class to the current question
                                                            currentQuestion.addClass('slide-active');

                                                            // Wait for the slide-out animation to complete
                                                            setTimeout(function () {
                                                                currentQuestion.removeClass('slide-active').addClass('completed'); // Mark the question as completed
                                                            }, 500); // Matches CSS transition duration
                                                        }

                                                        // Function to handle new question loading and active class
                                                        function handleNewQuestion(response) {
                                                            $('#condition-question').html(response);

                                                            // Add slide-in animation to the new question
                                                            const newQuestionRow = $('#condition-question .question-row').first();

                                                            if (newQuestionRow.length > 0) {
                                                                newQuestionRow.addClass('slide-in');

                                                                // Ensure only the current question gets the active class
                                                                setTimeout(function () {
                                                                    newQuestionRow.removeClass('slide-in').addClass('active'); // Set the new question as active
                                                                }, 500); // Matches CSS transition duration
                                                            } else {
                                                                console.error("New question element not found!");
                                                            }
                                                        }

                                                        // Event listener for inputs
                                                        $(document).on("change", ".auto-submit-input", function (event) {
                                                            event.preventDefault();

                                                            const actionUrl = $('#questionForm').attr('action'); // Form action URL
                                                            const formData = $('#questionForm').serialize(); // Serialize form data
                                                            const csrfToken = $('meta[name="csrf-token"]').attr('content'); // CSRF token
                                                            const currentElement = this; // Current input element

                                                            // Trigger slide-out animation for current question
                                                            slideToNextQuestion(currentElement);

                                                            // Perform AJAX request
                                                            $.ajax({
                                                                url: actionUrl,
                                                                type: 'POST',
                                                                data: formData,
                                                                headers: {
                                                                    'X-CSRF-TOKEN': csrfToken
                                                                },
                                                                success: function (response) {
                                                                    // Handle new question with active class
                                                                    handleNewQuestion(response);
                                                                },
                                                                error: function (xhr) {
                                                                    alert('An error occurred. Please try again.');
                                                                    console.error(xhr.responseText);
                                                                }
                                                            });
                                                        });
                                                    });
                                             </script>
                                                        <!-- <script>
                                                            $(document).ready(function () {

                                                                $("#question_{{ $campaign_id }}_{{ $Questionary->question_position }}").on('input propertychange paste', function() {
                                                                    $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-ok")
                                                                        .removeClass('hide');
                                                                });
                                                            });
                                                        </script>

                                                        <input type="submit" id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-ok" class="new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;" value="NEXT" /> -->
                                                    </div>
                                                @elseif ($Questionary->answer_type=="image") {{-- image Type QUestion --}}

                                                <div class="question-row question-row-innr clearfix overlay" tabindex="0">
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
                                                                            class="question-number notranslate">Q<span
                                                                            class="question-dot">.</span></span><span
                                                                            class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                </legend>
                                                                <div class="question-body clearfix notranslate ">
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
                                                    <script>
                                                    $(document).ready(function () {
                                                        // Function to handle slide animation
                                                        function slideToNextQuestion(currentElement) {
                                                            const currentQuestion = $(currentElement).closest('.question-row');

                                                            // Remove active class from all questions
                                                            $('.question-row').removeClass('active');

                                                            // Add slide-out animation class to the current question
                                                            currentQuestion.addClass('slide-active');

                                                            // Wait for the slide-out animation to complete
                                                            setTimeout(function () {
                                                                currentQuestion.removeClass('slide-active').addClass('completed'); // Mark the question as completed
                                                            }, 500); // Matches CSS transition duration
                                                        }

                                                        // Function to handle new question loading and active class
                                                        function handleNewQuestion(response) {
                                                            $('#condition-question').html(response);

                                                            // Add slide-in animation to the new question
                                                            const newQuestionRow = $('#condition-question .question-row').first();

                                                            if (newQuestionRow.length > 0) {
                                                                newQuestionRow.addClass('slide-in');

                                                                // Ensure only the current question gets the active class
                                                                setTimeout(function () {
                                                                    newQuestionRow.removeClass('slide-in').addClass('active'); // Set the new question as active
                                                                }, 500); // Matches CSS transition duration
                                                            } else {
                                                                console.error("New question element not found!");
                                                            }
                                                        }

                                                        // Event listener for inputs
                                                        $(document).on("change", ".auto-submit-input", function (event) {
                                                            event.preventDefault();

                                                            const actionUrl = $('#questionForm').attr('action'); // Form action URL
                                                            const formData = $('#questionForm').serialize(); // Serialize form data
                                                            const csrfToken = $('meta[name="csrf-token"]').attr('content'); // CSRF token
                                                            const currentElement = this; // Current input element

                                                            // Trigger slide-out animation for current question
                                                            slideToNextQuestion(currentElement);

                                                            // Perform AJAX request
                                                            $.ajax({
                                                                url: actionUrl,
                                                                type: 'POST',
                                                                data: formData,
                                                                headers: {
                                                                    'X-CSRF-TOKEN': csrfToken
                                                                },
                                                                success: function (response) {
                                                                    // Handle new question with active class
                                                                    handleNewQuestion(response);
                                                                },
                                                                error: function (xhr) {
                                                                    alert('An error occurred. Please try again.');
                                                                    console.error(xhr.responseText);
                                                                }
                                                            });
                                                        });
                                                    });
                                             </script>
                                                    <!-- <script>
                                                        $(document).ready(function () {
                                                            $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }} input[type=radio]").on("click", function () {
                                                                $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-Ok").removeClass('hide');
                                                            });
                                                        });
                                                    </script>

                                                    <input type="submit" id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-Ok" class="new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;" value="NEXT" /> -->
                                                </div>

                                                @elseif ($Questionary->answer_type=="emoji") {{-- emoji Type QUestion --}}

                                                <div class="question-row question-row-innr clearfix overlay" tabindex="0">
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
                                                                            class="question-number notranslate">Q<span
                                                                            class="question-dot">.</span></span><span
                                                                            class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                </legend>
                                                                <div class="question-body clearfix notranslate ">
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
                                                    <script>
                                                    $(document).ready(function () {
                                                        // Function to handle slide animation
                                                        function slideToNextQuestion(currentElement) {
                                                            const currentQuestion = $(currentElement).closest('.question-row');

                                                            // Remove active class from all questions
                                                            $('.question-row').removeClass('active');

                                                            // Add slide-out animation class to the current question
                                                            currentQuestion.addClass('slide-active');

                                                            // Wait for the slide-out animation to complete
                                                            setTimeout(function () {
                                                                currentQuestion.removeClass('slide-active').addClass('completed'); // Mark the question as completed
                                                            }, 500); // Matches CSS transition duration
                                                        }

                                                        // Function to handle new question loading and active class
                                                        function handleNewQuestion(response) {
                                                            $('#condition-question').html(response);

                                                            // Add slide-in animation to the new question
                                                            const newQuestionRow = $('#condition-question .question-row').first();

                                                            if (newQuestionRow.length > 0) {
                                                                newQuestionRow.addClass('slide-in');

                                                                // Ensure only the current question gets the active class
                                                                setTimeout(function () {
                                                                    newQuestionRow.removeClass('slide-in').addClass('active'); // Set the new question as active
                                                                }, 500); // Matches CSS transition duration
                                                            } else {
                                                                console.error("New question element not found!");
                                                            }
                                                        }

                                                        // Event listener for inputs
                                                        $(document).on("change", ".auto-submit-input", function (event) {
                                                            event.preventDefault();

                                                            const actionUrl = $('#questionForm').attr('action'); // Form action URL
                                                            const formData = $('#questionForm').serialize(); // Serialize form data
                                                            const csrfToken = $('meta[name="csrf-token"]').attr('content'); // CSRF token
                                                            const currentElement = this; // Current input element

                                                            // Trigger slide-out animation for current question
                                                            slideToNextQuestion(currentElement);

                                                            // Perform AJAX request
                                                            $.ajax({
                                                                url: actionUrl,
                                                                type: 'POST',
                                                                data: formData,
                                                                headers: {
                                                                    'X-CSRF-TOKEN': csrfToken
                                                                },
                                                                success: function (response) {
                                                                    // Handle new question with active class
                                                                    handleNewQuestion(response);
                                                                },
                                                                error: function (xhr) {
                                                                    alert('An error occurred. Please try again.');
                                                                    console.error(xhr.responseText);
                                                                }
                                                            });
                                                        });
                                                    });
                                             </script>
                                                    <!-- <script>
                                                        $(document).ready(function () {
                                                            $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }} input[type=radio]").on("click", function () {
                                                                $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-Ok").removeClass('hide');
                                                            });
                                                        });
                                                    </script>

                                                    <input type="submit" id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-Ok" class="new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;" value="NEXT" /> -->
                                                </div>



                                                @elseif ($Questionary->answer_type=="flash_image") {{-- flash_image Type QUestion --}}
                                                    {{-- <div class="question-click-shield" tabindex="-1"
                                                            style="height: 201px; width: 840px; display: block;"></div> --}}
                                                    <div class="question-row question-row-innr clearfix overlay" tabindex="-1">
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
                                                                                class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                        </h4>
                                                                    </legend>
                                                                    <div class="question-body clearfix notranslate ">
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
                                                        <script>
                                                    $(document).ready(function () {
                                                        // Function to handle slide animation
                                                        function slideToNextQuestion(currentElement) {
                                                            const currentQuestion = $(currentElement).closest('.question-row');

                                                            // Remove active class from all questions
                                                            $('.question-row').removeClass('active');

                                                            // Add slide-out animation class to the current question
                                                            currentQuestion.addClass('slide-active');

                                                            // Wait for the slide-out animation to complete
                                                            setTimeout(function () {
                                                                currentQuestion.removeClass('slide-active').addClass('completed'); // Mark the question as completed
                                                            }, 500); // Matches CSS transition duration
                                                        }

                                                        // Function to handle new question loading and active class
                                                        function handleNewQuestion(response) {
                                                            $('#condition-question').html(response);

                                                            // Add slide-in animation to the new question
                                                            const newQuestionRow = $('#condition-question .question-row').first();

                                                            if (newQuestionRow.length > 0) {
                                                                newQuestionRow.addClass('slide-in');

                                                                // Ensure only the current question gets the active class
                                                                setTimeout(function () {
                                                                    newQuestionRow.removeClass('slide-in').addClass('active'); // Set the new question as active
                                                                }, 500); // Matches CSS transition duration
                                                            } else {
                                                                console.error("New question element not found!");
                                                            }
                                                        }

                                                        // Event listener for inputs
                                                        $(document).on("change", ".auto-submit-input", function (event) {
                                                            event.preventDefault();

                                                            const actionUrl = $('#questionForm').attr('action'); // Form action URL
                                                            const formData = $('#questionForm').serialize(); // Serialize form data
                                                            const csrfToken = $('meta[name="csrf-token"]').attr('content'); // CSRF token
                                                            const currentElement = this; // Current input element

                                                            // Trigger slide-out animation for current question
                                                            slideToNextQuestion(currentElement);

                                                            // Perform AJAX request
                                                            $.ajax({
                                                                url: actionUrl,
                                                                type: 'POST',
                                                                data: formData,
                                                                headers: {
                                                                    'X-CSRF-TOKEN': csrfToken
                                                                },
                                                                success: function (response) {
                                                                    // Handle new question with active class
                                                                    handleNewQuestion(response);
                                                                },
                                                                error: function (xhr) {
                                                                    alert('An error occurred. Please try again.');
                                                                    console.error(xhr.responseText);
                                                                }
                                                            });
                                                        });
                                                    });
                                             </script>
                                                        <!-- <script>
                                                                $(document).ready(function () {
                                                                    $("#flash_{{ $campaign_id }}_{{ $Questionary->question_position}}").focus(function () {
                                                                        alert("focus");
                                                                        $(this).find('img').invert();
                                                                        //$("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-Ok").removeClass('hide');
                                                                    });
                                                                });
                                                        </script>


                                                        <input type="submit" id="#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-Ok" class="new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;" value="NEXT" /> -->
                                                    </div>
                                                @elseif ($Questionary->answer_type=="slider") {{-- slider Type QUestion --}}

                                                <div class="question-row question-row-innr clearfix overlay" tabindex="0">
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
                                                                <div class="question-body clearfix notranslate ">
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

                                                     <input type="submit" id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_range_ok" class="auto-submit-input new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;" value="OK" /> 
                                                </div>

                                                <script>
                                                    $(document).ready(function () {
                                                        $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }} input[type=range]").on(
                                                            "change",
                                                            function () {
                                                                var option = $("#myRange_{{ $Questionary->question_position }}").val();
                                                                $("#question_range_{{ $Questionary->question_position }}").val(option + '_' + option);
                                                                $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_range_ok")
                                                                    .removeClass('hide');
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


<script>
                                                    $(document).ready(function () {
                                                        // Function to handle slide animation
                                                        function slideToNextQuestion(currentElement) {
                                                            const currentQuestion = $(currentElement).closest('.question-row');

                                                            // Remove active class from all questions
                                                            $('.question-row').removeClass('active');

                                                            // Add slide-out animation class to the current question
                                                            currentQuestion.addClass('slide-active');

                                                            // Wait for the slide-out animation to complete
                                                            setTimeout(function () {
                                                                currentQuestion.removeClass('slide-active').addClass('completed'); // Mark the question as completed
                                                            }, 500); // Matches CSS transition duration
                                                        }

                                                        // Function to handle new question loading and active class
                                                        function handleNewQuestion(response) {
                                                            $('#condition-question').html(response);

                                                            // Add slide-in animation to the new question
                                                            const newQuestionRow = $('#condition-question .question-row').first();

                                                            if (newQuestionRow.length > 0) {
                                                                newQuestionRow.addClass('slide-in');

                                                                // Ensure only the current question gets the active class
                                                                setTimeout(function () {
                                                                    newQuestionRow.removeClass('slide-in').addClass('active'); // Set the new question as active
                                                                }, 500); // Matches CSS transition duration
                                                            } else {
                                                                console.error("New question element not found!");
                                                            }
                                                        }

                                                        // Event listener for inputs
                                                        $(document).on("change", ".auto-submit-input", function (event) {
                                                            event.preventDefault();

                                                            const actionUrl = $('#questionForm').attr('action'); // Form action URL
                                                            const formData = $('#questionForm').serialize(); // Serialize form data
                                                            const csrfToken = $('meta[name="csrf-token"]').attr('content'); // CSRF token
                                                            const currentElement = this; // Current input element

                                                            // Trigger slide-out animation for current question
                                                            slideToNextQuestion(currentElement);

                                                            // Perform AJAX request
                                                            $.ajax({
                                                                url: actionUrl,
                                                                type: 'POST',
                                                                data: formData,
                                                                headers: {
                                                                    'X-CSRF-TOKEN': csrfToken
                                                                },
                                                                success: function (response) {
                                                                    // Handle new question with active class
                                                                    handleNewQuestion(response);
                                                                },
                                                                error: function (xhr) {
                                                                    alert('An error occurred. Please try again.');
                                                                    console.error(xhr.responseText);
                                                                }
                                                            });
                                                        });
                                                    });
                                             </script>
                                                @elseif ($Questionary->answer_type=="audio") {{-- audio Type QUestion --}}
                                                {{-- <div class="question-click-shield" tabindex="-1"
                                                        style="height: 201px; width: 840px; display: block;"></div> --}}
                                                <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}" class="question-row clearfix overlay" tabindex="0">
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
                                                                            class="question-number notranslate">Q<span
                                                                            class="question-dot">.</span></span><span
                                                                            class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                </legend>
                                                                <div class="question-body clearfix notranslate ">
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
                                                    

                                                    <!-- <script>
                                                        $(document).ready(function () {
                                                            $(".recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }} .btn").on("click", function () {
                                                                $("#recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }}_ok").removeClass('hide');
                                                            });
                                                        });
                                                    </script>
                                                    <input type="submit" id="recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }}_ok" class="new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;" value="NEXT" /> -->
                                                </div>

                                                @else {{-- single mcq Type QUestion --}}
                                                    {{-- <div class="question-click-shield" tabindex="-1"></div> --}}
                                                    <div class="question-row clearfix overlay"  tabindex="0">
                                                        <div data-question-type="single_choice_vertical_two_col"
                                                            data-rq-question-type="single_choice_vertical_two_col"
                                                            class="question-container">
                                                            <div id="campaign_{{$campaign_id}}_{{$Questionary->id}}_question-field"
                                                                data-qnumber="5"
                                                                data-qdispnumber="5" data-question-id="617913915"
                                                                class="question-single-choice-radio qn question vertical_two_col">
                                                                <h3 class="screenreader-only">Question Title</h3>
                                                                <fieldset class="question-fieldset" data-radio-button-group>
                                                                    <p class="quenstionCountdown">{{ $answer_campaign}} / {{ $total_campaign }}</p>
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
                                                                    <div class="question-body clearfix notranslate ">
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
                                                        <script>
                                                    $(document).ready(function () {
                                                        // Function to handle slide animation
                                                        function slideToNextQuestion(currentElement) {
                                                            const currentQuestion = $(currentElement).closest('.question-row');

                                                            // Remove active class from all questions
                                                            $('.question-row').removeClass('active');

                                                            // Add slide-out animation class to the current question
                                                            currentQuestion.addClass('slide-active');

                                                            // Wait for the slide-out animation to complete
                                                            setTimeout(function () {
                                                                currentQuestion.removeClass('slide-active').addClass('completed'); // Mark the question as completed
                                                            }, 500); // Matches CSS transition duration
                                                        }

                                                        // Function to handle new question loading and active class
                                                        function handleNewQuestion(response) {
                                                            $('#condition-question').html(response);

                                                            // Add slide-in animation to the new question
                                                            const newQuestionRow = $('#condition-question .question-row').first();

                                                            if (newQuestionRow.length > 0) {
                                                                newQuestionRow.addClass('slide-in');

                                                                // Ensure only the current question gets the active class
                                                                setTimeout(function () {
                                                                    newQuestionRow.removeClass('slide-in').addClass('active'); // Set the new question as active
                                                                }, 500); // Matches CSS transition duration
                                                            } else {
                                                                console.error("New question element not found!");
                                                            }
                                                        }

                                                        // Event listener for inputs
                                                        $(document).on("change", ".auto-submit-input", function (event) {
                                                            event.preventDefault();

                                                            const actionUrl = $('#questionForm').attr('action'); // Form action URL
                                                            const formData = $('#questionForm').serialize(); // Serialize form data
                                                            const csrfToken = $('meta[name="csrf-token"]').attr('content'); // CSRF token
                                                            const currentElement = this; // Current input element

                                                            // Trigger slide-out animation for current question
                                                            slideToNextQuestion(currentElement);

                                                            // Perform AJAX request
                                                            $.ajax({
                                                                url: actionUrl,
                                                                type: 'POST',
                                                                data: formData,
                                                                headers: {
                                                                    'X-CSRF-TOKEN': csrfToken
                                                                },
                                                                success: function (response) {
                                                                    // Handle new question with active class
                                                                    handleNewQuestion(response);
                                                                },
                                                                error: function (xhr) {
                                                                    alert('An error occurred. Please try again.');
                                                                    console.error(xhr.responseText);
                                                                }
                                                            });
                                                        });
                                                    });
                                             </script>
                                                        <!-- <script>
                                                            $(document).ready(function () {

                                                                $("#campaign_{{$campaign_id}}_{{$Questionary->id}}_question-field input[type=radio]").on("click", function () {

                                                                    $("#campaign_{{ $campaign_id }}_{{ $Questionary->id }}-Ok").removeClass('hide');
                                                                });
                                                            });
                                                        </script>

                                                        <input type="submit" id="campaign_{{ $campaign_id }}_{{ $Questionary->id }}-Ok" class="new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;" value="NEXT" /> -->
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
                var redirect_url = '{{ url('/question/constraint/answer/submit') }}';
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
                        $("#myModal").modal("show");
                    } else {
                        var redirect_url = '{{ url('/question/constraint/answer/submit') }}';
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





@endsection

@extends('frontend.layouts.VisitorSurveyApp')
@section('title', 'Survey Question')
@section('content')


    <!-- Page Content -->
    <style type="text/css">
        input[type=radio]:checked + label {
            color: #CE367F;
            font-style: normal;
        }
        /*
        ------------------------
        questionAnswerStoreWrap
        ------------------------ 
        */
        .questionAnswerStoreWrap{
            padding-left:15px !important;
            padding-right:15px !important;
        }

        @media(max-width:767px){
            .bannerWrap .bannerInner .bannerContent {
                padding: 40px 0;
            }
            .imgSelectQuestion .imgSelectItem img {
                height: 60px;
            }
        }
        @media(max-width:575px){
            .servey__audio__btn button {
                padding: 10px 10px !important;
                font-size: 14px !important;
                margin-bottom:5px !important;
            }
            html.auto-scroll .question-row {
                padding: 60px 15px 30px !important;
            }
        }

        /*--------Audio Btn-----*/
        .servey__audio__btn button {
            background: #CE367F;
            padding: 10px 20px;
            font-size: 16px;
            line-height: 1;
            color: #ffff;
            border: 0;
            border-radius: 5px;
        }
        .record__submit {
            background: #ffc107;
            padding: 12px 30px;
            font-size: 16px;
            line-height: 1;
            color: #ffff;
            border: 0;
            border-radius: 5px;
        }

        
        /* circle timer animation */

        #countdown {
            position: absolute;
            bottom: 0;
            right: 0;
            height: 40px;
            width: 40px;
            text-align: center;
        }

        #countdown-number {
            color: #333;
            display: inline-block;
            line-height: 40px;
        }

        svg {
            position: absolute;
            top: 0;
            right: 0;
            width: 40px;
            height: 40px;
            transform: rotateY(-180deg) rotateZ(-90deg);
        }

        svg circle {
            stroke-dasharray: 113px;
            stroke-dashoffset: 0px;
            stroke-linecap: round;
            stroke-width: 2px;
            stroke: #333;
            fill: none;
            animation: countdown 10s linear infinite forwards;
        }

        @keyframes countdown {
            from {
                stroke-dashoffset: 0px;
            }
            to {
                stroke-dashoffset: 113px;
            }
        }
        .hideFlashDiv {
            opacity: 0;
            visibility: hidden;
            height: 0;
            padding: 0;
            margin: 0;
            transform-origin: center;
            position: absolute;
        }
    </style>

    <script type="text/javascript" src="{{ asset('frontend/scroll/jquery.min.js') }}"></script>
    <script src="{{asset('/frontend/js/bootstrap-3.3.7.min.js')}}"></script>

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

    <?php
    /* public function getNumber($number){
            return $number;
        }
    */
    ?>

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
                <div class="col-sm-12 col-12">
                    <article class="survey-page survey-page-white auto-scroll">
                        <form class="form-horizontal survey-form-data" role="form"
                              action="{{ \Auth::check() ? url('/question/answer/participate') : url('/question/answer/anonymous') }}"
                              method="POST" novalidate data-survey-page-form>

                            {{ csrf_field() }}

                            <input hidden name="campaign_id" value="{{ $campaign_id }}" type="text">
                            <input hidden name="campaign_title"
                                   value="{{ isset($survey_campaign_info['campaign_info']->campaign_name) ? $survey_campaign_info['campaign_info']->campaign_name : '' }}"
                                   type="text">
                            <input hidden id="survey_user_type" name="survey_user_type"
                                   value="{{ \Auth::check() ? 'participate' : 'anonymous' }}" type="text">
                            <input hidden name="disclose_name"
                                   value="{{ \Auth::check() && isset($_REQUEST['is_disclose']) && $_REQUEST['is_disclose'] == 1 ? 1 : 0 }}"
                                   type="text">

                            `
                            <div class="qutionBodyContent">
                                <div class="topSecSurv">
                                    @if (isset($survey_campaign_info['campaign_info']->id))
                                        <div class="sliderText">
                                            <h5>{{ $survey_campaign_info['campaign_info']->category_name }}
                                            </h5>
                                            <h3>{{ $survey_campaign_info['campaign_info']->campaign_title }} </h3>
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

                                @if (isset($survey_campaign_info['all_question']) && count($survey_campaign_info['all_question']) > 0)
                                    <div class="questions clearfix">
                                        @php
                                            $numOfQuestion = count($survey_campaign_info['all_question']);
                                            $is_matrix = 0; #Matrix Init
                                            $is_set = []; #Matrix Init
                                            $matrix_size_count = -1; #Matrix Init
                                        @endphp

                                        @foreach ($survey_campaign_info['all_question'] as $key => $Questionary)
                                            @php

                                                $serial_new = $key+1;

                                                $serial = $survey_campaign_info['campaign_info']->language === 'bn' ? en2bnNumber($serial_new) : $serial_new;
                                                    if ($Questionary->answer_type != 'matrix') {
                                                        $is_matrix = 0;
                                                    }
                                                    #Matrix ReInit
                                                    else {
                                                        if (!empty($Questionary->matrix_question_set) && !in_array($Questionary->matrix_question_set, $is_set)) {
                                                            $is_set = [];
                                                            $matrix_size_count = -1;
                                                        }
                                                    }
                                            @endphp

                                            <input type="hidden" name="answer_question_id[]"
                                                   value="{{ $Questionary->id }}">
                                            <input type="hidden" name="question_answer_title[]"
                                                   value="{{ $Questionary->question_title }}">
                                            <input type="hidden" name="question_answer_type[]"
                                                   value="{{ $Questionary->question_type }}">
                                            <input type="hidden" name="question_option_answer_type[]"
                                                   value="{{ $Questionary->answer_type }}">
                                            <input type="hidden" name="question_points[]"
                                                   value="{{ $Questionary->question_points }}">


                                            @if ($Questionary->question_type == 'multi')
                                                {{-- Multi QUestion Block --}}

                                                {{-- <div class="question-click-shield" tabindex="-1"></div> --}}
                                                <div class="question-row clearfix overlay" tabindex="-1">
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
                                                                    {{ $key+1 }}
                                                                    / {{ $numOfQuestion }}</p>
                                                                <legend class="question-legend">
                                                                    <h4 id="question-title-1046553673"
                                                                        class="question-title-container"><span
                                                                                class="required-asterisk notranslate">*</span><span
                                                                                class="question-number notranslate">{{ $serial }}
                                                                            <span class="question-dot">. </span></span><span
                                                                                class="user-generated notranslate">
                                                                            {{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                </legend>


                                                                <div class="question-body clearfix notranslate ">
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
                                                                                                class="checkbox-button-input "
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
                                                    <script>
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
                                                    </button>
                                                </div>


                                            @elseif($Questionary->question_type=="single") {{-- Signle QUestion Block --}}
                                            @if ($Questionary->answer_type == 'rating')
                                                {{-- Rating Type QUestion --}}
                                                <div class="question-row clearfix" tabindex="-1">
                                                    <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field"
                                                         data-question-type="single_choice_vertical_two_col"
                                                         data-rq-question-type="single_choice_vertical_two_col"
                                                         class="question-container">
                                                        <div class=" question-fieldset question-legend">

                                                            <p class="quenstionCountdown">
                                                                {{ $key+1 }} /
                                                                {{ $numOfQuestion }}</p>
                                                            <h4 class="question-title-container"><span
                                                                        class="required-asterisk notranslate">*</span><span
                                                                        class="question-number notranslate">&nbsp;{{ $serial }}
                                                                    <span
                                                                            class="question-dot">.</span></span><span
                                                                        class="user-generated notranslate">{{ $Questionary->question_title }}</span>
                                                            </h4>
                                                        </div>
                                                        <div class="likelyQuestion">
                                                            <div class="likelyQuestionInner">
                                                                <h6 class="likelyPara">
                                                                    <span>{{ $survey_campaign_info['campaign_info']->language === 'bn' ? 'পছন্দ না' : 'NOT AT ALL LIKELY' }}</span>
                                                                    <span>{{ $survey_campaign_info['campaign_info']->language === 'bn' ? 'খুব পছন্দ' : 'EXTREMELY LIKELY' }}</span>
                                                                </h6>
                                                                <div class="likelyWrap">
                                                                    <div class="likeItem">

                                                                        @for ($i = 11; $i >= 1; $i--)
                                                                        {{--@for ($i = 1; $i <= 11; $i++)--}}
                                                                            @php
                                                                                $options = 'question_option_' . $i;
                                                                            @endphp
                                                                            @if (isset($Questionary->$options) && !empty($Questionary->$options))
                                                                                <input type="radio"
                                                                                       name="question_{{ $Questionary->id }}[]"
                                                                                       value="{{ $Questionary->$options }}_{{ $i }}"
                                                                                       id="question_{{ $Questionary->id }}_{{ $i }}">
                                                                                <label
                                                                                        for="question_{{ $Questionary->id }}_{{ $i }}">{{ $survey_campaign_info['campaign_info']->language === 'bn' ? en2bnNumber($i) : $i }}</label>
                                                                            @endif
                                                                        @endfor

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <script>
                                                        $(document).ready(function () {
                                                            $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field input[type=radio]")
                                                                .on("click", function () {
                                                                    $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field_ok")
                                                                        .removeClass('hide');
                                                                });
                                                        });
                                                    </script>
                                                    <button
                                                            id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field_ok"
                                                            class="new-button ok-button user-generated notranslate hide">
                                                        OK
                                                    </button>
                                                </div>
                                            @elseif ($Questionary->answer_type=="matrix") {{-- Natrix Type QUestion --}}
                                            @if ($is_matrix == 0 && count($is_set) == 0)
                                                @php
                                                    $is_set[] = $Questionary->matrix_question_set; #Matrix Init
                                                    $matrix_size_count = \App\Model\QuestionAnswer::getMatrixSize($survey_campaign_info['campaign_info']->id, $Questionary->matrix_question_set);
                                                @endphp
                                                {{--<div class="question-click-shield" tabindex="-1" ></div>--}}
                                                <div class="question-row clearfix overlay" tabindex="-1">
                                                    <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field"
                                                         data-question-type="multiple_choice_vertical_two_col"
                                                         data-rq-question-type="multiple_choice_vertical_two_col"
                                                         class="question-container">
                                                        <div id="question-{{ $campaign_id }}_{{ $Questionary->question_position }}"
                                                             data-qnumber="{{ $Questionary->question_position }}"
                                                             data-qdispnumber="{{ $Questionary->question_position }}"
                                                             data-question-id="{{ $Questionary->question_position }}"
                                                             class=" question-multiple-choice qn question vertical_two_col">
                                                            <h3 class="screenreader-only">Question Title</h3>
                                                            <fieldset class=" question-fieldset">

                                                                <p class="quenstionCountdown">
                                                                    {{ $key+1 }} /
                                                                    {{ $numOfQuestion }}</p>
                                                                <legend class="question-legend">
                                                                    <h4 class="question-title-container">
                                                                                <span
                                                                                        class="required-asterisk notranslate">*</span><span
                                                                                class="question-number notranslate">{{ $serial }}
                                                                            <span
                                                                                    class="question-dot">.
                                                                                    </span></span><span
                                                                                class="user-generated notranslate">{{ isset($Questionary->question_title) && !empty($Questionary->matrix_set_title) ? $Questionary->matrix_set_title : $Questionary->question_title }}</span>
                                                                    </h4>
                                                                </legend>

                                                                <div class="matrixTableWrap">
                                                                    <div class="matrixTableInner">
                                                                        <div class="table-responsive">
                                                                            <table
                                                                                    class="matrixTable table table-striped table-hover">

                                                                                <tr>
                                                                                    <th>&nbsp;</th>
                                                                                    @for ($i = 1; $i <= 11; $i++)
                                                                                        @php
                                                                                            $options = 'question_option_' . $i;

                                                                                        @endphp
                                                                                        @if (isset($Questionary->$options)
                                                                                        &&
                                                                                        !empty($Questionary->$options))
                                                                                            <th>{{ $Questionary->$options }}</th> @endif
                                                                                    @endfor
                                                                                </tr>
                                                                                @endif
                                                                                <tr>
                                                                                    <td>
                                                                                        <p>{{ $Questionary->question_title }}</p>
                                                                                    </td>


                                                                                    @for ($i = 1; $i <= 11; $i++)
                                                                                        @php
                                                                                            $options = 'question_option_' . $i;

                                                                                        @endphp
                                                                                        @if (isset($Questionary->$options) &&
                                                                                        !empty($Questionary->$options))
                                                                                            <td>
                                                                                                <div class="answer-option-cell">
                                                                                                    <div data-sm-checkbox=""
                                                                                                         class="checkbox-button-container ">
                                                                                                        <input name="question_{{ $Questionary->id }}[]"
                                                                                                               value="{{ $Questionary->$options }}_{{ $i }}"
                                                                                                               id="question_{{ $Questionary->id }}_{{ $i }}"
                                                                                                               type="radio"
                                                                                                               class="checkbox-button-input "><label
                                                                                                                class="answer-label checkbox-button-label no-touch
                                                            touch-sensitive clearfix"
                                                                                                                for="question_{{ $Questionary->id }}_{{ $i }}"></label>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </td> @endif
                                                                                    @endfor
                                                                                </tr>
                                                                                @if ($is_matrix + 1 == $matrix_size_count)
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>


                                                            </fieldset>
                                                        </div>
                                                    </div>

                                                    <script>
                                                        $(document).ready(function () {
                                                            $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field input[type=radio]")
                                                                .on("click", function () {
                                                                    $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field_Ok")
                                                                        .removeClass('hide');
                                                                });
                                                        });
                                                    </script>

                                                    <button id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field_Ok"
                                                            class="new-button ok-button user-generated notranslate hide">
                                                        OK
                                                    </button>
                                                </div>

                                            @endif
                                            @php
                                                $is_matrix++; #Matrix Counter
                                            @endphp


                                            @elseif ($Questionary->answer_type=="dropdown") {{-- Dropdown Type QUestion --}}
                                            {{-- <div class="question-click-shield" tabindex="-1"></div> --}}
                                            <div class="question-row clearfix overlay" tabindex="-1">
                                                <div data-question-type="multiple_choice_vertical_two_col"
                                                     data-rq-question-type="multiple_choice_vertical_two_col"
                                                     class="question-container">
                                                    <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}"
                                                         data-qnumber="{{ $Questionary->question_position }}"
                                                         data-qdispnumber="5"
                                                         data-question-id="{{ $Questionary->question_position }}"
                                                         class=" question-multiple-choice qn question vertical_two_col">
                                                        <h3 class="screenreader-only">Question Title</h3>
                                                        <fieldset class=" question-fieldset">

                                                            <p class="quenstionCountdown">{{ $key+1 }}
                                                                / {{ $numOfQuestion }}</p>
                                                            <legend class="question-legend">
                                                                <h4 class="question-title-container">
                                                                    <span class="required-asterisk notranslate">*</span><span
                                                                            class="question-number notranslate">{{ $serial }}
                                                                        <span
                                                                                class="question-dot">. </span></span><span
                                                                            class="user-generated notranslate">{{ $Questionary->question_title }}</span>
                                                                </h4>
                                                            </legend>
                                                            <div class="question-body clearfix notranslate ">
                                                                <div class="answer-option-colanswer-option-col-2">
                                                                    <div class="dropdownSelector">
                                                                        <select class="form-control"
                                                                                name="question_{{ $Questionary->id }}[]">
                                                                            <option value="0">Select An Answer</option>
                                                                            @for ($i = 1; $i <= 11; $i++)
                                                                                @php
                                                                                    $options = 'question_option_' . $i;

                                                                                @endphp
                                                                                @if (isset($Questionary->$options) &&
                                                                                !empty($Questionary->$options))
                                                                                    <option
                                                                                            value="{{ $Questionary->$options }}_{{ $i }}">{{ $Questionary->$options }}</option> @endif
                                                                            @endfor
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </fieldset>
                                                    </div>
                                                </div>

                                                <script>
                                                    $(document).ready(function () {
                                                        $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }} select").on("change",
                                                            function () {
                                                                $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_OK")
                                                                    .removeClass('hide');
                                                            });
                                                    });
                                                </script>

                                                <button id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_OK"
                                                        class="new-button ok-button user-generated notranslate hide">
                                                    OK
                                                </button>
                                            </div>

                                            @elseif ($Questionary->answer_type=="text") {{-- TextType QUestion --}}

                                            <div class="question-row clearfix overlay" tabindex="-1">
                                                <div data-question-type="open_ended_essay"
                                                     data-rq-question-type="open_ended" class="question-container">
                                                    <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}"
                                                         data-qnumber="{{ $Questionary->question_position }}"
                                                         data-qdispnumber="{{ $Questionary->question_position }}"
                                                         data-question-id="617913912"
                                                         class=" question-essay qn question essay">
                                                        <h3 class="screenreader-only">Question Title</h3>
                                                        <div class=" question-fieldset question-legend">

                                                            <p class="quenstionCountdown">{{ $key+1 }}
                                                                / {{ $numOfQuestion }}</p>
                                                            <h4 id="question-title-617913912"
                                                                class="question-title-container"><span
                                                                        class="required-asterisk notranslate">*</span><span
                                                                        class="question-number notranslate">{{ $serial }}
                                                                    <span
                                                                            class="question-dot">.</span></span><span
                                                                        class="user-generated notranslate">{{ $Questionary->question_title }}</span>
                                                            </h4>
                                                            <div class="question-body clearfix notranslate ">
                                                                <div class="textarea-container"><textarea
                                                                            aria-labelledby="question-title-617913912"
                                                                            class="form-control"
                                                                            id="question_{{ $campaign_id }}_{{ $Questionary->question_position }}"
                                                                            aria-required="true"
                                                                            name="question_{{ $Questionary->id }}[]"
                                                                            class="textarea"
                                                                            spellcheck="true" rows="3" cols="50"
                                                                            data-sm-textarea></textarea></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <script>
                                                    $(document).ready(function () {
                                                        $("#question_{{ $campaign_id }}_{{ $Questionary->question_position }}").on('input propertychange paste', function () {
                                                            $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-ok")
                                                                .removeClass('hide');
                                                        });
                                                    });
                                                </script>
                                                <button id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-ok"
                                                        class="new-button ok-button user-generated notranslate hide"
                                                        type="submit">
                                                    OK
                                                </button>
                                            </div>
                                            @elseif ($Questionary->answer_type=="image") {{-- image Type QUestion --}}
                                            {{--<div class="question-click-shield" tabindex="-1"></div>--}}
                                            <div class="question-row clearfix overlay" tabindex="-1">
                                                <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question_field"
                                                     data-question-type="single_choice_vertical_two_col"
                                                     data-rq-question-type="single_choice_vertical_two_col"
                                                     class="question-container">
                                                    <div data-qnumber="{{$Questionary->question_position}}"
                                                         data-qdispnumber="{{ $Questionary->question_position }}"
                                                         data-question-id="{{ $Questionary->question_position }}"
                                                         class="question-single-choice-radio qn question vertical_two_col">
                                                        <h3 class="screenreader-only">Question Title</h3>
                                                        <fieldset class="question-fieldset" data-radio-button-group="">

                                                            <p class="quenstionCountdown">{{ $key+1 }}
                                                                / {{ $numOfQuestion }}</p>
                                                            <legend class="question-legend">
                                                                <h4 class="question-title-container">
                                                                    <span class="required-asterisk notranslate">*</span><span
                                                                            class="question-number notranslate">{{ $serial }}
                                                                        <span
                                                                                class="question-dot">.</span></span><span
                                                                            class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                </h4>
                                                            </legend>
                                                            <div class="question-body clearfix notranslate">
                                                                <div class="answer-option-colanswer-option-col-2">
                                                                    <div class="imgSelectQuestion">
                                                                        @for ($i = 1; $i <= 11; $i++)
                                                                            @php
                                                                                $options = 'question_option_' . $i;
                                                                                $options_image = 'question_option_' . $i . '_image';

                                                                            @endphp
                                                                            @if (isset($Questionary->$options) && !empty($Questionary->$options)
                                                                            && isset($Questionary->$options_image) && !empty($Questionary->$options_image))
                                                                                {{--<div class="imgSelectItem">
                                                                                    --}}{{--<input type="radio"
                                                                                           name="question_{{ $Questionary->id }}[]"
                                                                                           value="{{ $Questionary->$options }}_{{ $i }}"
                                                                                           id="question_{{ $Questionary->id }}_{{ $i }}">
                                                                                    <label for="question_{{ $Questionary->id }}_{{ $i }}">
                                                                                        <img
                                                                                                src="{{ $Questionary->$options_image }}"
                                                                                                alt="{{ $Questionary->$options }}"
                                                                                                class="img-fluid">
                                                                                    </label>--}}{{--
                                                                                    <input
                                                                                            name="question_{{ $Questionary->id }}[]"
                                                                                            value="{{ $Questionary->$options }}_{{ $i }}"
                                                                                            id="question_{{ $Questionary->id }}_{{ $i }}"
                                                                                            aria-labelledby="question_{{ $Questionary->id }}_label"
                                                                                            type="radio"
                                                                                            role="radio"
                                                                                            class="radio-button-input "
                                                                                            aria-checked="{}"/><label
                                                                                            data-sm-radio-button-label
                                                                                            class="answer-label radio-button-label no-touch touch-sensitive clearfix"
                                                                                            for="question_{{ $Questionary->id }}_{{ $i }}"><span
                                                                                                class="radio-button-label-text question-body-font-theme user-generated">{{ $Questionary->$options }}</span></label>
                                                                                </div>--}}
                                                                                <div class="imgSelectItem">
                                                                                    <div data-sm-radio-button
                                                                                         class="radio-button-container "
                                                                                         aria-labelledby="question-title-617913915">
                                                                                        <input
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
                                                                                            <img
                                                                                                    src="{{ $Questionary->$options_image }}"
                                                                                                    alt="{{ $Questionary->$options }}"
                                                                                                    class="img-fluid">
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
                                                {{--<script>--}}
                                                    {{--$(document).ready(function() {--}}
                                                        {{--$("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question_field img").on(--}}
                                                            {{--"click",--}}
                                                            {{--function() {--}}
                                                                {{--$("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-Ok")--}}
                                                                    {{--.removeClass('hide');--}}
                                                            {{--});--}}
                                                    {{--});--}}
                                                {{--</script>--}}
                                                <button id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-Ok"
                                                        class="new-button ok-button user-generated notranslate hide">
                                                    OK
                                                </button>
                                            </div>


                                            @elseif ($Questionary->answer_type=="emoji") {{-- emoji Type QUestion --}}
                                            {{--<div class="question-click-shield" tabindex="-1"></div>--}}
                                            <div class="question-row clearfix overlay" tabindex="-1">
                                                <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question_field"
                                                     data-question-type="single_choice_vertical_two_col"
                                                     data-rq-question-type="single_choice_vertical_two_col"
                                                     class="question-container">
                                                    <div data-qnumber="{{$Questionary->question_position}}"
                                                         data-qdispnumber="{{ $Questionary->question_position }}"
                                                         data-question-id="{{ $Questionary->question_position }}"
                                                         class="question-single-choice-radio qn question vertical_two_col">
                                                        <h3 class="screenreader-only">Question Title</h3>
                                                        <fieldset class="question-fieldset" data-radio-button-group="">

                                                            <p class="quenstionCountdown">{{ $key+1 }}
                                                                / {{ $numOfQuestion }}</p>
                                                            <legend class="question-legend">
                                                                <h4 class="question-title-container">
                                                                    <span class="required-asterisk notranslate">*</span><span
                                                                            class="question-number notranslate">{{ $serial }}
                                                                        <span
                                                                                class="question-dot">.</span></span><span
                                                                            class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                </h4>
                                                            </legend>
                                                            <div class="question-body clearfix notranslate">
                                                                <div class="answer-option-colanswer-option-col-2">
                                                                    <div class="imgSelectQuestion">
                                                                        @for ($i = 1; $i <= 11; $i++)
                                                                            @php
                                                                                $options = 'question_option_' . $i;
                                                                                $options_image = 'question_option_' . $i . '_image';

                                                                            @endphp
                                                                            @if (isset($Questionary->$options) && !empty($Questionary->$options))
                                                                                {{--<div class="imgSelectItem">
                                                                                    --}}{{--<input type="radio"
                                                                                           name="question_{{ $Questionary->id }}[]"
                                                                                           value="{{ $Questionary->$options }}_{{ $i }}"
                                                                                           id="question_{{ $Questionary->id }}_{{ $i }}">
                                                                                    <label for="question_{{ $Questionary->id }}_{{ $i }}">
                                                                                        <img
                                                                                                src="{{ $Questionary->$options_image }}"
                                                                                                alt="{{ $Questionary->$options }}"
                                                                                                class="img-fluid">
                                                                                    </label>--}}{{--
                                                                                    <input
                                                                                            name="question_{{ $Questionary->id }}[]"
                                                                                            value="{{ $Questionary->$options }}_{{ $i }}"
                                                                                            id="question_{{ $Questionary->id }}_{{ $i }}"
                                                                                            aria-labelledby="question_{{ $Questionary->id }}_label"
                                                                                            type="radio"
                                                                                            role="radio"
                                                                                            class="radio-button-input "
                                                                                            aria-checked="{}"/><label
                                                                                            data-sm-radio-button-label
                                                                                            class="answer-label radio-button-label no-touch touch-sensitive clearfix"
                                                                                            for="question_{{ $Questionary->id }}_{{ $i }}"><span
                                                                                                class="radio-button-label-text question-body-font-theme user-generated">{{ $Questionary->$options }}</span></label>
                                                                                </div>--}}
                                                                                <div class="imgSelectItem">
                                                                                    <div data-sm-radio-button
                                                                                         class="radio-button-container "
                                                                                         aria-labelledby="question-title-617913915">
                                                                                        <input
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
                                                {{--<script>--}}
                                                {{--$(document).ready(function() {--}}
                                                {{--$("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question_field img").on(--}}
                                                {{--"click",--}}
                                                {{--function() {--}}
                                                {{--$("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-Ok")--}}
                                                {{--.removeClass('hide');--}}
                                                {{--});--}}
                                                {{--});--}}
                                                {{--</script>--}}
                                                <button id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-Ok"
                                                        class="new-button ok-button user-generated notranslate hide">
                                                    OK
                                                </button>
                                            </div>

                                            @elseif ($Questionary->answer_type=="flash_image") {{-- flash_image Type QUestion --}}
                                            {{--<div id="flash_div_{{ $campaign_id }}_{{ $Questionary->question_position }}">--}}
                                                <div id="flash_div_{{ $campaign_id }}_{{ $Questionary->question_position }}" class="question-row clearfix overlay flash_container_{{ $campaign_id }}_{{ $Questionary->question_position }}" tabindex="-1">

                                                    <div class="flash_div_{{ $campaign_id }}_{{ $Questionary->question_position }}"
                                                         tabindex="-1" id="flashImgWrap">
                                                        <div data-question-type="single_choice_vertical_two_col"
                                                             data-rq-question-type="single_choice_vertical_two_col"
                                                             class="question-container">
                                                            <div data-qnumber="5" data-qdispnumber="5"
                                                                 data-question-id="617913915"
                                                                 class=" question-single-choice-radio qn question vertical_two_col">
                                                                <h3 class="screenreader-only">Question Title</h3>
                                                                <fieldset class=" question-fieldset"
                                                                          data-radio-button-group="">
                                                                    <p class="quenstionCountdown">{{ $key+1 }}
                                                                        / {{ $numOfQuestion }}</p>
                                                                    <legend class="question-legend">
                                                                        <h4 class="question-title-container">
                                                                            <span class="required-asterisk notranslate">*</span><span
                                                                                    class="question-number notranslate">10<span
                                                                                        class="question-dot">.</span></span><span
                                                                                    class="user-generated notranslate">&nbsp;এর মধ্যে থেকে কোন ডিজইনফেক্টেন্ট স্প্রে ব্রান্ডটি আপনি সবচেয়ে বেশি পছন্দ করেন?</span>
                                                                        </h4>
                                                                    </legend>
                                                                    <div class="question-body clearfix notranslate ">
                                                                        <div class="answer-option-colanswer-option-col-2">
                                                                            <div class="flashImgWrap">
                                                                                <div class="flashImgInner">
                                                                                    <div class="flashImg">

                                                                                        @if (!empty($Questionary->question_image))
                                                                                            <img src="{{ $Questionary->question_image }}"
                                                                                                 alt="{{ $Questionary->question_title }}"
                                                                                                 class="img-fluid">
                                                                                        @else
                                                                                            {{ $Questionary->question_title }}
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                                <div id="countdown">
                                                                                    <div id="countdown-number"></div>
                                                                                    <svg>
                                                                                        <circle r="18" cx="20"
                                                                                                cy="20"></circle>
                                                                                    </svg>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </fieldset>
                                                            </div>
                                                        </div>
                                                        <button id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-Ok"
                                                                class="new-button ok-button user-generated notranslate hide">
                                                            OK
                                                        </button>
                                                    </div>

                                                </div>
                                            {{--</div>--}}



                                            <script>
                                                $(document).ready(function () {
                                                    $(window).on('scroll', function () {

                                                        if (!$('#flashImgWrap').hasClass("overlay")) {
                                                            $('#countdown').html(`<div id="countdown-number"></div>
                                                                <svg>
                                                                    <circle r="18" cx="20" cy="20"></circle>
                                                                </svg>`);
                                                            $('#countdown').show();
                                                            $('#countdown-number').show();
                                                            var countdownNumberEl = document.getElementById('countdown-number');
                                                            var countdown = 10;

                                                            countdownNumberEl.textContent = countdown;

                                                            var downloadTime = setInterval(function () {

                                                                console.log('>>' + countdown);
                                                                if (countdown == 1) {
                                                                    console.log('Time Up');
                                                                    countdownNumberEl.textContent = 0;
                                                                    $('#countdown').hide('');
                                                                    $('#countdown').html('');
                                                                    $('#countdown-number').html('0');
                                                                   // $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-Ok").removeClass('hide');
                                                                    $("#flash_div_{{ $campaign_id }}_{{ $Questionary->question_position }}").addClass("hideFlashDiv");
                                                                    clearInterval(downloadTime);
                                                                } else {
                                                                    countdown = --countdown <= 0 ? 10 : countdown;
                                                                    countdownNumberEl.textContent = countdown;
                                                                }


                                                            }, 1000);

                                                        } else {

                                                            $('#countdown').hide('');
                                                            $('#countdown').html('');
                                                            $('#countdown-number').html('0');


                                                        }


                                                    });

                                                    $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}-Ok").on("click", function () {
                                                        console.log('hide flaseh');
                                                        //$(".flash_div_{{ $campaign_id }}_{{ $Questionary->question_position }}").css("display", "none");
                                                        //$(".flash_container_{{ $campaign_id }}_{{ $Questionary->question_position }}").html('');
                                                    $("#flash_div_{{ $campaign_id }}_{{ $Questionary->question_position }}").addClass("hideFlashDiv");

                                                    });
                                                });

                                            </script>



                                            @elseif ($Questionary->answer_type=="slider") {{-- slider Type QUestion --}}

                                            <div class="question-row clearfix overlay" tabindex="-1">
                                                <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}"
                                                     data-question-type="single_choice_vertical_two_col"
                                                     data-rq-question-type="single_choice_vertical_two_col"
                                                     class="question-container">
                                                    <div data-qnumber="{{ $Questionary->question_position }}"
                                                         data-qdispnumber="{{ $Questionary->question_position }}"
                                                         data-question-id="617913915"
                                                         class=" question-single-choice-radio qn question vertical_two_col">
                                                        <h3 class="screenreader-only">Question Title</h3>
                                                        <fieldset class=" question-fieldset" data-radio-button-group="">

                                                            <p class="quenstionCountdown">{{ $key+1 }}
                                                                / {{ $numOfQuestion }}</p>
                                                            <legend class="question-legend">
                                                                <h4 class="question-title-container">
                                                                    <span class="required-asterisk notranslate">*</span><span
                                                                            class="question-number notranslate">{{ $serial }}
                                                                        <span
                                                                                class="question-dot">.</span></span><span
                                                                            class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                </h4>
                                                            </legend>
                                                            <div class="question-body clearfix notranslate ">
                                                                <div class="answer-option-colanswer-option-col-2">
                                                                    <div class="rangeSelect">
                                                                        @php
                                                                            #MaxRangeCalculate
                                                                            $max_range = 0;
                                                                        @endphp
                                                                        @for ($i = 1; $i <= 11; $i++)
                                                                            @php
                                                                                $options = 'question_option_' . $i;
                                                                            @endphp
                                                                            @if (isset($Questionary->$options) &&
                                                                            !empty($Questionary->$options)) @php
                                                                                $max_range++;
                                                                            @endphp @endif
                                                                        @endfor

                                                                        <div class="slideContainer">
                                                                            <div class="rangeInner">
                                                                                <h6 class="range d-flex justify-content-between">
                                                                                    <span>1</span>
                                                                                    <span>{{ $max_range }}</span>
                                                                                </h6>
                                                                                <input type="range" min="1"
                                                                                       max="{{ $max_range }}"
                                                                                       value="{{ $max_range > 1 ? ceil($max_range / 2) : $max_range }}"
                                                                                       class="slider"
                                                                                       id="myRange_{{ $Questionary->question_position }}">

                                                                                <input name="question_{{ $Questionary->id }}[]"
                                                                                       value=""
                                                                                       id="question_range_{{ $Questionary->question_position }}"
                                                                                       value=""
                                                                                       type="hidden"
                                                                                       class="checkbox-button-input ">

                                                                            </div>
                                                                            <p class="rangeValue"><span
                                                                                        id="demo_{{ $Questionary->question_position }}"></span>
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </fieldset>
                                                    </div>
                                                </div>
                                                <button id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_range_ok"
                                                        class="new-button ok-button user-generated notranslate hide">
                                                    OK
                                                </button>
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
                                            @elseif ($Questionary->answer_type=="audio") {{-- audio Type QUestion --}}
                                            {{-- <div class="question-click-shield" tabindex="-1"></div> --}}
                                            <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}"
                                                 class="question-row clearfix overlay" tabindex="-1">
                                                <div data-question-type="single_choice_vertical_two_col"
                                                     data-rq-question-type="single_choice_vertical_two_col"
                                                     class="question-container">
                                                    <div data-qnumber="{{ $Questionary->question_position }}"
                                                         data-qdispnumber="{{ $Questionary->question_position }}"
                                                         data-question-id="617913915"
                                                         class=" question-single-choice-radio qn question vertical_two_col">
                                                        <h3 class="screenreader-only">Question Title</h3>
                                                        <fieldset class=" question-fieldset" data-radio-button-group="">
                                                            <p class="quenstionCountdown">{{ $key+1 }}
                                                                / {{ $numOfQuestion }}</p>
                                                            <legend class="question-legend">
                                                                <h4 class="question-title-container">
                                                                    <span class="required-asterisk notranslate">*</span><span
                                                                            class="question-number notranslate">{{ $serial }}
                                                                        <span
                                                                                class="question-dot">.</span></span><span
                                                                            class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                </h4>
                                                            </legend>
                                                            <div class="question-body clearfix notranslate ">
                                                                <div class="answer-option-colanswer-option-col-2">
                                                                    <div class="recordedAudioWrap">
                                                                        <div class="recordedInner">
                                                                            <div class="recordAudio">
                                                                                {{-- <audio controls>
                                                                                    <source src="https://www.w3schools.com/html/horse.ogg"
                                                                                            type="audio/ogg">
                                                                                    <source src="https://www.w3schools.com/html/horse.mp3"
                                                                                            type="audio/mpeg">
                                                                                    Your browser does not support the
                                                                                    audio element.
                                                                                </audio> --}}
                                                                                <input name="question_{{ $Questionary->id }}[]"
                                                                                       value=""
                                                                                       id="question_{{ $Questionary->id }}"
                                                                                       value=""
                                                                                       type="hidden"
                                                                                       class="">
                                                                                       <div class='servey__audio__btn'>
                                                                                            <button type="button" onclick="startRecording{{$Questionary->id}}()" id="startRecording_{{$Questionary->id}}">Start Recording</button>
                                                                                            <button type="button" onclick="stopRecording{{$Questionary->id}}()" id="stopRecording_{{$Questionary->id}}" disabled>Stop Recording</button>
                                                                                            <button type="button" onclick="listenRecording{{$Questionary->id}}()" id="listenRecording_{{$Questionary->id}}" disabled>Listen to Recording</button>
                                                                                            <audio style='margin-top:20px' controls id="audioPlayer_{{$Questionary->id}}" style="display:none;"></audio>
                                                                                       </div>
                                                                            </div>
                                                                            {{-- <div class="recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }}">
                                                                                <button class="btn btn-primary record__submit"
                                                                                        type="button">
                                                                                    Record
                                                                                </button>
                                                                            </div> --}}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </fieldset>
                                                    </div>
                                                </div>

                                                
                                                <script>
                                                    let mediaRecorder{{$Questionary->id}};
                                                    let audioChunks{{$Questionary->id}} = [];
                                                    audioChunks{{$Questionary->id}}.length = 0;
                                                
                                                    async function startRecording{{$Questionary->id}}() {
                                                        try {
                                                            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                                                            mediaRecorder{{$Questionary->id}} = new MediaRecorder(stream);
                                                            mediaRecorder{{$Questionary->id}}.ondataavailable = event => {
                                                                // audioChunks{{$Questionary->id}}.push(event.data);

                                                                // audioChunks.splice(0, audioChunks.length);
                                                                // audioChunks.push(event.data);
                                                                audioChunks{{$Questionary->id}}[0] = event.data;
                                                            };
                                                
                                                            mediaRecorder{{$Questionary->id}}.onstop = async () => {
                                                                const audioBlob = new Blob(audioChunks{{$Questionary->id}}, { type: 'audio/wav' });
                                                                const formData = new FormData();
                                                                formData.append('audio', audioBlob, 'recorded_audio.wav');
                                                                formData.append('question', {{ $Questionary->id }});
                                                
                                                                try {
                                                                    const response = await $.ajax({
                                                                        url: '/save-audio',
                                                                        type: 'POST',
                                                                        headers: {
                                                                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                                                        },
                                                                        data: formData,
                                                                        processData: false,
                                                                        contentType: false
                                                                    });
                                                                    console.log(response.file_path);
                                                                    $('#question_' + {{ $Questionary->id }}).val(response.file_path);
                                                
                                                                } catch (error) {
                                                                    console.error('Error saving audio:', error);
                                                                }
                                                
                                                                const audioUrl = URL.createObjectURL(audioBlob);
                                                                const audioPlayer = document.getElementById('audioPlayer_{{$Questionary->id}}');
                                                                audioPlayer.src = audioUrl;
                                                                audioPlayer.style.display = 'block';
                                                                document.getElementById('listenRecording_{{$Questionary->id}}').disabled = false;

                                                                $("#recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }}_ok")
                                                                    .removeClass('hide');

                                                            };
                                                
                                                            mediaRecorder{{$Questionary->id}}.start();
                                                            document.getElementById('startRecording_{{$Questionary->id}}').disabled = true;
                                                            document.getElementById('stopRecording_{{$Questionary->id}}').disabled = false;
                                                
                                                        } catch (err) {
                                                            console.error('Error accessing microphone:', err);
                                                        }
                                                    }
                                                
                                                    function stopRecording{{$Questionary->id}}() {
                                                        mediaRecorder{{$Questionary->id}}.stop();
                                                        document.getElementById('startRecording_{{$Questionary->id}}').disabled = false;
                                                        document.getElementById('stopRecording_{{$Questionary->id}}').disabled = true;
                                                    }
                                                
                                                    function listenRecording{{$Questionary->id}}() {
                                                        const audioPlayer = document.getElementById('audioPlayer_{{$Questionary->id}}');
                                                        audioPlayer.play();
                                                    }
                                                </script>




                                                <script>
                                                    $(document).ready(function () {
                                                        $(".recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }} .btn").on("click",
                                                            function () {
                                                                $("#recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }}_ok")
                                                                    .removeClass('hide');
                                                            });
                                                    });
                                                </script>
                                                <button id="recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }}_ok"
                                                        class="new-button ok-button user-generated notranslate hide">
                                                    OK
                                                </button>
                                            </div>

                                            @else {{-- single mcq Type QUestion --}}
                                                {{-- <div class="question-click-shield" tabindex="-1"></div> --}}
                                                <div class="question-row clearfix overlay" tabindex="-1">
                                                    <div data-question-type="single_choice_vertical_two_col"
                                                        data-rq-question-type="single_choice_vertical_two_col"
                                                        class="question-container">
                                                        <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field"
                                                            data-qnumber="5"
                                                            data-qdispnumber="5" data-question-id="617913915"
                                                            class="question-single-choice-radio qn question vertical_two_col">
                                                            <h3 class="screenreader-only">Question Title</h3>
                                                            <fieldset class="question-fieldset" data-radio-button-group>

                                                                <p class="quenstionCountdown">{{ $key+1 }}
                                                                    / {{ $numOfQuestion }}</p>
                                                                <legend class="question-legend">
                                                                    <h4 id="question-title-617913915"
                                                                        class="question-title-container"><span
                                                                                class="required-asterisk notranslate">*</span><span
                                                                                class="question-number notranslate">{{ $serial }}
                                                                            <span class="question-dot">.</span></span><span
                                                                                class="user-generated notranslate">&nbsp;{{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                </legend>
                                                                <div class="question-body clearfix notranslate ">
                                                                    <div class="answer-option-colanswer-option-col-2">


                                                                        @for ($i = 1; $i <= 11; $i++)
                                                                            @php
                                                                                $options = 'question_option_' . $i;
                                                                            @endphp
                                                                            @if (isset($Questionary->$options) && !empty($Questionary->$options))
                                                                                <div class="answer-option-cell">
                                                                                    <div data-sm-radio-button
                                                                                        class="radio-button-container "
                                                                                        aria-labelledby="question-title-617913915">
                                                                                        <input
                                                                                                name="question_{{ $Questionary->id }}[]"
                                                                                                value="{{ $Questionary->$options }}_{{ $i }}"
                                                                                                id="question_{{ $Questionary->id }}_{{ $i }}"
                                                                                                aria-labelledby="question_{{ $Questionary->id }}_label"
                                                                                                type="radio"
                                                                                                role="radio"
                                                                                                class="radio-button-input "
                                                                                                aria-checked="{}"/><label
                                                                                                data-sm-radio-button-label
                                                                                                class="answer-label radio-button-label no-touch touch-sensitive clearfix"
                                                                                                for="question_{{ $Questionary->id }}_{{ $i }}"><span
                                                                                                    class="radio-button-label-text question-body-font-theme user-generated">{{ $Questionary->$options }}</span></label>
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
                                        @endif

                                    

                                        <!-- Default checked -->
                                       <div class='col-md-12'>
                                            @if (isset($survey_campaign_info['campaign_info']->id))
                                                <div class="question-row clearfix overlay questionDoneSection p-0"
                                                    tabindex="-1">
                                                    <div data-question-type="multiple_choice_vertical_two_col"
                                                        data-rq-question-type="multiple_choice_vertical_two_col"
                                                        class="question-container">
                                                        <!-- Default checked -->
                                                        <div class="survey-submit-actions clearfix"
                                                            style="margin-bottom: 164.5px;">
                                                            <div class="checkBoxWrap" style='margin:0 !important'>
                                                                <div class="checkboxHeader">
                                                                    <div class="checkboxItem">
                                                                        <input type="checkbox" id="agreeAll" checked="" required>
                                                                        <label for="agreeAll">
                                                                            Agree All
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                                <div class="checkboxBody">
                                                                    <div class="checkboxItem">
                                                                        <input type="checkbox" id="item11" checked=""
                                                                            name="permission_for_analysis">
                                                                        <label for="item11">
                                                                            I agree to the Privacy Policy and the
                                                                            Terms and
                                                                            Conditions
                                                                        </label>
                                                                    </div>
                                                                    <div class="checkboxItem">
                                                                        <input type="checkbox" id="item12" checked="">
                                                                        <label for="item12">
                                                                            I agree to the collection and sharing of
                                                                            data for
                                                                            research purpose
                                                                        </label>
                                                                    </div>
                                                                    <div class="checkboxItem">
                                                                        <input type="checkbox" id="item13" checked="">
                                                                        <label for="item13">
                                                                            I agree to the use of third party
                                                                            cookies for research
                                                                            purposes
                                                                        </label>
                                                                    </div>
                                                                    <br>
                                                                    <br>
                                                                    <div class="checkboxItem">
                                                                        @if (\Auth::check())
                                                                            <button type="submit"
                                                                                    class="btn small survey-page-button user-generated notranslate">
                                                                                DONE
                                                                            </button>
                                                                        @else
                                                                            <button type="button"
                                                                                    class="btn small done-button survey-page-button user-generated notranslate">
                                                                                DONE
                                                                            </button>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <br>
                                                            </div>
                                                        </div>


                                                    </div>
                                                </div>

                                            @endif
                                        </div>

                                        <input type="hidden" id="survey_data" name="survey_data"
                                               value="4FoTYerhlqpl9PSGmuD5IbEFSzB2G86C7XCJUaIshr_2F_2FswLj_2BjpXHY0c7AkDYj1gX_2Fj2KgCMtGJACE7_2BXx2tj8_2F1793GVu0DN47RDLgDu11D5fZjZ5_2FznP4MmWIBKWKU63SdbNYO4N_2BGTlgA72L_2B2KXe8ZONHFmYrd1unqIna5pSFvK6D_2FoBlN4C7VKo8Mjt_2BNgBx6WeMX0tDUyEas_2FPIhool1B_2BokEsSDnF2WjV5HPQf4VY8c0DJoXl_2FA4FoWp4ohKAhfruYkitZsPna_2FzBipnXWla4ZCONKLHQzl6EWxX3wtizSf5RXNEvXkXS8n3dn9YdyBhi_2BS_2FHI_2BNcBPb0OOiiSTAwLUJNwOwTyRIE2UmZfiDhTtJZ_2BoIUrLRzSjAy2xGHBX74OF_2FW57KHxIX9q0S1TocISQZg0HqR0jK1sdiSh1GNANN_2FQawLrYx9ds4D4p_2FboxiHuI9nptrftJAGoa_2FVD7_2Bwl3l8_2BOs7JHoSSazTWbYOcbRC_2F9sgOh15UhEIwLBwTBb8o_2FcuD2F1N47agvqDnGnuh_2Bm_2FLkxJTqmq94mWT_2BYqum_2FjS3PCzA9LTZ2d"/>
                                        <input type="hidden" data-response-quality id="response_quality_data"
                                               name="response_quality_data" value="{}"/>
                                        <input type="hidden" id="is_previous" name="is_previous" value="false"/>
                                        <input type="hidden" id="disable_survey_buttons_on_submit"
                                               name="disable_survey_buttons_on_submit" value=""/>

                        </form>
                    </article>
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
                                <button type="button"
                                        style="color: #ffffff;height: 40px;width: 200px;background-color: green;"
                                        class="btn SurveySignBtn " data-rebtn="sign-in"><b>Sign In</b></button>
                            </p>

                            <br>
                            <h5 style="text-align: center;">
                                <span style="font-size: 14px; display: block;">Don't have an account?</span><br>
                                <button type="button" data-rebtn="sign-up"
                                        style="background-color: #CE367F;color: #ffffff;height: 40px;width: 200px;"
                                        class="btn SurveySignBtn">Sign
                                    Up
                                </button>
                            </h5>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default close2" data-dismiss="modal">Close</button>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            @endsection

            @section('js')
            
                <script type="text/javascript">
                    $(document).ready(function () {


                        $('.close2').click(function () {
                            //Code to be executed when close is clicked
                            console.log('close');
                            var action_url = '{{ url('/question/answer/anonymous') }}';
                            var redirect_url = '{{ url('/') }}';
                            surveyFormSubmit(action_url, redirect_url);
                        });

                        // Ajax for our form
                        $('.done-button').on('click', function () {

                            var user_type = $('#survey_user_type').val();

                            var aggreeAll = $('#agreeAll').is(':checked');

                            console.log('aggreeAll',aggreeAll);

                            if(aggreeAll){
                                if (user_type == 'anonymous') {
                                    $("#myModal").modal("show");
                                } else {
                                    surveyFormSubmit(action_url, redirect_url);
                                }
                            }else{
                                alert("Please check agree all !!")
                            }



                            $('.SurveySignBtn').on('click', function () {
                                var redirect = $(this).data("rebtn");
                                var redirect_url = '';
                                if (redirect == 'sign-in')
                                    redirect_url = '{{ route('survey-login') }}';
                                else redirect_url = '{{ route('survey-otp') }}';

                                action_url = '{{ url('/question/answer/process') }}';
                                console.log('action_url',action_url);
                                $("#myModal").modal("hide");
                                surveyFormSubmit(action_url, redirect_url);

                            });

                        });

                        function surveyFormSubmit(action_url, redirect_url) {

                            console.log("submit");
                            console.log('action_url',action_url);

                            // formData.append('audio', audioBlob, 'recorded_audio.wav');

                            var formData = $('form.survey-form-data').serialize(); // form data as string

                            console.log(formData);


                            var formAction = action_url; // form handler url
                            var formMethod = $('form.survey-form-data').attr('method'); // GET, POST

                            $.ajaxSetup({
                                headers: {
                                    'X-XSRF-Token': $('meta[name="_token"]').attr('content')
                                }
                            });

                            $.ajax({
                                type: formMethod,
                                url: formAction,
                                data: formData,
                                cache: false,

                                beforeSend: function () {
                                    console.log('formData',formData);
                                },

                                success: function (data) {
                                    console.log(data);
                                    window.location.href = redirect_url;

                                },

                                error: function () {

                                }
                            });

                            return true;
                        }
                    });
                </script>
@endsection

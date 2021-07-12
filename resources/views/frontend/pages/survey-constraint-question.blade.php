@extends('frontend.layouts.VisitorSurveyApp')
@section('title', 'Survey Question')
@section('content')
    <!-- Page Content -->
    <style type="text/css">
        input[type=radio]:checked+label {

            color: #CE367F;

            font-style: normal;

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

    </style>

    <script type="text/javascript" src="{{ asset('frontend/scroll/jquery.min.js') }}"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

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
                <div class="col-sm-12 col-12">
                    <article class="survey-page survey-page-white auto-scroll">
                        <form class="form-horizontal " role="form"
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

                                @if (isset($survey_campaign_info['all_question']) && count($survey_campaign_info['all_question']) > 0)
                                    <div class="questions clearfix">
                                        @php
                                            $numOfQuestion = count($survey_campaign_info['all_question']);
                                        @endphp
                                        @foreach ($survey_campaign_info['all_question'] as $key => $Questionary)

                                            <input type="hidden" name="answer_question_id[]"
                                                value="{{ $Questionary->id }}">
                                            <input type="hidden" name="question_answer_title[]"
                                                value="{{ $Questionary->question_title }}">
                                            <input type="hidden" name="question_type[]"
                                                value="{{ $Questionary->question_type }}">
                                                <input type="hidden" name="question_answer_type[]"
                                                value="{{ $Questionary->answer_type }}">
                                            <input type="hidden" name="question_points[]"
                                                value="{{ $Questionary->question_points }}">


                                            @if ($Questionary->question_type == 'multi')

                                                <div class="question-click-shield" tabindex="-1"></div>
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
                                                                    {{ $Questionary->question_position }}
                                                                    / {{ $numOfQuestion }}</p>
                                                                <legend class="question-legend">
                                                                    <h4 id="question-title-1046553673"
                                                                        class="question-title-container"><span
                                                                            class="required-asterisk notranslate">*</span><span
                                                                            class="question-number notranslate">{{ $Questionary->question_position }}
                                                                            <span class="question-dot">. </span></span><span
                                                                            class="user-generated notranslate">
                                                                            {{ $Questionary->question_title }}</span>
                                                                    </h4>
                                                                </legend>


                                                                <div class="question-body clearfix notranslate ">
                                                                    <div class="answer-option answer-option-colanswer-option-col-2">

                                                                        @for ($i = 1; $i <= 11; $i++)
                                                                            @php
                                                                                $options = 'question_option_' . $i;
                                                                            @endphp
                                                                            @if (isset($Questionary->$options) &&
                                                                            !empty($Questionary->$options)) <div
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
                                                        <script>
                                                            $(function(){
                                                                var requiredCheckboxes = $('.answer-option :checkbox[required]');
                                                                requiredCheckboxes.change(function(){
                                                                    if(requiredCheckboxes.is(':checked')) {
                                                                        requiredCheckboxes.removeAttr('required');
                                                                    } else {
                                                                        requiredCheckboxes.attr('required', 'required');
                                                                    }
                                                                });
                                                            });
                                                        </script>

                                                    </div>
                                                    <button  class="user-generated notranslate" type="submit">
                                                        NEXT
                                                    </button>
                                                </div>


                                            @elseif($Questionary->question_type=="single")

                                                <div class="question-click-shield" tabindex="-1"></div>
                                                <div class="question-row clearfix overlay" tabindex="-1">
                                                    <div data-question-type="single_choice_vertical_two_col"
                                                        data-rq-question-type="single_choice_vertical_two_col"
                                                        class="question-container">
                                                        <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_question-field"
                                                            data-qnumber="5" data-qdispnumber="5"
                                                            data-question-id="617913915"
                                                            class="question-single-choice-radio qn question vertical_two_col">
                                                            <h3 class="screenreader-only">Question Title</h3>
                                                            <fieldset class="question-fieldset" data-radio-button-group>
                                                                <p class="quenstionCountdown">
                                                                    {{ $Questionary->question_position }} /
                                                                    {{ $numOfQuestion }}</p>
                                                                <legend class="question-legend">
                                                                    <h4 id="question-title-617913915"
                                                                        class="question-title-container"><span
                                                                            class="required-asterisk notranslate">*</span><span
                                                                            class="question-number notranslate">{{ $Questionary->question_position }}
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
                                                                            @if (isset($Questionary->$options) &&
                                                                            !empty($Questionary->$options)) <div
                                                                            class="answer-option-cell">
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
                                                                            aria-checked="{}" required /><label
                                                                            data-sm-radio-button-label
                                                                            class="answer-label radio-button-label
                                                                            no-touch touch-sensitive clearfix"
                                                                            for="question_{{ $Questionary->id }}_{{ $i }}"><span
                                                                            class="radio-button-label-text
                                                                            question-body-font-theme user-generated
                                                                            ">{{ $Questionary->$options }}</span></label>
                                                                            </div>
                                                                            </div>
                                                                            @endif
                                                                        @endfor
                                                                    </div>
                                                                </div>
                                                            </fieldset>
                                                        </div>
                                                    </div>

                                                    <input type="submit" class="new-button ok-button user-generated notranslate" style="display: inline-block !important; padding: 10px 30px;float:right;" value="NEXT" />
                                                </div>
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

                if(user_type=='anonymous'){
                    $("#myModal").modal("show");
                }else{
                    var redirect_url = '{{ url('/question/constraint/answer/submit') }}';
                    window.location.href = redirect_url;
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

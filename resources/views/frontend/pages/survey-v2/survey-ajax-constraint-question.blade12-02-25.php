<style>
        .multi-question-row-innr.active,
        .question-row-innr.active{
            box-shadow: 0px 10px 100px 0px rgb(0 0 0 / 0.2) !important;
            transition: all 0.5s !important;
            -ms-transition: all 0.5s !important;
            -webkit-transition: all 0.5s !important;
            background:#ffffff;
        }
        /* Slide-in animation */
        .multi-question-row-innr.slide-in,
        .question-row-innr.slide-in {
            animation: slideIn 0.5s ease backwards;
        }

        /* Slide-out animation */
        .multi-question-row-innr.slide-active,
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

</style>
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
                                            
                                            <div class="multi-question-row-innr  clearfix" tabindex="0">
                                                <div data-question-type="multiple_choice_vertical_two_col"
                                                        data-rq-question-type="multiple_choice_vertical_two_col"
                                                        class="question-container">
                                                    <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position*10 }}_question-field"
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
                                                                            class="question-number notranslate">Q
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
                                                    <!-- <script>
                                                        $(document).ready(function () {
                                                            $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position*10 }}_question-field input[type=checkbox]")
                                                                .on("click", function () {
                                                                    $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position*10 }}_question-field_Should_Be_Same_ID")
                                                                        .removeClass("hide");
                                                                });


                                                                // Event listener for the "OK" button click
                                                            $(document).on("click", "#campaign_{{ $campaign_id }}_{{ $Questionary->question_position*10 }}_question-field_Should_Be_Same_ID", function (event) {
                                                                event.preventDefault(); // Prevent default form submission
                                                                console.log("WWWW");
                                                                // Optionally, handle the AJAX submission of the form here, e.g.:
                                                                const actionUrl = $("#questionForm").attr("action");
                                                                const formData = $("#questionForm").serialize();

                                                                // AJAX request to load the next question or perform any other action
                                                                $.ajax({
                                                                    url: actionUrl,
                                                                    type: "POST",
                                                                    data: formData,
                                                                    success: function (response) {
                                                                        $("#condition-question").html(response);
                                                                        // Rebind event listeners to new elements if necessary
                                                                    },
                                                                    error: function (xhr) {
                                                                        console.error("Error loading question:", xhr.responseText);
                                                                    }
                                                                });
                                                            });
    
                                                        });
                                                    </script> -->
                                                    <button
                                                            id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position*10 }}_question-field_Should_Be_Same_ID"
                                                            class="new-button ok-button user-generated notranslate hide"
                                                            type="submit">OK
                                                    </button>
                                                    <script>
                                                        $(document).ready(function () {
                                                            function bindEventListeners() {
                                                                // Show OK button when any checkbox is selected
                                                                $(".multi-question-row-innr").each(function () {
                                                                    const questionField = $(this);
                                                                    const checkboxSelector = questionField.find("input[type=checkbox]");
                                                                    const okButton = questionField.find(".ok-button");

                                                                    checkboxSelector.on("change", function () {
                                                                        // Check if at least one checkbox is selected
                                                                        const hasChecked = questionField.find("input[type=checkbox]:checked").length > 0;
                                                                        if (hasChecked) {
                                                                            okButton.removeClass("hide"); // Show OK button
                                                                        } else {
                                                                            okButton.addClass("hide"); // Hide OK button
                                                                        }
                                                                    });
                                                                });

                                                                // Handle OK button click for animation and AJAX request
                                                                $(".ok-button").off("click").on("click", function (event) {
                                                                    event.preventDefault(); // Prevent default button action

                                                                    const currentQuestion = $(this).closest(".multi-question-row-innr");
                                                                    const nextQuestionContainer = $("#condition-question");
                                                                    const actionUrl = $("#questionForm").attr("action");
                                                                    const formData = $("#questionForm").serialize();

                                                                    // Add slide-out animation to current question
                                                                    //currentQuestion.addClass("slide-active");

                                                                    // Wait for the animation to complete before sending AJAX
                                                                    setTimeout(function () {
                                                                        //currentQuestion.removeClass("active").addClass("completed");

                                                                        console.log('Hello')

                                                                        // AJAX request to load the next question
                                                                        $.ajax({
                                                                            url: actionUrl,
                                                                            type: "POST",
                                                                            data: formData,
                                                                            success: function (response) {
                                                                                nextQuestionContainer.html(response);

                                                                                // Add slide-in animation to the new question
                                                                                const newQuestion = nextQuestionContainer.find(".multi-question-row-innr").first();
                                                                                newQuestion.addClass("slide-in");

                                                                                //setTimeout(function () {
                                                                                  //  newQuestion.removeClass("slide-in").addClass("active");
                                                                                //}, 500); // Matches animation duration

                                                                                // Rebind event listeners for newly added elements
                                                                                bindEventListeners();
                                                                            },
                                                                            error: function (xhr) {
                                                                                console.error("Error loading question:", xhr.responseText);
                                                                                alert("An error occurred. Please try again.");
                                                                            }
                                                                        });
                                                                    }, 500); // Matches animation duration
                                                                });
                                                            }

                                                            // Initialize the first question as active and bind event listeners
                                                            $(".multi-question-row-innr.active").addClass("slide-in");
                                                            bindEventListeners();
                                                        });

                                                    </script>

                                                </div>
                                                
                                            </div>

                                        @elseif($Questionary->question_type == "single") {{-- Single Question Block --}}
                                            @if($Questionary->answer_type == "rating") {{-- Rating Type Question --}}
                                                <div class="question-row-innr  clearfix" tabindex="0" id="question_{{$Questionary->question_position}}">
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
                                                    <button type="button" id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_text_ok" class=" new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;">OK</button>
                                                    <script>
                                                    $(document).ready(function () {
                                                        // Set the initial slider value and display it
                                                        var slider = document.getElementById("question_{{ $campaign_id }}_{{ $Questionary->question_position }}");
                                                        // var output = document.getElementById("demo_{{ $Questionary->question_position*10 }}");
                                                        output.innerHTML = slider.value; // Display initial value

                                                        // Update the slider value when the slider is moved
                                                        slider.oninput = function () {
                                                            //output.innerHTML = this.value;
                                                            var selectedValue = this.value;
                                                            $("#question_{{ $campaign_id }}_{{ $Questionary->question_position }}").val(selectedValue); // Store selected value
                                                            // Show the "OK" button once the value is changed
                                                            $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_text_ok").removeClass('hide');
                                                        };

                                                        // Event listener for the "OK" button click
                                                        $(document).on("click", "#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_text_ok", function (event) {
                                                            event.preventDefault(); // Prevent default form submission

                                                            // Optionally, handle the AJAX submission of the form here, e.g.:
                                                            const actionUrl = $("#questionForm").attr("action");
                                                            const formData = $("#questionForm").serialize();

                                                            // AJAX request to load the next question or perform any other action
                                                            $.ajax({
                                                                url: actionUrl,
                                                                type: "POST",
                                                                data: formData,
                                                                success: function (response) {
                                                                    $("#condition-question").html(response);
                                                                    // Rebind event listeners to new elements if necessary
                                                                },
                                                                error: function (xhr) {
                                                                    console.error("Error loading question:", xhr.responseText);
                                                                }
                                                            });
                                                        });
                                                    });
                                                </script>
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
                                                    @elseif ($Questionary->answer_type == "slider") {{-- slider Type Question --}}
                                                    <div class="question-row-innr clearfix overlay" tabindex="0" style='opacity:1'>
                                                        <div id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}" data-question-type="slider"
                                                            class="question-container">
                                                            <div class="question-single-choice-radio qn question vertical_two_col">
                                                                <h3 class="screenreader-only">Question Title</h3>
                                                                <fieldset class="question-fieldset">
                                                                    <p class="quenstionCountdown">{{ $answer_campaign }} / {{ $total_campaign }}</p>
                                                                    <legend class="question-legend">
                                                                        <h4 class="question-title-container">
                                                                            <span class="required-asterisk notranslate">*</span><span
                                                                                class="question-number notranslate">Q<span class="question-dot">.</span></span>
                                                                            <span class="user-generated notranslate">&nbsp;{{$Questionary->question_title}}</span>
                                                                        </h4>
                                                                    </legend>
                                                                    <div class="question-body question-fields-input clearfix">
                                                                        <div class="answer-option-col-2" style='width:100%'>
                                                                            <div class="rangeSelect">
                                                                                @php
                                                                                    # Max range calculation
                                                                                    $max_range = 0;
                                                                                @endphp
                                                                                @for($i = 1; $i <= 11; $i++)
                                                                                    @php
                                                                                        $options = 'question_option_' . $i;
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
                                                                                            <span>{{ $max_range }}</span>
                                                                                        </h6>
                                                                                        <input type="range" min="1" max="{{ $max_range }}" value="{{($max_range > 1) ? ceil($max_range / 2) : $max_range}}"
                                                                                            class="slider" id="myRange_{{ $Questionary->question_position*10 }}">
                                                                                        <input name="question_{{ $Questionary->id }}[]" value=""
                                                                                            id="question_range_{{ $Questionary->question_position*10 }}"
                                                                                            type="hidden" class="checkbox-button-input">
                                                                                    </div>
                                                                                    <p class="rangeValue"><span id="demo_{{ $Questionary->question_position*10 }}"></span></p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </fieldset>
                                                            </div>
                                                        </div>

                                                        
                                                        <button type="button" id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position*10 }}_range_ok" class=" new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;">OK</button>
                                                        <!-- <button
                                                            id="campaign_{{ $campaign_id }}_{{ $Questionary->question_position*10 }}_question-field_Should_Be_Same_ID"
                                                            class="new-button ok-button user-generated notranslate hide"
                                                            type="submit">OK
                                                    </button> -->

                                                    </div>
                                                    <!-- <script>
                                                    $(document).ready(function () {
                                                        // Initialize slider and OK button functionality
                                                        $(".question-row-innr").each(function () {
                                                            const questionContainer = $(this);
                                                            const slider = questionContainer.find(".slider");
                                                            const sliderValueDisplay = questionContainer.find(".rangeValue span");
                                                            const okButton = questionContainer.find(".ok-button");

                                                            // Set initial slider value
                                                            sliderValueDisplay.text(slider.val());

                                                            // Show OK button when slider value changes
                                                            slider.on("input", function () {
                                                                const currentValue = $(this).val();
                                                                sliderValueDisplay.text(currentValue);

                                                                // Set the hidden input value
                                                                questionContainer.find("input[type=hidden]").val(currentValue);

                                                                // Show the OK button
                                                                okButton.removeClass("hide");
                                                            });

                                                            // OK button click event
                                                            okButton.on("click", function (event) {
                                                                event.preventDefault();

                                                                // Add slide-out animation to the current question
                                                                questionContainer.addClass("slide-active");

                                                                setTimeout(function () {
                                                                    // Hide the current question
                                                                    questionContainer.removeClass("active").addClass("completed");

                                                                    // Load the next question via AJAX
                                                                    const actionUrl = $("#questionForm").attr("action");
                                                                    const formData = $("#questionForm").serialize();

                                                                    $.ajax({
                                                                        url: actionUrl,
                                                                        type: "POST",
                                                                        data: formData,
                                                                        success: function (response) {
                                                                            $("#condition-question").html(response);

                                                                            // Initialize new elements
                                                                            const newQuestion = $("#condition-question").find(".question-row-innr").first();
                                                                            newQuestion.addClass("slide-in");

                                                                            setTimeout(function () {
                                                                                newQuestion.removeClass("slide-in").addClass("active");
                                                                            }, 500); // Matches animation duration
                                                                        },
                                                                        error: function (xhr) {
                                                                            console.error("Error loading question:", xhr.responseText);
                                                                        }
                                                                    });
                                                                }, 500); // Matches animation duration
                                                            });
                                                        });
                                                    });

                                                </script> -->

                                                <script>
                                                    $(document).ready(function () {
                                                        // Set the initial slider value and display it
                                                        var slider = document.getElementById("myRange_{{ $Questionary->question_position*10 }}");
                                                        var output = document.getElementById("demo_{{ $Questionary->question_position*10 }}");
                                                        output.innerHTML = slider.value; // Display initial value

                                                        // Update the slider value when the slider is moved
                                                        slider.oninput = function () {
                                                            output.innerHTML = this.value;
                                                            var selectedValue = this.value;
                                                            $("#question_range_{{ $Questionary->question_position*10 }}").val(selectedValue); // Store selected value
                                                            // Show the "OK" button once the value is changed
                                                            $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position*10 }}_range_ok").removeClass('hide');
                                                        };

                                                        // Event listener for the "OK" button click
                                                        $(document).on("click", "#campaign_{{ $campaign_id }}_{{ $Questionary->question_position*10 }}_range_ok", function (event) {
                                                            event.preventDefault(); // Prevent default form submission

                                                            // Optionally, handle the AJAX submission of the form here, e.g.:
                                                            const actionUrl = $("#questionForm").attr("action");
                                                            const formData = $("#questionForm").serialize();

                                                            // AJAX request to load the next question or perform any other action
                                                            $.ajax({
                                                                url: actionUrl,
                                                                type: "POST",
                                                                data: formData,
                                                                success: function (response) {
                                                                    $("#condition-question").html(response);
                                                                    // Rebind event listeners to new elements if necessary
                                                                },
                                                                error: function (xhr) {
                                                                    console.error("Error loading question:", xhr.responseText);
                                                                }
                                                            });
                                                        });
                                                    });
                                                </script>

                                                <!-- <script>
                                                    // $(document).ready(function () {
                                                    //     $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }} input[type=range]").on(
                                                    //         "change",
                                                    //         function () {
                                                    //             var option = $("#myRange_{{ $Questionary->question_position }}").val();
                                                    //             $("#question_range_{{ $Questionary->question_position }}").val(option + '_' + option);
                                                    //             $("#campaign_{{ $campaign_id }}_{{ $Questionary->question_position }}_range_ok")
                                                    //                 .removeClass('hide');
                                                    //         });
                                                    // });
                                                    // var slider = document.getElementById("myRange_{{ $Questionary->question_position }}");
                                                    // var output = document.getElementById("demo_{{ $Questionary->question_position }}");
                                                    // output.innerHTML = slider.value;
    
                                                    // slider.oninput = function () {
                                                    //     output.innerHTML = this.value;
                                                    // }
                                                </script> -->

                                                <!-- <script>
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
                                                </script> -->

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
                                                                    <div class="answer-option-colanswer-option-col-2" style='width:100%'>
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
                                                    

                                                //    <script>
                                                //         $(document).ready(function () {
                                                //             $(".recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }} .btn").on("click", function () {
                                                //                 $("#recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }}_ok").removeClass('hide');
                                                //             });
                                                //         });
                                                //     </script>
                                                  
                                                    
                                                    <input type="submit" id="recordBtn_{{ $campaign_id }}_{{ $Questionary->question_position }}_ok" class="new-button ok-button user-generated notranslate hide" style="padding: 10px 30px;float:right;" value="NEXT" /> -->
                                                </div>

                                                @else {{-- single mcq Type QUestion --}}
                                                    {{-- <div class="question-click-shield" tabindex="-1"></div> --}}
                                                    <div class="question-row-innr clearfix"  tabindex="0">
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
                                                name="permission_for_analysis" value="yes" />
                                            <label for="item11">
                                                I agree to the Privacy Policy and the Terms and
                                                Conditions
                                            </label>
                                        </div>
                                        <div class="checkboxItem">
                                            <input type="checkbox" id="item12" value="yes" checked />
                                            <label for="item12">
                                                I agree to the collection and sharing of data for
                                                research purpose
                                            </label>
                                        </div>
                                        <div class="checkboxItem">
                                            <input type="checkbox" id="item13" value="yes" checked />
                                            <label for="item13">
                                                I agree to the use of third party cookies for
                                                research
                                                purposes
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <br/>
                                <br/>

                                <div class="text-center">

                                    <button type="button" class="btn small done-button survey-page-button user-generated notranslate">
                                        DONE
                                    </button>


                                </div>

                            </div>
                        @endif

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
                                    console.log('user_type',user_type);
                    
                                    if(aggreeAll){
                                        console.log('press',aggreeAll);
                                        if (user_type == 'anonymous') {
                                            
                                            const modalBackdrop = document.getElementById('modalBackdrop');
                                            const customModal = document.getElementById('customModal');
                                            modalBackdrop.classList.remove('active');
                                            customModal.classList.remove('active');

                                            $("#myModal").modal('show');
                                        } else {
                                            var redirect_url = "{{ route('surveyCampaignAnserSubmit') }}";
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




<script>
 $(document).ready(function () {
    // Function to handle slide animation
    function slideToNextQuestion(currentElement) {
        const currentQuestion = $(currentElement).closest('.question-row-innr');

        // Remove active class from all questions
        $('.question-row-innr').removeClass('active');

        // Add slide-out animation class to the current question
        currentQuestion.addClass('slide-active');

        // Wait for the slide-out animation to complete
        setTimeout(function () {
            currentQuestion.removeClass('slide-active').addClass('completed'); // Mark the question as completed
        }, 500); // Matches CSS transition duration
    }

    // Function to handle new question loading and active class
    function handleNewQuestion(response) {
        const newQuestionContainer = $('#condition-question');

        if (response) {
            newQuestionContainer.html(response);

            // Add slide-in animation to the new question
            const newQuestionRow = newQuestionContainer.find('.question-row-innr').first();

            if (newQuestionRow.length > 0) {
                newQuestionRow.addClass('slide-in');

                // Ensure only the current question gets the active class
                setTimeout(function () {
                    newQuestionRow.removeClass('slide-in').addClass('active'); // Set the new question as active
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

    // Avoid multiple event listeners
    $(document).off("change", ".auto-submit-input").on("change", ".auto-submit-input", function (event) {
        event.preventDefault();
        console.log("EEE");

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
                $("#condition-question").html(response);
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




@extends('frontend.layouts.SurveyApp')
@section('title', 'Survey Question')
@section('content')
<!-- Page Content -->
<style type="text/css">
  input[type=radio]:checked+label {

    color: #CE367F;

    font-style: normal;

  }
</style>



<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <!-- <h4 class="modal-title">Modal Header</h4> -->
      </div>
      <div class="modal-body">

        <h5 style="text-align: center;"><b>Dear User</b></h3>
          <p style="text-align: center;">You have to sign up for exciting gifts & offers.</p>

          <h5 style="text-align: center;">
            <a href="{{route('surveyer_signUp')}}" type="button" style="background-color: #CE367F;color: #ffffff;height: 45px;width: 200px;" class="btn ">Sign Up</a>
          </h5>

          <br>
          <p style="text-align: center;">
            Already have an account?<br><a href="{{route('surveyer_login')}}" type="button" style="color: #CE367F;height: 45px;width: 200px;" class="btn "><b>Sign In</b></a>
          </p>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>


<div class="questionAnswerStoreWrap">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 col-12">
        <article class="survey-page survey-page-white auto-scroll">
          <form class="form-horizontal" role="form" method="POST" action="{{ url('/VisitorQuestionAnswerStore') }}" novalidate data-survey-page-form>
            <div class="questions clearfix">
              <div class="question-click-shield" tabindex="-1"></div>
              <div class="question-row clearfix overlay " tabindex="-1">
                <div data-question-type="single_choice_vertical_two_col" data-rq-question-type="single_choice_vertical_two_col" class="question-container ">
                  <div id="question-field-617913911" data-qnumber="1" data-qdispnumber="1" data-question-id="617913911" class=" question-single-choice-radio qn question vertical_two_col">
                    <fieldset class=" question-fieldset" data-radio-button-group>
                      <legend class="question-legend">
                        <h4 id="question-title-617913911" class="question-title-container"><span class="required-asterisk notranslate">*</span><span class="question-number notranslate">1<span class="question-dot">.</span></span><span class="user-generated notranslate">How often do you buy products online?</span></h4>
                      </legend>
                      <div class="question-body clearfix notranslate ">
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913911"><input id="617913911_7160658926" aria-labelledby="617913911_7160658926_label" name="617913911" type="radio" role="radio" class="radio-button-input " value="7160658926" aria-checked="{}" /><label data-sm-radio-button-label id="617913911_7160658926_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913911_7160658926"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Extremely often</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913911"><input id="617913911_7160658927" aria-labelledby="617913911_7160658927_label" name="617913911" type="radio" role="radio" class="radio-button-input " value="7160658927" aria-checked="{}" /><label data-sm-radio-button-label id="617913911_7160658927_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913911_7160658927"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Quite often</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913911"><input id="617913911_7160658928" aria-labelledby="617913911_7160658928_label" name="617913911" type="radio" role="radio" class="radio-button-input " value="7160658928" aria-checked="{}" /><label data-sm-radio-button-label id="617913911_7160658928_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913911_7160658928"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Moderately often</span></label></div>
                          </div>
                        </div>
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913911"><input id="617913911_7160658929" aria-labelledby="617913911_7160658929_label" name="617913911" type="radio" role="radio" class="radio-button-input " value="7160658929" aria-checked="{}" /><label data-sm-radio-button-label id="617913911_7160658929_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913911_7160658929"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Slightly often</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913911"><input id="617913911_7160658930" aria-labelledby="617913911_7160658930_label" name="617913911" type="radio" role="radio" class="radio-button-input " value="7160658930" aria-checked="{}" /><label data-sm-radio-button-label id="617913911_7160658930_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913911_7160658930"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Not at all often</span></label></div>
                          </div>
                        </div>
                      </div>
                    </fieldset>
                  </div>
                </div><button id="617913911-ok" class="new-button ok-button user-generated notranslate hide" type="submit">OK</button>
              </div>
              <div class="question-click-shield" tabindex="-1"></div>
              <div class="question-row clearfix overlay" tabindex="-1">
                <div data-question-type="open_ended_essay" data-rq-question-type="open_ended" class="question-container">
                  <div id="question-field-617913912" data-qnumber="2" data-qdispnumber="2" data-question-id="617913912" class=" question-essay qn question essay">
                    <h3 class="screenreader-only">Question Title</h3>
                    <div class=" question-fieldset question-legend">
                      <h4 id="question-title-617913912" class="question-title-container"><span class="required-asterisk notranslate">*</span><span class="question-number notranslate">2<span class="question-dot">.</span></span><span class="user-generated notranslate">What types of products do you typically buy online?</span></h4>
                      <div class="question-body clearfix notranslate ">
                        <div class="textarea-container"><textarea aria-labelledby="question-title-617913912" id="617913912" aria-required="true" name="617913912" class="textarea" spellcheck="true" rows="3" cols="50" data-sm-textarea></textarea></div>
                      </div>
                    </div>
                  </div>
                </div><button id="617913912-ok" class="new-button ok-button user-generated notranslate hide" type="submit">OK</button>
              </div>
              <div class="question-click-shield" tabindex="-1"></div>
              <div class="question-row clearfix overlay" tabindex="-1">
                <div data-question-type="open_ended_essay" data-rq-question-type="open_ended" class="question-container">
                  <div id="question-field-617913913" data-qnumber="3" data-qdispnumber="3" data-question-id="617913913" class=" question-essay qn question essay">
                    <h3 class="screenreader-only">Question Title</h3>
                    <div class=" question-fieldset question-legend">
                      <h4 id="question-title-617913913" class="question-title-container"><span class="required-asterisk notranslate">*</span><span class="question-number notranslate">3<span class="question-dot">.</span></span><span class="user-generated notranslate">Which online retailers do you typically use?</span></h4>
                      <div class="question-body clearfix notranslate ">
                        <div class="textarea-container"><textarea aria-labelledby="question-title-617913913" id="617913913" aria-required="true" name="617913913" class="textarea" spellcheck="true" rows="3" cols="50" data-sm-textarea></textarea></div>
                      </div>
                    </div>
                  </div>
                </div><button id="617913913-ok" class="new-button ok-button user-generated notranslate hide" type="submit">OK</button>
              </div>
              <div class="question-click-shield" tabindex="-1"></div>
              <div class="question-row clearfix overlay" tabindex="-1">
                <div data-question-type="open_ended_essay" data-rq-question-type="open_ended" class="question-container">
                  <div id="question-field-617913914" data-qnumber="4" data-qdispnumber="4" data-question-id="617913914" class=" question-essay qn question essay">
                    <h3 class="screenreader-only">Question Title</h3>
                    <div class=" question-fieldset question-legend">
                      <h4 id="question-title-617913914" class="question-title-container"><span class="required-asterisk notranslate">*</span><span class="question-number notranslate">4<span class="question-dot">.</span></span><span class="user-generated notranslate">What are your biggest concerns about buying products online?</span></h4>
                      <div class="question-body clearfix notranslate ">
                        <div class="textarea-container"><textarea aria-labelledby="question-title-617913914" id="617913914" aria-required="true" name="617913914" class="textarea" spellcheck="true" rows="3" cols="50" data-sm-textarea></textarea></div>
                      </div>
                    </div>
                  </div>
                </div><button id="617913914-ok" class="new-button ok-button user-generated notranslate hide" type="submit">OK</button>
              </div>
              <div class="question-click-shield" tabindex="-1"></div>
              <div class="question-row clearfix overlay" tabindex="-1">
                <div data-question-type="single_choice_vertical_two_col" data-rq-question-type="single_choice_vertical_two_col" class="question-container">
                  <div id="question-field-617913915" data-qnumber="5" data-qdispnumber="5" data-question-id="617913915" class=" question-single-choice-radio qn question vertical_two_col">
                    <h3 class="screenreader-only">Question Title</h3>
                    <fieldset class=" question-fieldset" data-radio-button-group>
                      <legend class="question-legend">
                        <h4 id="question-title-617913915" class="question-title-container"><span class="required-asterisk notranslate">*</span><span class="question-number notranslate">5<span class="question-dot">.</span></span><span class="user-generated notranslate">How comfortable are you buying products online from a company you know?</span></h4>
                      </legend>
                      <div class="question-body clearfix notranslate ">
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913915"><input id="617913915_7160658931" aria-labelledby="617913915_7160658931_label" name="617913915" type="radio" role="radio" class="radio-button-input " value="7160658931" aria-checked="{}" /><label data-sm-radio-button-label id="617913915_7160658931_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913915_7160658931"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Extremely comfortable</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913915"><input id="617913915_7160658932" aria-labelledby="617913915_7160658932_label" name="617913915" type="radio" role="radio" class="radio-button-input " value="7160658932" aria-checked="{}" /><label data-sm-radio-button-label id="617913915_7160658932_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913915_7160658932"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Quite comfortable</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913915"><input id="617913915_7160658933" aria-labelledby="617913915_7160658933_label" name="617913915" type="radio" role="radio" class="radio-button-input " value="7160658933" aria-checked="{}" /><label data-sm-radio-button-label id="617913915_7160658933_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913915_7160658933"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Moderately comfortable</span></label></div>
                          </div>
                        </div>
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913915"><input id="617913915_7160658934" aria-labelledby="617913915_7160658934_label" name="617913915" type="radio" role="radio" class="radio-button-input " value="7160658934" aria-checked="{}" /><label data-sm-radio-button-label id="617913915_7160658934_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913915_7160658934"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Slightly comfortable</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913915"><input id="617913915_7160658935" aria-labelledby="617913915_7160658935_label" name="617913915" type="radio" role="radio" class="radio-button-input " value="7160658935" aria-checked="{}" /><label data-sm-radio-button-label id="617913915_7160658935_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913915_7160658935"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Not at all comfortable</span></label></div>
                          </div>
                        </div>
                      </div>
                    </fieldset>
                  </div>
                </div><button id="617913915-ok" class="new-button ok-button user-generated notranslate hide" type="submit">OK</button>
              </div>
              <div class="question-click-shield" tabindex="-1"></div>
              <div class="question-row clearfix overlay" tabindex="-1">
                <div data-question-type="single_choice_vertical_two_col" data-rq-question-type="single_choice_vertical_two_col" class="question-container">
                  <div id="question-field-617913916" data-qnumber="6" data-qdispnumber="6" data-question-id="617913916" class=" question-single-choice-radio qn question vertical_two_col">
                    <h3 class="screenreader-only">Question Title</h3>
                    <fieldset class=" question-fieldset" data-radio-button-group>
                      <legend class="question-legend">
                        <h4 id="question-title-617913916" class="question-title-container"><span class="required-asterisk notranslate">*</span><span class="question-number notranslate">6<span class="question-dot">.</span></span><span class="user-generated notranslate">How confident are you that your personal information is kept confidential when buying products online?</span></h4>
                      </legend>
                      <div class="question-body clearfix notranslate ">
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913916"><input id="617913916_7160658936" aria-labelledby="617913916_7160658936_label" name="617913916" type="radio" role="radio" class="radio-button-input " value="7160658936" aria-checked="{}" /><label data-sm-radio-button-label id="617913916_7160658936_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913916_7160658936"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Extremely confident</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913916"><input id="617913916_7160658937" aria-labelledby="617913916_7160658937_label" name="617913916" type="radio" role="radio" class="radio-button-input " value="7160658937" aria-checked="{}" /><label data-sm-radio-button-label id="617913916_7160658937_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913916_7160658937"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Quite confident</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913916"><input id="617913916_7160658938" aria-labelledby="617913916_7160658938_label" name="617913916" type="radio" role="radio" class="radio-button-input " value="7160658938" aria-checked="{}" /><label data-sm-radio-button-label id="617913916_7160658938_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913916_7160658938"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Moderately confident</span></label></div>
                          </div>
                        </div>
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913916"><input id="617913916_7160658939" aria-labelledby="617913916_7160658939_label" name="617913916" type="radio" role="radio" class="radio-button-input " value="7160658939" aria-checked="{}" /><label data-sm-radio-button-label id="617913916_7160658939_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913916_7160658939"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Slightly confident</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913916"><input id="617913916_7160658940" aria-labelledby="617913916_7160658940_label" name="617913916" type="radio" role="radio" class="radio-button-input " value="7160658940" aria-checked="{}" /><label data-sm-radio-button-label id="617913916_7160658940_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913916_7160658940"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Not at all confident</span></label></div>
                          </div>
                        </div>
                      </div>
                    </fieldset>
                  </div>
                </div><button id="617913916-ok" class="new-button ok-button user-generated notranslate hide" type="submit">OK</button>
              </div>
              <div class="question-click-shield" tabindex="-1"></div>
              <div class="question-row clearfix overlay" tabindex="-1">
                <div data-question-type="single_choice_vertical_two_col" data-rq-question-type="single_choice_vertical_two_col" class="question-container">
                  <div id="question-field-617913917" data-qnumber="7" data-qdispnumber="7" data-question-id="617913917" class=" question-single-choice-radio qn question vertical_two_col">
                    <h3 class="screenreader-only">Question Title</h3>
                    <fieldset class=" question-fieldset" data-radio-button-group>
                      <legend class="question-legend">
                        <h4 id="question-title-617913917" class="question-title-container"><span class="required-asterisk notranslate">*</span><span class="question-number notranslate">7<span class="question-dot">.</span></span><span class="user-generated notranslate">How confident are you that your payment information is kept secure when buying products online?</span></h4>
                      </legend>
                      <div class="question-body clearfix notranslate ">
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913917"><input id="617913917_7160658942" aria-labelledby="617913917_7160658942_label" name="617913917" type="radio" role="radio" class="radio-button-input " value="7160658942" aria-checked="{}" /><label data-sm-radio-button-label id="617913917_7160658942_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913917_7160658942"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Extremely confident</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913917"><input id="617913917_7160658943" aria-labelledby="617913917_7160658943_label" name="617913917" type="radio" role="radio" class="radio-button-input " value="7160658943" aria-checked="{}" /><label data-sm-radio-button-label id="617913917_7160658943_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913917_7160658943"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Quite confident</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913917"><input id="617913917_7160658944" aria-labelledby="617913917_7160658944_label" name="617913917" type="radio" role="radio" class="radio-button-input " value="7160658944" aria-checked="{}" /><label data-sm-radio-button-label id="617913917_7160658944_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913917_7160658944"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Moderately confident</span></label></div>
                          </div>
                        </div>
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913917"><input id="617913917_7160658945" aria-labelledby="617913917_7160658945_label" name="617913917" type="radio" role="radio" class="radio-button-input " value="7160658945" aria-checked="{}" /><label data-sm-radio-button-label id="617913917_7160658945_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913917_7160658945"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Slightly confident</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913917"><input id="617913917_7160658946" aria-labelledby="617913917_7160658946_label" name="617913917" type="radio" role="radio" class="radio-button-input " value="7160658946" aria-checked="{}" /><label data-sm-radio-button-label id="617913917_7160658946_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913917_7160658946"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Not at all confident</span></label></div>
                          </div>
                        </div>
                      </div>
                    </fieldset>
                  </div>
                </div><button id="617913917-ok" class="new-button ok-button user-generated notranslate hide" type="submit">OK</button>
              </div>
              <div class="question-click-shield" tabindex="-1"></div>
              <div class="question-row clearfix overlay" tabindex="-1">
                <div data-question-type="single_choice_vertical_two_col" data-rq-question-type="single_choice_vertical_two_col" class="question-container">
                  <div id="question-field-617913918" data-qnumber="8" data-qdispnumber="8" data-question-id="617913918" class=" question-single-choice-radio qn question vertical_two_col">
                    <h3 class="screenreader-only">Question Title</h3>
                    <fieldset class=" question-fieldset" data-radio-button-group>
                      <legend class="question-legend">
                        <h4 id="question-title-617913918" class="question-title-container"><span class="required-asterisk notranslate">*</span><span class="question-number notranslate">8<span class="question-dot">.</span></span><span class="user-generated notranslate">How often do privacy concerns prevent you from buying products online?</span></h4>
                      </legend>
                      <div class="question-body clearfix notranslate ">
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913918"><input id="617913918_7160658947" aria-labelledby="617913918_7160658947_label" name="617913918" type="radio" role="radio" class="radio-button-input " value="7160658947" aria-checked="{}" /><label data-sm-radio-button-label id="617913918_7160658947_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913918_7160658947"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Always</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913918"><input id="617913918_7160658948" aria-labelledby="617913918_7160658948_label" name="617913918" type="radio" role="radio" class="radio-button-input " value="7160658948" aria-checked="{}" /><label data-sm-radio-button-label id="617913918_7160658948_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913918_7160658948"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Most of the time</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913918"><input id="617913918_7160658949" aria-labelledby="617913918_7160658949_label" name="617913918" type="radio" role="radio" class="radio-button-input " value="7160658949" aria-checked="{}" /><label data-sm-radio-button-label id="617913918_7160658949_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913918_7160658949"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">About half the time</span></label></div>
                          </div>
                        </div>
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913918"><input id="617913918_7160658950" aria-labelledby="617913918_7160658950_label" name="617913918" type="radio" role="radio" class="radio-button-input " value="7160658950" aria-checked="{}" /><label data-sm-radio-button-label id="617913918_7160658950_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913918_7160658950"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Once in a while</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913918"><input id="617913918_7160658951" aria-labelledby="617913918_7160658951_label" name="617913918" type="radio" role="radio" class="radio-button-input " value="7160658951" aria-checked="{}" /><label data-sm-radio-button-label id="617913918_7160658951_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913918_7160658951"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Never</span></label></div>
                          </div>
                        </div>
                      </div>
                    </fieldset>
                  </div>
                </div><button id="617913918-ok" class="new-button ok-button user-generated notranslate hide" type="submit">OK</button>
              </div>
              <div class="question-click-shield" tabindex="-1"></div>
              <div class="question-row clearfix overlay" tabindex="-1">
                <div data-question-type="single_choice_vertical_two_col" data-rq-question-type="single_choice_vertical_two_col" class="question-container">
                  <div id="question-field-617913919" data-qnumber="9" data-qdispnumber="9" data-question-id="617913919" class=" question-single-choice-radio qn question vertical_two_col">
                    <h3 class="screenreader-only">Question Title</h3>
                    <fieldset class=" question-fieldset" data-radio-button-group>
                      <legend class="question-legend">
                        <h4 id="question-title-617913919" class="question-title-container"><span class="required-asterisk notranslate">*</span><span class="question-number notranslate">9<span class="question-dot">.</span></span><span class="user-generated notranslate">Which payment method do you use most often when buying products online?</span></h4>
                      </legend>
                      <div class="question-body clearfix notranslate ">
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913919"><input id="617913919_7160658959" aria-labelledby="617913919_7160658959_label" name="617913919" type="radio" role="radio" class="radio-button-input " value="7160658959" aria-checked="{}" /><label data-sm-radio-button-label id="617913919_7160658959_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913919_7160658959"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Debit card</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913919"><input id="617913919_7160658958" aria-labelledby="617913919_7160658958_label" name="617913919" type="radio" role="radio" class="radio-button-input " value="7160658958" aria-checked="{}" /><label data-sm-radio-button-label id="617913919_7160658958_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913919_7160658958"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Credit card</span></label></div>
                          </div>
                        </div>
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913919"><input id="617913919_7160658960" aria-labelledby="617913919_7160658960_label" name="617913919" type="radio" role="radio" class="radio-button-input " value="7160658960" aria-checked="{}" /><label data-sm-radio-button-label id="617913919_7160658960_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913919_7160658960"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">PayPal</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913919"><input id="617913919_7160658961" aria-labelledby="617913919_7160658961_label" name="617913919" type="radio" role="radio" class="radio-button-input " value="7160658961" aria-checked="{}" /><label data-sm-radio-button-label id="617913919_7160658961_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913919_7160658961"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Google Checkout</span></label></div>
                          </div>
                        </div>
                        <div class="other-answer-container other-answer-option-container">
                          <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913919"><input id="617913919_7160658964" aria-labelledby="617913919_7160658964_label" name="617913919" type="radio" role="radio" class="radio-button-input " value="7160658964" aria-checked="{}" data-other-answer /><label data-sm-radio-button-label id="617913919_7160658964_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913919_7160658964"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Other (please specify)</span></label></div><input id="617913919_other" name="617913919_other" type="text" class="text other-answer-text" size="50" aria-label="Other (please specify)" data-other-text />
                        </div>
                      </div>
                    </fieldset>
                  </div>
                </div><button id="617913919-ok" class="new-button ok-button user-generated notranslate hide" type="submit">OK</button>
              </div>
              <div class="question-click-shield" tabindex="-1"></div>
              <div class="question-row clearfix overlay" tabindex="-1">
                <div data-question-type="single_choice_vertical_two_col" data-rq-question-type="single_choice_vertical_two_col" class="question-container">
                  <div id="question-field-617913920" data-qnumber="10" data-qdispnumber="10" data-question-id="617913920" class=" question-single-choice-radio qn question vertical_two_col">
                    <h3 class="screenreader-only">Question Title</h3>
                    <fieldset class=" question-fieldset" data-radio-button-group>
                      <legend class="question-legend">
                        <h4 id="question-title-617913920" class="question-title-container"><span class="required-asterisk notranslate">*</span><span class="question-number notranslate">10<span class="question-dot">.</span></span><span class="user-generated notranslate">On which website are you most comfortable buying from an individual you don&#39;t know?</span></h4>
                      </legend>
                      <div class="question-body clearfix notranslate ">
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658969" aria-labelledby="617913920_7160658969_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658969" aria-checked="{}" /><label data-sm-radio-button-label id="617913920_7160658969_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658969"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">eBay</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658973" aria-labelledby="617913920_7160658973_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658973" aria-checked="{}" /><label data-sm-radio-button-label id="617913920_7160658973_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658973"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Amazon Marketplace</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658970" aria-labelledby="617913920_7160658970_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658970" aria-checked="{}" /><label data-sm-radio-button-label id="617913920_7160658970_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658970"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">craigslist</span></label></div>
                          </div>
                        </div>
                        <div class="answer-option-colanswer-option-col-2">
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658972" aria-labelledby="617913920_7160658972_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658972" aria-checked="{}" /><label data-sm-radio-button-label id="617913920_7160658972_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658972"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">eBid</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658971" aria-labelledby="617913920_7160658971_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658971" aria-checked="{}" /><label data-sm-radio-button-label id="617913920_7160658971_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658971"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">uBid</span></label></div>
                          </div>
                          <div class="answer-option-cell">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658974" aria-labelledby="617913920_7160658974_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658974" aria-checked="{}" /><label data-sm-radio-button-label id="617913920_7160658974_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658974"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Google Product Search</span></label></div>
                          </div>
                        </div>
                        <div class="other-answer-container other-answer-option-container">
                          <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658977" aria-labelledby="617913920_7160658977_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658977" aria-checked="{}" data-other-answer /><label data-sm-radio-button-label id="617913920_7160658977_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658977"><span class="radio-button-display "></span><span class="radio-button-label-text question-body-font-theme user-generated ">Other (please specify)</span></label></div><input id="617913920_other" name="617913920_other" type="text" class="text other-answer-text" size="50" aria-label="Other (please specify)" data-other-text />
                        </div>
                      </div>
                    </fieldset>
                  </div>
                </div><button id="617913920-ok" class="new-button ok-button user-generated notranslate hide" type="submit">OK</button>
              </div>
            </div>
            <div class="survey-submit-actions center-text clearfix"><button type="submit" data-submit-page-button class="btn small done-button survey-page-button user-generated notranslate">DONE</button></div>
          </form>
        </article>
      </div>
    </div>
  </div>
</div>
</div>

@endsection
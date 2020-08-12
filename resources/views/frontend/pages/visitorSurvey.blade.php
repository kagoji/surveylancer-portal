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




<script type="text/javascript" src="{{asset('frontend/scroll/jquery.min.js')}}"></script>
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





<div class="questionAnswerStoreWrap translate survey-body modern-browser">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 col-12">
        <article class="survey-page survey-page-white auto-scroll">
          <form class="form-horizontal" role="form" method="POST" action="{{ url('/VisitorQuestionAnswerStore') }}" novalidate data-survey-page-form>

            <div class="qutionBodyContent">
              <div class="topSecSurv">
                <div class="sliderText">
                  <h5>Food <span class="float-right rightText"> 500000 </span> </h5>
                  <h3>Best Street Food</h3>
                  <p>Duration: 2020-04-19 <span>to</span> 2021-04-19</p>
                  <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Voluptate, aperiam ab molestiae ullam dignissimos iure libero commodi corporis saepe ipsum. ipsum dolor, sit amet consectetur adipisicing elit. Rerum accusantium culpa quos sunt consequuntur nemo ut consequatur laboriosam pariatur sed. Porro debitis fugiat ab animi consectetur mollitia quibusdam voluptatum, quia quis ratione ad cumque maiores.</p>
                </div>
              </div>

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
                              <div data-sm-checkbox-button class="checkbox-button-container " aria-labelledby="question-title-617913911"><input id="617913911_7160658926" aria-labelledby="617913911_7160658926_label" name="617913911" type="checkbox" role="checkbox" class="checkbox-button-input " value="7160658926" aria-checked="{}" /><label data-sm-checkbox-button-label id="617913911_7160658926_label" class="answer-label checkbox-button-label no-touch touch-sensitive clearfix" for="617913911_7160658926"><span class="checkbox-button-label-text question-body-font-theme user-generated ">Extremely often</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-checkbox-button class="checkbox-button-container " aria-labelledby="question-title-617913911"><input id="617913911_7160658927" aria-labelledby="617913911_7160658927_label" name="617913911" type="checkbox" role="checkbox" class="checkbox-button-input " value="7160658927" aria-checked="{}" /><label data-sm-checkbox-button-label id="617913911_7160658927_label" class="answer-label checkbox-button-label no-touch touch-sensitive clearfix" for="617913911_7160658927"><span class="checkbox-button-label-text question-body-font-theme user-generated ">Quite often</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-checkbox-button class="checkbox-button-container " aria-labelledby="question-title-617913911"><input id="617913911_7160658928" aria-labelledby="617913911_7160658928_label" name="617913911" type="checkbox" role="checkbox" class="checkbox-button-input " value="7160658928" aria-checked="{}" /><label data-sm-checkbox-button-label id="617913911_7160658928_label" class="answer-label checkbox-button-label no-touch touch-sensitive clearfix" for="617913911_7160658928"><span class="checkbox-button-label-text question-body-font-theme user-generated ">Moderately often</span></label></div>
                            </div>
                          </div>
                          <div class="answer-option-colanswer-option-col-2">
                            <div class="answer-option-cell">
                              <div data-sm-checkbox-button class="checkbox-button-container " aria-labelledby="question-title-617913911"><input id="617913911_7160658929" aria-labelledby="617913911_7160658929_label" name="617913911" type="checkbox" role="checkbox" class="checkbox-button-input " value="7160658929" aria-checked="{}" /><label data-sm-checkbox-button-label id="617913911_7160658929_label" class="answer-label checkbox-button-label no-touch touch-sensitive clearfix" for="617913911_7160658929"><span class="checkbox-button-label-text question-body-font-theme user-generated ">Slightly often</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-checkbox-button class="checkbox-button-container " aria-labelledby="question-title-617913911"><input id="617913911_7160658930" aria-labelledby="617913911_7160658930_label" name="617913911" type="checkbox" role="checkbox" class="checkbox-button-input " value="7160658930" aria-checked="{}" /><label data-sm-checkbox-button-label id="617913911_7160658930_label" class="answer-label checkbox-button-label no-touch touch-sensitive clearfix" for="617913911_7160658930"><span class="checkbox-button-label-text question-body-font-theme user-generated ">Not at all often</span></label></div>
                            </div>
                          </div>
                        </div>
                      </fieldset>
                    </div>
                  </div>

                  <script>
                    $(document).ready(function() {
                      // $("input[type=checkbox]").on("click", function() {
                      //   $("#Should_Be_Same_ID").removeClass('hide');
                      // });

                      var countChecked = function() {
                        var n = $("input:checked").length;
                        console.log(n);
                        if (n > 1) {
                          $("#Should_Be_Same_ID").removeClass('hide');
                        }
                        else {
                          $("#Should_Be_Same_ID").addClass('hide'); 
                        }
                      };
                      countChecked();

                      $("input[type=checkbox]").on("click", countChecked);


                    });
                  </script>
                  <button id="Should_Be_Same_ID" class="new-button ok-button user-generated notranslate hide " type="submit">OK</button>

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
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913915"><input id="617913915_7160658931" aria-labelledby="617913915_7160658931_label" name="617913915" type="radio" role="radio" class="radio-button-input " value="7160658931" aria-checked="{}" /><label data-sm-radio-button-label id="617913915_7160658931_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913915_7160658931"><span class="radio-button-label-text question-body-font-theme user-generated ">Extremely comfortable</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913915"><input id="617913915_7160658932" aria-labelledby="617913915_7160658932_label" name="617913915" type="radio" role="radio" class="radio-button-input " value="7160658932" aria-checked="{}" /><label data-sm-radio-button-label id="617913915_7160658932_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913915_7160658932"><span class="radio-button-label-text question-body-font-theme user-generated ">Quite comfortable</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913915"><input id="617913915_7160658933" aria-labelledby="617913915_7160658933_label" name="617913915" type="radio" role="radio" class="radio-button-input " value="7160658933" aria-checked="{}" /><label data-sm-radio-button-label id="617913915_7160658933_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913915_7160658933"><span class="radio-button-label-text question-body-font-theme user-generated ">Moderately comfortable</span></label></div>
                            </div>
                          </div>
                          <div class="answer-option-colanswer-option-col-2">
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913915"><input id="617913915_7160658934" aria-labelledby="617913915_7160658934_label" name="617913915" type="radio" role="radio" class="radio-button-input " value="7160658934" aria-checked="{}" /><label data-sm-radio-button-label id="617913915_7160658934_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913915_7160658934"><span class="radio-button-label-text question-body-font-theme user-generated ">Slightly comfortable</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913915"><input id="617913915_7160658935" aria-labelledby="617913915_7160658935_label" name="617913915" type="radio" role="radio" class="radio-button-input " value="7160658935" aria-checked="{}" /><label data-sm-radio-button-label id="617913915_7160658935_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913915_7160658935"><span class="radio-button-label-text question-body-font-theme user-generated ">Not at all comfortable</span></label></div>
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
                    <div id="question-field-617913918" data-qnumber="8" data-qdispnumber="8" data-question-id="617913918" class=" question-single-choice-radio qn question vertical_two_col">
                      <h3 class="screenreader-only">Question Title</h3>
                      <fieldset class=" question-fieldset" data-radio-button-group>
                        <legend class="question-legend">
                          <h4 id="question-title-617913918" class="question-title-container"><span class="required-asterisk notranslate">*</span><span class="question-number notranslate">8<span class="question-dot">.</span></span><span class="user-generated notranslate">How often do privacy concerns prevent you from buying products online?</span></h4>
                        </legend>
                        <div class="question-body clearfix notranslate ">
                          <div class="answer-option-colanswer-option-col-2">
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913918"><input id="617913918_7160658947" aria-labelledby="617913918_7160658947_label" name="617913918" type="radio" role="radio" class="radio-button-input " value="7160658947" aria-checked="{}" /><label data-sm-radio-button-label id="617913918_7160658947_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913918_7160658947"><span class="radio-button-label-text question-body-font-theme user-generated ">Always</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913918"><input id="617913918_7160658948" aria-labelledby="617913918_7160658948_label" name="617913918" type="radio" role="radio" class="radio-button-input " value="7160658948" aria-checked="{}" /><label data-sm-radio-button-label id="617913918_7160658948_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913918_7160658948"><span class="radio-button-label-text question-body-font-theme user-generated ">Most of the time</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913918"><input id="617913918_7160658949" aria-labelledby="617913918_7160658949_label" name="617913918" type="radio" role="radio" class="radio-button-input " value="7160658949" aria-checked="{}" /><label data-sm-radio-button-label id="617913918_7160658949_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913918_7160658949"><span class="radio-button-label-text question-body-font-theme user-generated ">About half the time</span></label></div>
                            </div>
                          </div>
                          <div class="answer-option-colanswer-option-col-2">
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913918"><input id="617913918_7160658950" aria-labelledby="617913918_7160658950_label" name="617913918" type="radio" role="radio" class="radio-button-input " value="7160658950" aria-checked="{}" /><label data-sm-radio-button-label id="617913918_7160658950_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913918_7160658950"><span class="radio-button-label-text question-body-font-theme user-generated ">Once in a while</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913918"><input id="617913918_7160658951" aria-labelledby="617913918_7160658951_label" name="617913918" type="radio" role="radio" class="radio-button-input " value="7160658951" aria-checked="{}" /><label data-sm-radio-button-label id="617913918_7160658951_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913918_7160658951"><span class="radio-button-label-text question-body-font-theme user-generated ">Never</span></label></div>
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
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913919"><input id="617913919_7160658959" aria-labelledby="617913919_7160658959_label" name="617913919" type="radio" role="radio" class="radio-button-input " value="7160658959" aria-checked="{}" /><label data-sm-radio-button-label id="617913919_7160658959_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913919_7160658959"><span class="radio-button-label-text question-body-font-theme user-generated ">Debit card</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913919"><input id="617913919_7160658958" aria-labelledby="617913919_7160658958_label" name="617913919" type="radio" role="radio" class="radio-button-input " value="7160658958" aria-checked="{}" /><label data-sm-radio-button-label id="617913919_7160658958_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913919_7160658958"><span class="radio-button-label-text question-body-font-theme user-generated ">Credit card</span></label></div>
                            </div>
                          </div>
                          <div class="answer-option-colanswer-option-col-2">
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913919"><input id="617913919_7160658960" aria-labelledby="617913919_7160658960_label" name="617913919" type="radio" role="radio" class="radio-button-input " value="7160658960" aria-checked="{}" /><label data-sm-radio-button-label id="617913919_7160658960_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913919_7160658960"><span class="radio-button-label-text question-body-font-theme user-generated ">PayPal</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913919"><input id="617913919_7160658961" aria-labelledby="617913919_7160658961_label" name="617913919" type="radio" role="radio" class="radio-button-input " value="7160658961" aria-checked="{}" /><label data-sm-radio-button-label id="617913919_7160658961_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913919_7160658961"><span class="radio-button-label-text question-body-font-theme user-generated ">Google Checkout</span></label></div>
                            </div>
                          </div>
                          <div class="other-answer-container other-answer-option-container">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913919"><input id="617913919_7160658964" aria-labelledby="617913919_7160658964_label" name="617913919" type="radio" role="radio" class="radio-button-input " value="7160658964" aria-checked="{}" data-other-answer /><label data-sm-radio-button-label id="617913919_7160658964_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913919_7160658964"><span class="radio-button-label-text question-body-font-theme user-generated ">Other (please specify)</span></label></div><input id="617913919_other" name="617913919_other" type="text" class="text other-answer-text" size="50" aria-label="Other (please specify)" data-other-text />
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
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658969" aria-labelledby="617913920_7160658969_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658969" aria-checked="{}" /><label data-sm-radio-button-label id="617913920_7160658969_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658969"><span class="radio-button-label-text question-body-font-theme user-generated ">eBay</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658973" aria-labelledby="617913920_7160658973_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658973" aria-checked="{}" /><label data-sm-radio-button-label id="617913920_7160658973_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658973"><span class="radio-button-label-text question-body-font-theme user-generated ">Amazon Marketplace</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658970" aria-labelledby="617913920_7160658970_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658970" aria-checked="{}" /><label data-sm-radio-button-label id="617913920_7160658970_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658970"><span class="radio-button-label-text question-body-font-theme user-generated ">craigslist</span></label></div>
                            </div>
                          </div>
                          <div class="answer-option-colanswer-option-col-2">
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658972" aria-labelledby="617913920_7160658972_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658972" aria-checked="{}" /><label data-sm-radio-button-label id="617913920_7160658972_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658972"><span class="radio-button-label-text question-body-font-theme user-generated ">eBid</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658971" aria-labelledby="617913920_7160658971_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658971" aria-checked="{}" /><label data-sm-radio-button-label id="617913920_7160658971_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658971"><span class="radio-button-label-text question-body-font-theme user-generated ">uBid</span></label></div>
                            </div>
                            <div class="answer-option-cell">
                              <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658974" aria-labelledby="617913920_7160658974_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658974" aria-checked="{}" /><label data-sm-radio-button-label id="617913920_7160658974_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658974"><span class="radio-button-label-text question-body-font-theme user-generated ">Google Product Search</span></label></div>
                            </div>
                          </div>
                          <div class="other-answer-container other-answer-option-container">
                            <div data-sm-radio-button class="radio-button-container " aria-labelledby="question-title-617913920"><input id="617913920_7160658977" aria-labelledby="617913920_7160658977_label" name="617913920" type="radio" role="radio" class="radio-button-input " value="7160658977" aria-checked="{}" data-other-answer /><label data-sm-radio-button-label id="617913920_7160658977_label" class="answer-label radio-button-label no-touch touch-sensitive clearfix" for="617913920_7160658977"><span class="radio-button-label-text question-body-font-theme user-generated ">Other (please specify)</span></label></div><input id="617913920_other" name="617913920_other" type="text" class="text other-answer-text" size="50" aria-label="Other (please specify)" data-other-text />
                          </div>
                        </div>
                      </fieldset>
                    </div>
                  </div><button id="617913920-ok" class="new-button ok-button user-generated notranslate hide" type="submit">OK</button>
                </div>
              </div>
              <div class="survey-submit-actions center-text clearfix"><button type="submit" data-submit-page-button class="btn small done-button survey-page-button user-generated notranslate">DONE</button>
              </div>
            </div>


            <input type="hidden" id="survey_data" name="survey_data" value="4FoTYerhlqpl9PSGmuD5IbEFSzB2G86C7XCJUaIshr_2F_2FswLj_2BjpXHY0c7AkDYj1gX_2Fj2KgCMtGJACE7_2BXx2tj8_2F1793GVu0DN47RDLgDu11D5fZjZ5_2FznP4MmWIBKWKU63SdbNYO4N_2BGTlgA72L_2B2KXe8ZONHFmYrd1unqIna5pSFvK6D_2FoBlN4C7VKo8Mjt_2BNgBx6WeMX0tDUyEas_2FPIhool1B_2BokEsSDnF2WjV5HPQf4VY8c0DJoXl_2FA4FoWp4ohKAhfruYkitZsPna_2FzBipnXWla4ZCONKLHQzl6EWxX3wtizSf5RXNEvXkXS8n3dn9YdyBhi_2BS_2FHI_2BNcBPb0OOiiSTAwLUJNwOwTyRIE2UmZfiDhTtJZ_2BoIUrLRzSjAy2xGHBX74OF_2FW57KHxIX9q0S1TocISQZg0HqR0jK1sdiSh1GNANN_2FQawLrYx9ds4D4p_2FboxiHuI9nptrftJAGoa_2FVD7_2Bwl3l8_2BOs7JHoSSazTWbYOcbRC_2F9sgOh15UhEIwLBwTBb8o_2FcuD2F1N47agvqDnGnuh_2Bm_2FLkxJTqmq94mWT_2BYqum_2FjS3PCzA9LTZ2d" />
            <input type="hidden" data-response-quality id="response_quality_data" name="response_quality_data" value="{}" /><input type="hidden" id="is_previous" name="is_previous" value="false" /><input type="hidden" id="disable_survey_buttons_on_submit" name="disable_survey_buttons_on_submit" value="" />

          </form>
        </article>
      </div>
    </div>
  </div>
</div>


@endsection
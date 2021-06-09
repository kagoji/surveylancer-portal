<?php


/*################
# Portal Home
##################*/

#HomePage

Route::get('/','HomeController@homePage')->name('homePage');
Route::get('/home','HomeController@homePage')->name('homePage');

#404
Route::get('/404','HomeController@index_404')->name('404');

#SurveyListByCategory
Route::get('/survey','HomeController@surveyListPage')->name('surveyListPage');
Route::get('/survey/{category_name}','HomeController@surveyListPage');

#NewsPage
Route::get('/news','HomeController@newsPage')->name('news');
Route::get('/survey-news-details/{news_id}','HomeController@newsDetailsPage')->name('NewsDetails');

#howtolearn
Route::get('/how-to-learn','HomeController@howToLearnPage')->name('how_to_learn');

#about_us aboutUsPage
Route::get('/about-us','HomeController@aboutUsPage')->name('about_us');

#Reward
Route::get('/reward','HomeController@rewardPage')->name('reward');

#404Page
Route::get('/404','HomeController@index_404')->name('404');

#LoginPage
Route::get('/survey-login','AuthController@loginPage')->name('survey-login');
Route::post('/survey-login','AuthController@authLoginSubmit')->name('survey-login');
Route::get('survey-logout','AuthController@authLogout')->name('survey_logout');
Route::get('/survey-otp', 'AuthController@OtpPage')->name('survey-otp');
Route::post('/survey-otp-send', 'AuthController@OtpSendRequest')->name('survey-otp-send');
Route::post('/survey-otp-verify', 'AuthController@OtpVerifyRequest')->name('survey-otp-verify');
Route::get('/survey-sign-up/{mobile}','AuthController@surveySignUpPage')->name('survey-signUp');
Route::post('/survey-sign-up/participate/{mobile}','AuthController@surveySignUpParticipate');
Route::post('/survey-sign-up/surveyer/{mobile}','AuthController@surveySignUpSurveyer');

#ForgetOTP
Route::get('/survey-forget-otp', 'ForgetAuthController@forgetOtpPage');
Route::post('/survey-forget-otp-send', 'ForgetAuthController@forgetOtpSendRequest');
Route::post('/survey-forget-otp-verify', 'ForgetAuthController@forgetOtpVerifyRequest');
Route::get('/survey-forget-change-password', 'ForgetAuthController@forgetChangePasswordPage');
Route::post('/survey-forget-change-password', 'ForgetAuthController@forgetChangePasswordSubmit');


#Profile
Route::get('/profile','AuthController@profilePage')->name('profile');
Route::post('/profile','AuthController@profileUpdateSubmit')->name('profile');
Route::post('/profile/image/upload','AuthController@profileImageUploadPage')->name('profileImage');
Route::post('/survey/show-details','AuthController@surveyShowDetailsPage');


#QuestionPage
Route::get('/question/{campaign_id}','SurveyController@surveyQuestionPage');
Route::post('/question/answer/anonymous','SurveyController@surveyQuestionSubmitForAnonymous');
Route::post('/question/answer/participate','SurveyController@surveyQuestionSubmitForParticipate');
Route::post('/question/answer/process','SurveyController@surveyQuestionAnswerReceived');

#Zip Code for SignUp
Route::get('get-upozila/{id}','ApiZipCondeController@getUpojilaCodeByDistrictId');
Route::get('get-zip-code/{id}/{id1}','ApiZipCondeController@getZipCodeByDistrictId');

#GiftClaim
Route::get('/survey/giftClaim/{mobile}/{gift_id}','SurveyController@giftClaimRequestSubmit');

#SurveyAssign Project
Route::get('/survey/participate-assign/{campaign_id}/add','SurveyController@surveyParticipateAssignPage');
Route::post('/survey/participate-assign/{campaign_id}/add','SurveyController@surveyParticipateAssignSubmit');
Route::get('/survey/participate-question/{campaign_id}/{participate_type}','SurveyController@surveyParticipateQuestionPage');
Route::post('/survey/participate-assign/question/answer/anonymous','SurveyController@surveyParticipateAssignQuestionSubmitForAnonymous');
Route::post('/survey/participate-assign/question/answer/participate','SurveyController@surveyParticipateAssignQuestionSubmitForParticipate');


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Route::get('/',array('as'=>'home' , 'uses' =>'HomeController@home'));

//START: Cache CLEAR 
Route::get('/all', function() {
$exitCode = Artisan::call('config:clear');
$exitCode = Artisan::call('cache:clear');
$exitCode = Artisan::call('config:cache');

//\Session::put('survey_question_received','121212');
    //session()->put('email', 'jai@gmail.com');
    \Session::forget('user_forget_otp_mobile');
    \Session::flush();
/*if(\Session::has('user_forget_otp_mobile')){
    print_r(\Session::get('user_forget_otp_mobile'));
}else echo "@SSS";*/

    /*$is_visited = \App\Model\CampaignParticipate::where('campaign_participate_mobile', \Auth::user()->user_mobile)
        ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
        ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
        ->orderBy('campaign_participate_tbl.id', 'DESC')
        ->pluck('campaign_tbl.id AS campaign_id');

    echo "<pre>";
    print_r($is_visited);
    foreach ($is_visited as $visited)
        echo($visited);

    echo \App\Model\System::MultiArraySearchForValue(1,$is_visited);

    echo "</pre>";*/


return 'DONE'; //Return anything
})->middleware('web');
//END: Cache CLEAR 

//Route::get('/','HomeController@home')->name('home');
//Route::get('/home','HomeController@home')->name('home');


Route::get('resubmit/{camp_id}/{question_position}/{mbl}','HomeController@resubmit_question_show');
//Route::get('/question/{id}','HomeController@Visitor_question_show');
//#Route::get('/Surveylancer_wants_to_know_your_opinion/{id}','HomeController@Visitor_question_show');

Route::get('/question/{camp_id}/{is_disclose}','HomeController@participate_question_show');
Route::get('/anonymous/{camp_id_ano}/{is_disclose}/{mobile}','HomeController@anonymous_question_show');

Route::get('todo','HomeController@todo_index')->name('todo');
Route::get('404','HomeController@index_404')->name('404');

//Route::get('survey','HomeController@survey_index_login')->name('survey');
//Route::get('survey/{category_name}','HomeController@survey_index_login');

Route::get('/ParticipateAdd_Assign/{survey_id}','HomeController@ParticipateAdd_Assign');

Route::POST('/ParticipateAddAndAssign','HomeController@ParticipateAddAndAssign');

//Route::get('profile','HomeController@profile')->name('profile');
//Route::get('reward','HomeController@reward_page')->name('reward');

//Route::get('news','HomeController@news_index')->name('news');
//Route::get('about_us','HomeController@about_us_index')->name('about_us');

Route::get('surveydetails','HomeController@surveydetails_index')->name('surveydetails');

//Not use
Route::get('surveyquestion','HomeController@surveyquestion_index')->name('surveyquestion');

//Route::get('surveynewsdetails/{id}','HomeController@surveynewsdetails_index')->name('surveynewsdetails');
//Route::get('surveyer_login','HomeController@surveyer_login_index')->name('surveyer_login');

//Route::get('surveyer_signUp/{mobile?}','HomeController@surveyer_signUp_index')->name('surveyer_signUp');

//Zip Code for Profile
Route::get('get-upozila-ForProfile/{id}','ApiZipCondeController@getUpojilaCodeByDistrictIdForProfile');
Route::get('get-zip-code-ForProfile/{id}/{id1}','ApiZipCondeController@getZipCodeByDistrictIdForProfile');

Route::get('forgotpassword/{mobile?}','HomeController@forgotpassword')->name('forgotpassword');


Route::POST('apilogin','apiAuthController@index');
//Route::get('surveyer_logout','apiAuthController@logout')->name('surveyer_logout');

Route::POST('apipasswordchange','apiAuthController@api_passwordchange_index');

Route::POST('apisignup','apiAuthController@checkSignUp');

Route::POST('/participateQuestionAnswerStore','apiAuthController@participateQuestionAnswerStore');

Route::POST('/resubmitQuestionAnswerStore','apiAuthController@resubmitQuestionAnswerStore');

Route::get('/VisitorQuestionAnswerStore','apiAuthController@VisitorQuestionAnswerPage');

Route::POST('/VisitorQuestionAnswerSubmit','apiAuthController@VisitorQuestionAnswerSubmit');

Route::get('/AnonymousStore','apiAuthController@AnonymousStoreFunction');

#//Route::POST('/AnonymousQuestionAnswerStore','apiAuthController@AnonymousQuestionAnswerStore');

//Route::POST('profileUpdate','apiAuthController@profileUpdate');

//Route::POST('profileImageUpdated', 'apiAuthController@profileImageUpdated');


Route::get('/giftClaim/{mbl}/{gift_id}/{typ}','HomeController@giftClaim');

Route::post('/show-detailse','HomeController@show_detailse');

Route::post('emailAdd','HomeController@emailAdd_function');

Auth::routes();

// <!-- Route::get('/home', 'HomeController@index')->name('home');

// Auth::routes();

// Route::get('/home', 'HomeController@index')->name('home'); -->



#Sign-Up OTP Confirmation
Route::get('/otp/verification', array('as' => 'OTP Verification', 'desc'=>'view & detail', 'uses' => 'FirebaseController@OTPVerification'));

Route::get('final/redirect/page-{number}', array('as' => 'Final Redirect Page', 'desc'=>'view & detail', 'uses' => 'FirebaseController@FinalRedirectPage'));

Route::get('all/category', array('as' => 'All Category', 'uses' => 'HomeController@survey_category'));
#Forgot password OTP Confirmation
Route::get('/otp/verifications', array('as' => 'OTP Verification', 'desc'=>'view & detail', 'uses' => 'FirebaseController@OTPVerification_pass'));

Route::get('finals/redirect/page-{number}', array('as' => 'Final Redirect Page', 'desc'=>'view & detail', 'uses' => 'FirebaseController@FinalRedirectPage_pass'));

#START: Titu Sir OTP
	Route::get('otp', 'HomeController@otp');
	Route::post('otp_send', 'HomeController@otp_send');
	Route::get('otp_send_view', 'HomeController@otp_send_view')->name('otp_send_view');
	Route::post('otp_verefy', 'HomeController@otp_verefy');
#END: Titu Sir OTP

#START:Forgot Password
	Route::get('ForgetPasswordOTP', 'otpChannel@ForgetPasswordOTP');
	Route::post('ForgetPasswordOTP_send', 'otpChannel@ForgetPasswordOTP_send');
	Route::get('ForgetPasswordOTP_send_view', 'otpChannel@ForgetPasswordOTP_send_view')->name('ForgetPasswordOTP_send_view');
	Route::post('ForgetPasswordOTP_verefy', 'otpChannel@ForgetPasswordOTP_verefy');
#END:Forgot Password

#testing
Route::get('test', 'HomeController@test01');


Route::get('/hello',function (){
    return "Hello Testing";
});


//////sub-menu
Route::get('products-tour','sub_menu@products_tour')->name('products-tour');
Route::get('enterprise','sub_menu@enterprise')->name('enterprise');
Route::get('integrations','sub_menu@integrations')->name('integrations');
Route::get('audience','sub_menu@audience')->name('audience');
Route::get('cx','sub_menu@cx')->name('cx');
Route::get('engage','sub_menu@engage')->name('engage');
Route::get('usabilla','sub_menu@usabilla')->name('usabilla');
Route::get('techValidate','sub_menu@techValidate')->name('techValidate');
Route::get('sub-menu-apply','sub_menu@sub_menu_apply')->name('sub-menu-apply');
Route::get('wufoo','sub_menu@wufoo')->name('wufoo');
Route::get('getfeedback','sub_menu@getfeedback')->name('getfeedback');

Route::get('sustomer-satisfaction','sub_menu@customer_satisfaction');
Route::get('customer-loyalty','sub_menu@customer_loyalty');
Route::get('event-surveys','sub_menu@event_surveys');

Route::get('employee-engagement','sub_menu@employee_engagement');
Route::get('job-satisfaction','sub_menu@job_satisfaction');
Route::get('HR-surveys','sub_menu@HR_surveys');


Route::get('market-research','sub_menu@market_researchs');
Route::get('opinion-polls','sub_menu@opinion_polls');
Route::get('concept-testing','sub_menu@concept_testing');

Route::get('customer-feedback','sub_menu@customer_feedback')->name('customer-feedback');
Route::get('employee-feedback','sub_menu@employee_feedback')->name('employee-feedback');
Route::get('market-research','sub_menu@market_research')->name('market-research');
Route::get('customer-experience-solutions','sub_menu@customer_experience_solutions')->name('customer-experience-solutions');
Route::get('hr-solutions','sub_menu@hr_solutions')->name('hr-solutions');
Route::get('marketing-solutions','sub_menu@marketing_solutions')->name('marketing-solutions');
Route::get('education-solutions','sub_menu@education_solutions')->name('education-solutions');



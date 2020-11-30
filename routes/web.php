<?php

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
Route::get('/','HomeController@home')->name('home');
Route::get('/home','HomeController@home')->name('home');


Route::get('resubmit/{camp_id}/{question_position}/{mbl}','HomeController@resubmit_question_show');
Route::get('/Surveylancer wants to khow your opinion/{id}','HomeController@Visitor_question_show');

Route::get('/question/{camp_id}/{is_disclose}','HomeController@participate_question_show');
Route::get('/anonymous/{camp_id_ano}/{is_disclose}/{mobile}','HomeController@anonymous_question_show');

// Route::get('survey','HomeController@survey_index')->name('survey');

Route::get('todo','HomeController@todo_index')->name('todo');
Route::get('404','HomeController@index_404')->name('404');

Route::get('survey','HomeController@survey_index_login')->name('survey');
Route::get('survey/{category_name}','HomeController@survey_index_login');

Route::get('/ParticipateAdd_Assign/{survey_id}','HomeController@ParticipateAdd_Assign');

Route::POST('/ParticipateAddAndAssign','HomeController@ParticipateAddAndAssign');

// Route::get('/surveyquestion_form/{survey_id}','HomeController@surveyquestion_form');

Route::get('profile','HomeController@profile')->name('profile');
Route::get('reward','HomeController@reward_page')->name('reward');


Route::get('news','HomeController@news_index')->name('news');
Route::get('about_us','HomeController@about_us_index')->name('about_us');
# testing
// Route::get('profile','HomeController@profile_index')->name('profile');

Route::get('rewardPage','HomeController@reward_index')->name('rewardPage');

Route::get('surveydetails','HomeController@surveydetails_index')->name('surveydetails');

//Not use
Route::get('surveyquestion','HomeController@surveyquestion_index')->name('surveyquestion');

Route::get('surveynewsdetails/{id}','HomeController@surveynewsdetails_index')->name('surveynewsdetails');
Route::get('surveyer_login','HomeController@surveyer_login_index')->name('surveyer_login');

Route::get('surveyer_signUp/{mobile?}','HomeController@surveyer_signUp_index')->name('surveyer_signUp');
Route::get('get-upozila/{id}','ApiZipCondeController@getUpojilaCodeByDistrictId');
Route::get('get-zip-code/{id}/{id1}','ApiZipCondeController@getZipCodeByDistrictId');

Route::get('forgotpassword/{mobile?}','HomeController@forgotpassword')->name('forgotpassword');


Route::POST('apilogin','apiAuthController@index');
Route::get('surveyer_logout','apiAuthController@logout')->name('surveyer_logout');

Route::POST('apipasswordchange','apiAuthController@api_passwordchange_index');
// Route::get('/apilogin', function () {
//     return 22;
// });
Route::POST('apisignup','apiAuthController@checkSignUp');
Route::get('category_count','apiAuthController@category_count');
Route::get('getCategoryCampaignInfo','apiAuthController@getCategoryCampaignInfo');
// Route::get('getCampaignQuestionInfo','apiAuthController@getCampaignQuestionInfo'); #Testing
Route::POST('/participateQuestionAnswerStore','apiAuthController@participateQuestionAnswerStore');

Route::POST('/resubmitQuestionAnswerStore','apiAuthController@resubmitQuestionAnswerStore');

Route::get('/VisitorQuestionAnswerStore','apiAuthController@VisitorQuestionAnswerPage');

Route::POST('/VisitorQuestionAnswerSubmit','apiAuthController@VisitorQuestionAnswerSubmit');

Route::get('/AnonymousStore','apiAuthController@AnonymousStoreFunction');

Route::POST('/AnonymousQuestionAnswerStore','apiAuthController@AnonymousQuestionAnswerStore');

Route::POST('profileUpdate','apiAuthController@profileUpdate');
Route::POST('profileImageUpdate','apiAuthController@profileImageUpdate');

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

#Titu Sir OTP
Route::get('otp', 'HomeController@otp');
Route::post('otp_send', 'HomeController@otp_send');
Route::post('otp_verefy', 'HomeController@otp_verefy');

#testing
Route::get('test', 'HomeController@test01');


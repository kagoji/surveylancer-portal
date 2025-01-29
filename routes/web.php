<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;


/*################
# Portal Home
##################*/

#HomePage

Route::get('/','HomeController@homePage')->name('homePage');
Route::get('/home','HomeController@homePage')->name('homePage');

#404
Route::get('/404','HomeController@index_404')->name('404');

#SurveyListByCategory --13-01-2025
// Route::get('/survey','HomeController@surveyListPage')->name('surveyListPage');
// Route::get('/survey/{category_name}','HomeController@surveyListPage')->name('surveyListCatPage');

#NewsPage
Route::get('/news','HomeController@newsPage')->name('news');
Route::get('/survey-news-details/{news_id}','HomeController@newsDetailsPage')->name('NewsDetails');

#howtolearn
Route::get('/how-to-learn','HomeController@howToLearnPage')->name('how_to_learn');

#about_us aboutUsPage
Route::get('/about-us','HomeController@aboutUsPage')->name('about_us');

#about_us aboutUsPage
Route::get('/our-service','HomeController@ourServicePage')->name('our_service');

#privacyPolicy Page
Route::get('/privacy-policy','HomeController@privacyPolicyPage')->name('privacyPolicy');

#Reward
Route::get('/reward','HomeController@rewardPage')->name('reward');

#404Page
Route::get('/404','HomeController@index_404')->name('404');

#LoginPage
Route::get('/survey-login','AuthController@loginPage')->name('survey-login');
Route::post('/survey-login','AuthController@authLoginSubmit')->name('survey-login');
Route::get('survey-logout','AuthController@authLogout')->name('survey_logout');
Route::get('/survey-otp', 'AuthController@OtpPage')->name('survey-otp');
Route::get('/otp-time-review', 'AuthController@OtpTimeReview')->name('otp-time-review');
Route::get('/survey-otp-another', 'AuthController@OtpAnotherNumber')->name('survey-otp-another');
Route::post('/survey-otp-send', 'AuthController@OtpSendRequest')->name('survey-otp-send');
Route::post('/survey-otp-verify', 'AuthController@OtpVerifyRequest')->name('survey-otp-verify');
Route::get('/survey-sign-up/{mobile}','AuthController@surveySignUpPage')->name('survey-signUp');
Route::post('/survey-sign-up/participate/{mobile}','AuthController@surveySignUpParticipate');
Route::post('/survey-sign-up/surveyer/{mobile}','AuthController@surveySignUpSurveyer');
Route::get('cv-builder-logout','AuthController@cvBuilderLogout')->name('cv_builder_logout');

#ForgetOTP
Route::get('/survey-forget-otp', 'ForgetAuthController@forgetOtpPage');
Route::post('/survey-forget-otp-send', 'ForgetAuthController@forgetOtpSendRequest');
Route::post('/survey-forget-otp-verify', 'ForgetAuthController@forgetOtpVerifyRequest');
Route::get('/otp-time-count', 'ForgetAuthController@OtpTimeCount')->name('otp-time-count');
Route::get('/survey-forget-change-password', 'ForgetAuthController@forgetChangePasswordPage');
Route::post('/survey-forget-change-password', 'ForgetAuthController@forgetChangePasswordSubmit');


#Profile
Route::get('/profile','AuthController@profilePage')->name('profile');
Route::post('/profile','AuthController@profileUpdateSubmit')->name('profile');
Route::post('/profile/image/upload','AuthController@profileImageUploadPage')->name('profileImage');
Route::post('/survey/show-details','AuthController@surveyShowDetailsPage');


#QuestionPage
Route::get('/question/{campaign_id}','SurveyController@question')->name('surveyQuestionPage');
Route::post('/question/answer/anonymous','SurveyController@surveyQuestionSubmitForAnonymous');
Route::post('/question/answer/participate','SurveyController@surveyQuestionSubmitForParticipate');
Route::post('/question/answer/process','SurveyController@surveyQuestionAnswerReceived');
Route::post('/save-audio','SurveyController@saveAudio');


#Conditional Question
Route::get('/question/constraint/{campaign_id}','SurveyController@surveyConstraintQuestionPage')->name('surveyQuestionPage');
Route::post('/question/constraint/answer/process','SurveyController@surveyConstraintAnswerProcess');
Route::get('/question/constraint/answer/submit','SurveyController@surveyConstraintQuestionAnswerSubmit');

#HiddenCampaign
Route::get('/question/classified/{campaign_id}','SurveyController@surveyClassifiedQuestionPage');


#Zip Code for SignUp
Route::get('get-upozila/{district}','ApiZipCondeController@getUpojilaCodeByDistrictId');
Route::get('get-postcode/{district}','ApiZipCondeController@getPostalCodeByDistrictId');
Route::get('get-zip-code/{upazila}/{district}','ApiZipCondeController@getZipCodeByDistrictId');

##Zip Code for Profile
Route::get('get-upozila-ForProfile/{district}','ApiZipCondeController@getUpojilaCodeByDistrictIdForProfile');
Route::get('get-zip-code-ForProfile/{upazila}/{district}','ApiZipCondeController@getZipCodeByDistrictIdForProfile');

#GiftClaim
Route::get('/survey/giftClaim/{mobile}/{gift_id}','SurveyController@giftClaimRequestSubmit');

#SurveyAssign Project
Route::get('/survey/participate-assign/{campaign_id}/add','SurveyController@surveyParticipateAssignPage');
Route::post('/survey/participate-assign/{campaign_id}/add','SurveyController@surveyParticipateAssignSubmit');
Route::get('/survey/participate-question/{campaign_id}/{participate_type}','SurveyController@surveyParticipateQuestionPage');
Route::post('/survey/participate-assign/question/answer/anonymous','SurveyController@surveyParticipateAssignQuestionSubmitForAnonymous');
Route::post('/survey/participate-assign/question/answer/participate','SurveyController@surveyParticipateAssignQuestionSubmitForParticipate');

#Email Subscriber
Route::post('/survey/email-subscriber/add','HomeController@surveyEmailSubscriberAdd');

#ToDO
Route::get('/todo','HomeController@todoPage')->name('todo');

#App Survey Question
Route::get('/app-campaign-question/user-{user_id}/campaign-{campaign_id}','SurveyController@AppSurveyQuestionPage');
Route::post('/app-campaign-question/submit','SurveyController@AppSurveyQuestionSubmit');
Route::get('/app-campaign-question/redirect','SurveyController@appSurveyQuestionRedirectPage');


Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    echo "OK";
});
Route::get('/config-cache', function() {
    Artisan::call('config:cache');
    echo "OK";
});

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


   //$campaign_id =33;

    //$campaign_id=base64_encode('parti_'.$campaign_id)."K";

//     echo base64_decode('bWF6XzI4NTA2');
// dd();
//     $participate_registration_confirm = array(

//         'participate_mobile' => "9999999999",
//         'participate_total_earn_points' => 1000000,
//     );

    //$participate_registration_info = \DB::table('participate_tbl')->insertGetId($participate_registration_confirm);

    //qprint_r($participate_registration_info);
    $campaign_id='428';
    $campaign_id=base64_encode('maz_'.$campaign_id);
    //$campaign_id = base64_decode($campaign_id);
    echo $campaign_id;
    dd($campaign_id);

          /*  if (!strpos($campaign_id, "_")) {
                throw new \Exception( 'Invalid Campaign');
            } else {
                $campaign_id = explode("_", $campaign_id)[1];
            }

   echo "###>>".$campaign_id;*/

   //\Session::forget('constraint_all_question_answer_data');


  // echo \Session::getId();
  // echo System::DeviceMacAddress();


// $exitCode = Artisan::call('config:clear');
// $exitCode = Artisan::call('cache:clear');
// $exitCode = Artisan::call('config:cache');

//\Session::put('survey_question_received','121212');
    //session()->put('email', 'jai@gmail.com');
    // \Session::forget('user_forget_otp_mobile');
    // \Session::flush();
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

#START: CV Bulder
// Route::get('/cv/management', function () {
//     return view('cv.index');
// });
Route::get('cv-management', 'CvManagementController@cvManage')->name('cv-management');
Route::post('/cv-submit', 'CvManagementController@cvSubmmit')->name('cv-submit');
Route::post('/cv-update', 'CvManagementController@cvUpdate')->name('cv-update');
Route::get('/cv-detail/{cv_id}', 'CvManagementController@cvDetail')->name('cv-detail');
Route::get('/cv-download/{cv_id}', 'CvManagementController@cvDownload')->name('cv-download');
Route::get('/cv-edit/{cv_id}', 'CvManagementController@cvEdit')->name('cv-edit');
Route::post('/crop-image', 'CvManagementController@cropImage')->name('crop-image');

Route::get('/resume-preview', function () {
    return view('resume-preview1');
});
#END: CV Bulder

Route::get('/user-remove',function(){

    try {
        if(!empty($_GET['mobile'])){

            $mobile = $_GET['mobile'];
            $users= \DB::table('users')->where('user_mobile', $mobile)->delete();
            $participate_tbl= \DB::table('participate_tbl')->where('participate_mobile', $mobile)->delete();
            $surveyer_tbl= \DB::table('surveyer_tbl')->where('surveyer_mobile', $mobile)->delete();
            $campaign_participate_tbl= \DB::table('campaign_participate_tbl')->where('campaign_participate_mobile', $mobile)->delete();
            $campaign_participate_tbl= \DB::table('campaign_participate_tbl')->where('campaign_participate_surveyer_mobile', $mobile)->delete();
            $earn_paid_tbl= \DB::table('earn_paid_tbl')->where('earn_paid_surveyer_mobile', $mobile)->delete();
            $earn_paid_tbl= \DB::table('earn_paid_tbl')->where('earn_paid_participate_mobile', $mobile)->delete();
            $question_answer_tbl= \DB::table('question_answer_tbl')->where('answer_participate_mobile', $mobile)->delete();
            $surveyer_assign_tbl= \DB::table('surveyer_assign_tbl')->where('assign_surveyer_mobile', $mobile)->delete();
            echo "Deleted successfully";
            exit;

            return redirect()->back()->with('message',"Profile deleted successfully");
        }
        return redirect()->back()->with('errormessage',"Please provide valid mobile number");

    } catch (\Exception $e) {
        $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
        return redirect()->back()->with('errormessage',"Something is wrong!");
    }


});


Route::get('/portal-cache-clear',function(){

    try {
        
        $exitCode = Artisan::call('config:cache');
        $exitCode = Artisan::call('cache:clear');
        $exitCode = Artisan::call('view:clear');

        echo "cache clear successfully completed";


    } catch (\Exception $e) {
        $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
        echo $$message;
    }


});


Route::get('/mail-check',function(){
    try{

        $data=[];
        \Mail::send('mails.medico.promo', $data, function($message) {

            $message->to('reza@live-technologies.net', 'Ahmed Reza')->subject('24/7 Health care');
            $message->to('faysal@live-ent.net', 'Kagoji')->subject('24/7 Health care');
            $message->to('nazmul@medico.bio', 'Md. Noman')->subject('24/7 Health care');
            //$message->cc(['milonsarker414@gmail.com','faysal@live-ent.net']);
            $message->cc(['milonsarker414@gmail.com','faysal_cseku@yahoo.com']);
            $message->from('livecheck0733@gmail.com','Medico');

        });
        
        return view('mails.medico.promo', $data);

        echo "Basic Email Sent. Check your inbox.";

        echo "<br> System Email Sent. Check your inbox.";
     
       
    }catch(\Exception $e){
            echo $e->getMessage();
        }
});

//END: Cache CLEAR


/**
 * Servey V2 Question & Answer
 */

#QuestionPage
// Route::get('/question/{campaign_id}','SurveyController@question')->name('surveyQuestionPage');
// Route::post('/question/answer/anonymous','SurveyController@surveyQuestionSubmitForAnonymous');
// Route::post('/question/answer/participate','SurveyController@surveyQuestionSubmitForParticipate');
// Route::post('/question/answer/process','SurveyController@surveyQuestionAnswerReceived');
// Route::post('/save-audio','SurveyController@saveAudio');

#SurveyListByCategory
Route::get('/survey','SurveyControllerV2@surveyListPage')->name('surveyListPage');

#Conditional Question
Route::get('/survey/campaign/question/{campaign_id}','SurveyControllerV2@surveyCampaignQuestionPage')->name('surveyCampaignQuestion');
Route::post('/survey/campaign/answer/process','SurveyControllerV2@surveyCampaignAnswerProcess')->name('surveyCampaignAnserProcess');
Route::get('/survey/campaign/question/answer/submit','SurveyControllerV2@surveyCampaignQuestionAnswerSubmit')->name('surveyCampaignAnserSubmit');

Route::get('/import-campaign-flow',function(){
    try{

        $import_campaign_list= DB::table('campaign_tbl as cp')
        ->leftJoin('campaign_flow_question_tbl as cf','cp.id','=','cf.conditional_question_campaign_id')
        ->where('cp.campaign_status',1)
        ->where('cf.conditional_question_campaign_id',null)
        ->orderBy('cp.id','desc')
        ->take(3)
        ->get();

        dd($import_campaign_list);
     
       
    }catch(\Exception $e){
            echo $e->getMessage();
        }
});

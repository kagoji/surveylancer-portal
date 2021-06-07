<?php

namespace App\Http\Controllers;

use App\Model\CampaignParticipate;
use App\Model\Common;
use App\Model\System;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(Request $request)
    {

        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        System::AccessLogWrite();
    }

    /**
     * Login Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function loginPage()
    {
        try {

            if (\Auth::check()) {

                if (!empty(\Auth::user()->user_role) && (\Auth::user()->user_role == "surveyer" || \Auth::user()->user_role == "participate")) {
                    return redirect('/profile');
                } else {
                    \Auth::logout();
                    return redirect('/survey-login')->with('errormessage', 'Whoops, looks like something went wrong!.');
                }
            } else {
                $data['page_title'] = $this->page_title;
                return view('frontend.pages.surveyer_login' , $data);
            }

        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }
    }

    /**
     * Check Admin Authentication
     * checked validation, if failed redirect with error message
     * checked auth $credentials, if failed redirect with error message
     * checked user type, if "admin" change login status.
     *
     * @param  Request $request
     * @return Response.
     */
    public function authLoginSubmit(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'mobile' => 'required|min:11',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $credentials = [
            'user_mobile' => $request->input('mobile'),
            'password'=>$request->input('password'),
            'status'=> "active"
        ];

        if (\Auth::attempt($credentials)) {

            if (\Session::has('pre_login_url') ) {
                $url = \Session::get('pre_login_url');
                \Session::forget('pre_login_url');
                return redirect($url);
            }elseif((\Auth::user()->user_role == "surveyer" || \Auth::user()->user_role == "participate")) {

                return redirect('/profile')->with('success', 'Logged in successfully!!');

            }else {
                \Auth::logout();
                return redirect('/survey-login')->with('errormessage', 'Whoops, looks like something went wrong!.');
            }
        } else {
            return redirect('/survey-login')->with('errormessage',"Incorrect combinations.Please try again.");
        }
    }

    /**
     * Profile Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function profilePage()
    {
        try {

            if (\Auth::check()) {

                if(\Auth::user()->user_role=='surveyer'){

                    $surveyer_info=\DB::table('surveyer_tbl')
                        ->where('surveyer_tbl.surveyer_mobile', 'LIKE',\Auth::user()->user_mobile)
                        ->join('participate_tbl', 'participate_tbl.participate_mobile', '=', 'surveyer_tbl.surveyer_mobile')
                        ->select('surveyer_tbl.*','participate_tbl.participate_age','participate_tbl.participate_gender','participate_tbl.participate_religion','participate_tbl.participate_occupation','participate_tbl.participate_school','participate_tbl.participate_collage','participate_tbl.participate_university','participate_tbl.participate_family_member','participate_tbl.participate_family_details','participate_tbl.participate_company','participate_tbl.participate_designation')
                        ->first();

                    $data['profile']["surveyerinfo"] = $surveyer_info;
                }else{
                    $participate_info=\DB::table('participate_tbl')
                        ->where('participate_mobile','LIKE',\Auth::user()->user_mobile)
                        ->first();

                    $data['profile']["participateinfo"] = $participate_info;
                }

                if(\Session::has('survey_question_received')){

                    $survey_question_received = \Session::get('survey_question_received');
                    CampaignParticipate::getSessionSubmitQuestionAnswer($survey_question_received);
                }

                $data['assign_history']=null;
                $data['History']=null;

                $data['all_district']= Common::AllDistrict();
                return view('frontend.pages.profile', $data);

            } else {
                return redirect('/survey-login')->with('errormessage',"Please Log In to continue.");
            }

        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }
    }


    /**
     * Profile Logout
     * check auth login, if failed redirect with error message
     * @return Response.
     */
    public function authLogout()
    {
        if (\Auth::check()) {
                \Auth::logout();
                return \Redirect::to('/survey-login');
        }else{
            return \Redirect::to('/')->with('errormessage',"Error logout");
        }
    }
}

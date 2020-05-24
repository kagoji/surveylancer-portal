<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    public function __construct(Request $request)
    {
        $this->page_title = ucfirst($request->route()->getName());
        // \App\System::AccessLogWrite();
    }
    /**
     * Home
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function home()
    {
        $data['page_title'] = $this->page_title;
        return view('home', $data);
    }
    /**
     * Survey Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function survey_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.survey' , $data);
    }
    /**
     * News Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function news_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.news' , $data);
    }
    /**
     * About Us Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function about_us_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.about_us' , $data);
    }
    /**
     * Profile Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function profile_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.profile' , $data);
    }
    /**
     * Reward Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function reward_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.reward' , $data);
    }
    /**
     * SurveyDetails_ Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveydetails_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.surveydetails' , $data);
    }
    /**
     * SurveyQuestion_ Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyquestion_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.surveyquestion' , $data);
    }
    /**
     * surveynewsdetails Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveynewsdetails_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.surveynewsdetails' , $data);
    }
    /**
     * surveyer_login Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyer_login_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.surveyer_login' , $data);
    }
    /**
     * surveyer_signUp_index Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function surveyer_signUp_index()
    {
        $data['page_title'] = $this->page_title;
        return view('frontend.pages.surveyer_signUp' , $data);
    }
}

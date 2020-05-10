<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Notification;
use App\Notifications\contactmsg;

class HomeController extends Controller
{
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
     * News Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function about_us_index()
    {
    	$data['page_title'] = $this->page_title;
    	return view('frontend.pages.about_us' , $data);
    }
    

}

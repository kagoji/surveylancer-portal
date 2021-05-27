<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class sub_menu extends Controller
{
	 private $page_title = 'Page Tile';


    public function products_tour(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.products_tour' , $data);
	    }

    public function enterprise(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.enterprise' , $data);
	    }

    public function integrations(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.integrations' , $data);
	    }

    public function audience(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.audience' , $data);
	    }

    public function cx(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.cx' , $data);
	    }

    public function engage(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.engage' , $data);
	    }

    public function usabilla(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.usabilla' , $data);
	    }

    public function techValidate(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.techValidate' , $data);
	    }

    public function sub_menu_apply(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.sub_menu_apply' , $data);
	    }

    public function wufoo(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.wufoo' , $data);
	    }

    public function getfeedback(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.getfeedback' , $data);
	    }

    public function customer_feedback()
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.customer_feedback' , $data);
	    }

    public function employee_feedback(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.employee_feedback' , $data);
	    }

    public function market_research(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.market_research' , $data);
	    }

    public function customer_experience_solutions(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.customer_experience_solutions' , $data);
	    }

    public function hr_solutions(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.hr_solutions' , $data);
	    }

    public function marketing_solutions(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.marketing_solutions' , $data);
	    }

    public function education_solutions(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.education_solutions' , $data);
	    }

    public function customer_satisfaction(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.customer_satisfaction' , $data);
	    }

    public function customer_loyalty(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.customer_loyalty' , $data);
	    }

    public function event_surveys(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.event_surveys' , $data);
	    }

    public function employee_engagement(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.employee_engagement' , $data);
	    }

    public function job_satisfaction(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.job_satisfaction' , $data);
	    }

    public function HR_surveys(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.HR_surveys' , $data);
	    }

    public function market_researchs(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.market_researchs' , $data);
	    }

    public function opinion_polls(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.opinion_polls' , $data);
	    }

    public function concept_testing(Request $request)
	    {

	      $data['headerActive']='tourActive';
	      $data['page_title'] = $this->page_title;
	      return view('frontend.pages.concept_testing' , $data);
	    }


}

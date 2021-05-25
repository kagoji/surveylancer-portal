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
}

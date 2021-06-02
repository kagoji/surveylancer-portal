<?php

namespace App\Http\Controllers;

use App\Model\CampaignParticipate;
use App\Model\Campaign;
use App\Model\Common;
use App\Model\CurlApiSystem;
use App\Model\News;
use App\Model\System;
use App\Model\Category;
use App\Model\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __construct(Request $request)
    {

        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        System::AccessLogWrite();
    }

    /**
     *  HomePage
     *
     * @param  [string] BearerToken
     * @return [string] profile
     */
    public function homePage(Request $request)
    {
        try {


            #CategoryInfo
            $get_category_info = Cache::remember('home_category_info', 30, function () {
                $category_info = Category::where('category_status', '1')->get();
                return $category_info;
            });
            $data['datas_getCategoryInfo'] = $get_category_info;

            #START SLIDER
            $get_top_slider_info = Cache::remember('home_top_slider_info', 30, function () {


                $all_content = Campaign::where('campaign_tbl.campaign_status', 1)
                    ->where('campaign_tbl.campaign_for', '!=', 'surveyer')
                    ->where('campaign_tbl.is_kiosk', 0)
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_category', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_image', 'category_tbl.id', 'category_tbl.category_name')
                    ->orderBy('campaign_tbl.id', 'DESC')
                    ->take(5)
                    ->get();


                return $all_content;
            });
            $data['top_slider'] = $get_top_slider_info;

            #DataSlider
            $get_campaign_details = Cache::remember('home_campaign_detail', 30, function () {

                $all_content = Campaign::where('campaign_status', 1)
                    ->where('campaign_tbl.is_kiosk', 0)
                    ->where('campaign_tbl.campaign_for', '!=', 'surveyer')
                    ->select('id AS campaign_id', 'campaign_category', 'campaign_title', 'campaign_name', 'campaign_requester_name', 'campaign_start_date', 'campaign_end_date', 'campaign_image', 'campaign_description', 'campaign_target_user', 'campaign_for', 'campaign_status')
                    ->orderBy('id', 'DESC')->get();
                //$all_zone= Zone::where('zone_status',1)->get();
                //$all_district= Common::AllDistrict();

                $response["campaign_info"] = $all_content;
                // $response["zone_info"]=$all_zone;
                //$response["district_info"]=$all_district;

                return $response;
            });


            $data['datas_slider'] = $get_campaign_details;

            #NewsInfo
            $get_news_info = Cache::remember('home_news_info', 30, function () {
                $all_content = News::getAllContent();
                $response["news_info"] = $all_content;
                return $response;
            });
            $data['datas_news'] = $get_news_info;

            #END NEWS

            #CampaignVisited
            $is_visited = [];
            if (\Auth::check()) {
                $is_visited = CampaignParticipate::where('campaign_participate_mobile', \Auth::user()->user_mobile)
                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->orderBy('campaign_participate_tbl.id', 'DESC')
                    ->pluck('campaign_tbl.id AS campaign_id');
            }

            $data['is_visited'] = $is_visited;
            $data['headerActive'] = 'homeActive';
            $data['page_title'] = $this->page_title;

            return view('home', $data);


        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }
    }

    /**
     * Survey List Page
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function surveyListPage(Request $request)
    {
        try {

            #CategoryListWithCount
            $survey_category_list_with_count = Cache::remember('survey_category_list_with_count', 30, function () {

                $category_list = Category::where('category_tbl.category_status', 1)
                    ->leftJoin('campaign_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->Where(function ($query) {
                        $query->where('campaign_tbl.campaign_status', 1)
                            ->where('campaign_tbl.is_kiosk', 0);
                    })
                    ->select(\DB::raw('COUNT(campaign_tbl.id) as total_active_campaign'), 'category_tbl.id as category_id', 'category_tbl.category_name', 'category_tbl.category_image')
                    ->groupBy('category_tbl.id')
                    ->get();
                return $category_list;

            });

            #CampaignVisited
            $is_visited = [];
            if (\Auth::check()) {
                $is_visited = CampaignParticipate::where('campaign_participate_mobile', \Auth::user()->user_mobile)
                    ->join('campaign_tbl', 'campaign_tbl.id', '=', 'campaign_participate_tbl.participate_campaign_id')
                    ->join('category_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->orderBy('campaign_participate_tbl.id', 'DESC')
                    ->pluck('campaign_tbl.id AS campaign_id');
            }


            #CampaignListBYCategory
            $categoryName = $request->category_name;

            if (empty($categoryName)) {
                $categoryName = isset($survey_category_list_with_count[0]->category_name) ? $survey_category_list_with_count[0]->category_name : '';
            }

            $survey_category_campaign = Cache::remember('survey_category_campaign_' . $categoryName, 30, function () use ($categoryName) {

                $campaign_list = Category::where('category_tbl.category_name', 'LIKE', '%' . $categoryName . '%')
                    ->leftJoin('campaign_tbl', 'campaign_tbl.campaign_category', '=', 'category_tbl.id')
                    ->Where(function ($query) {
                        $query->where('campaign_tbl.campaign_status', 1)
                            ->where('campaign_tbl.campaign_for', '!=', 'surveyer')
                            ->where('campaign_tbl.is_kiosk', '!=', '1');
                    })
                    ->select('campaign_tbl.id AS campaign_id', 'campaign_tbl.campaign_category', 'campaign_tbl.campaign_title', 'campaign_tbl.campaign_name', 'campaign_tbl.campaign_requester_name', 'campaign_tbl.campaign_start_date', 'campaign_tbl.campaign_end_date', 'campaign_tbl.campaign_image', 'campaign_tbl.campaign_description', 'campaign_tbl.campaign_target_user', 'campaign_tbl.campaign_for', 'campaign_tbl.campaign_status', 'campaign_tbl.is_disclose', 'category_tbl.category_name', 'category_tbl.id AS category_id')
                    ->orderBy('campaign_tbl.id', 'DESC')
                    ->get();
                return $campaign_list;

            });


            $data['categoryName'] = $categoryName;
            $data['is_visited'] = $is_visited;
            $data['all_category'] = $survey_category_list_with_count;
            $data['categoryContents'] = $survey_category_campaign;
            $data['page_title'] = $this->page_title;

            return view('frontend.pages.survey', $data);


        } catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return redirect('/404')->with('error_message', $message);
        }

    }
}

<?php

namespace App\Console\Commands;

use App\Model\System;
use App\Model\CampaignFlow;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ImportCampaignFlow extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:flow';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import Campaign Flow from Campaign';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        try {

            $import_campaign_list = DB::table('campaign_tbl as cp')
                ->leftJoin('campaign_flow_question_tbl as cf', 'cp.id', '=', 'cf.conditional_question_campaign_id')
                ->where('cp.campaign_status', 1)
                ->where('cf.conditional_question_campaign_id', null)
                ->select('cp.*')
                ->take(1)
                ->orderBy('cp.id', 'desc')
                ->get();
           // dd($import_campaign_list);

            $total_import = 0;
            DB::beginTransaction();
            if (count($import_campaign_list) > 0) {
                echo "\n Import Campaign List:";
                echo "\n ----------------------------------------------------------------------";
                foreach ($import_campaign_list as $key => $campaign) {

                    #GetAllQuestion
                    $all_question = DB::table('question_tbl')->where('question_campaign_id', $campaign->id)->where('question_status', '1')->orderby('question_position', 'asc')->get();

                    if (count($all_question) > 0) {

                        foreach ($all_question as $level => $question) {

                            #CampaignFlowInsert
                            $CampaignFlow = new CampaignFlow();
                            $CampaignFlow->conditional_question_id = $question->id;
                            $CampaignFlow->conditional_question_campaign_id = $question->question_campaign_id;
                            $CampaignFlow->conditional_question_campaign_id = $question->question_campaign_id;
                            $CampaignFlow->conditional_question_level = $level + 1;

                            if ($question->answer_type != 'text') {
                                //option question
                                for ($op = 1; $op <= 11; $op++) {
                                    $options = 'question_option_' . $op;
                                    $options_col = 'question_for_option_' . $op;
                                    $options_name = 'name_of_option_' . $op;
                                    //echo "$Questionary->$options  $op <br>";
                                    if (isset($question->$options) && !empty($question->$options)) {
                                        $CampaignFlow->$options_name = $question->$options;
                                        $CampaignFlow->$options_col = -1;
                                    }
                                }
                            } else {
                                $CampaignFlow->question_for_option_text = 1;
                            }


                            $CampaignFlow->conditional_question_status = 1;
                            $CampaignFlow->conditional_question_created_by = 1;
                            $CampaignFlow->created_at = date('Y-m-d H:i:s');
                            $CampaignFlow->updated_at = date('Y-m-d H:i:s');
                            $CampaignFlow->save();
                        }

                        $total_import++;
                        echo "\n $total_import. Campaign: $campaign->campaign_name".$campaign->campaign_name;
                    }
                }
                echo "\n ----------------------------------------------------------------------";
                echo "\n Total: $total_import";
                echo "\n\n Completed !! Imported campaign flow  successfully";

            } else echo "\n No campaign available to import";

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            echo "\n $message";
        }
    }
}

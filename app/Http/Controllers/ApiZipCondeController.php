<?php

namespace App\Http\Controllers;

use App\Model\Common;
use App\Model\District;
use App\Model\Postcode;
use App\Model\System;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiZipCondeController extends Controller
{

    public function __construct(Request $request)
    {

        $this->page_title = $request->route()->getName();
        $description = \Request::route()->getAction();
        $this->page_desc = isset($description['desc']) ? $description['desc'] : $this->page_title;
        System::AccessLogWrite();
    }

    public function getZipCodeByDistrictId(Request $request)
    {
        try {

           $items= District::where('districts.district_name','LIKE',$request->district)
                    ->leftJoin('postcodes','districts.id','=','postcodes.district_id')
                    ->select('postcodes.postCode')->get();
            ?>
            <div class="col-11 px-0">
                <div id ="zipcodeInput" class="inputField">
                    <label class="inputTitle">Zip Code</label>

                    <select name="surveyer_post_code" id="postal_code_select"
                            class="form-control border-info fas" required>
                        <option value="">Select ZipCode</option>
                        <?php foreach ($items as $item) { ?>
                            <option value="<?php echo $item->postCode; ?>"><?php echo $item->postCode ?></option>
                        <?php } ?>
                    </select>

                </div>
            </div>

            <?php
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }

    public function getZipCodeByDistrictIdForProfile(Request $request)
    {

        try {

            $items= District::where('districts.district_name','LIKE',$request->district)
            ->leftJoin('postcodes','districts.id','=','postcodes.district_id')
            ->select('postcodes.postCode')->get();

            ?>

                <div class="formInfo d-flex align-items-center">
                    <div class="inputLabel">Zip Code</div>
                    <div id ="zipcodeInput" class="userInputField">
                        <select name="surveyer_post_code" id="postal_code_select" class="userInput form-control border-info placeicon">
                        <option value="">Select ZipCode</option>
                            <?php foreach ($items as $item) { ?>
                                <option value="<?php echo $item->postCode; ?>"><?php echo $item->postCode ?></option>
                            <?php } ?>
                        </select>
                    </div>
            </div>

            <?php
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }

    public function getUpojilaCodeByDistrictId(Request $request)
    {
        try {

           $items= District::where('districts.district_name','LIKE',$request->district)
                    ->leftJoin('upazilas','districts.id','=','upazilas.district_id')
                    ->select('upazilas.upazila_name')->get();
            ?>
            <div class="col-11 px-0">
                <div class="inputField">
                    <label class="inputTitle">Upazila</label>

                    <select name="surveyer_zone" id="postal_code_select"
                            class="form-control border-info fas" required onchange="getZipCode(this.value)">
                            <option value="">Select Upazila</option>
                        <?php foreach ($items as $item) { ?>
                            <option value="<?php echo $item->upazila_name; ?>"><?php echo $item->upazila_name ?></option>
                        <?php } ?>
                    </select>

                </div>
            </div>


            <?php
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
    public function getPostalCodeByDistrictId(Request $request)
        {
            try {


               $items= District::where('districts.district_name','LIKE',$request->district)
                        ->leftJoin('upazilas','districts.id','=','upazilas.district_id')
                        ->select('upazilas.upazila_name')->get();

                $items= District::where('districts.district_name','LIKE',$request->district)
                    ->leftJoin('postcodes','districts.id','=','postcodes.district_id')
                    ->select('postcodes.postOffice','postcodes.postCode')->get();

                ?>
                <div class="col-11 px-0">
                    <div class="inputField">
                        <label class="inputTitle">Polish Station</label>

                        <select name="post_code" id="postal_code_select"
                                class="form-control border-info fas">
                                <option value="">Select Polish Station</option>
                            <?php foreach ($items as $item) { ?>
                                <option value="<?php echo $item->postCode; ?>"><?php echo $item->postOffice ?>(<?php echo $item->postCode ?>)</option>
                            <?php } ?>
                        </select>

                    </div>
                </div>


                <?php
            } catch (\Exception $e) {

                return $e->getMessage();
            }
        }

    public function getUpojilaCodeByDistrictIdForProfile(Request $request)
    {

        try {

            /*$items= District::where('districts.district_name','LIKE',$request->district)
            ->leftJoin('upazilas','districts.id','=','upazilas.district_id')
            ->select('upazilas.upazila_name')->get();*/

            $items = isset($request->district)?\DB::table('postcodes')->where('district_id',$request->district)->orderBy('postOffice')->get():'';

            if(count($items)>0) {
                ?>

                <div class="formInfo d-flex align-items-center">
                    <div class="inputLabel">
                        Police Station
                    </div>
                    <div class="userInputField">
                        <!--                        <select name="surveyer_address" id="postal_code_select" class="userInput form-control border-info placeicon" onchange="getZipCodeForProfile(this.value)">-->
                        <select name="surveyer_address" id="postal_code_select"
                                class="userInput form-control border-info placeicon">
                            <option value="">Select Police Station</option>
                            <?php foreach ($items as $item) { ?>
                                <option value="<?php echo $item->postCode; ?>"><?php echo $item->postOffice . '(' . $item->postCode . ')' ?></option>
                            <?php } ?>

                        </select>
                    </div>
                </div>

                <?php
            }else{

                ?>

                <div class="formInfo d-flex align-items-center">
                    <div class="inputLabel">
                        Police Station
                    </div>
                    <div class="userInputField">
                        <select name="surveyer_address" id="postal_code_select"
                                class="userInput form-control border-info placeicon">
                            <option value="">Select Police Station</option>
                        </select>
                    </div>
                </div>

<?php
            }
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
}

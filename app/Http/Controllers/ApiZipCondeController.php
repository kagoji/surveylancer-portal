<?php

namespace App\Http\Controllers;

use App\Model\Common;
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
            
           $result= Common::singlePostcodeInfo($request->id1,$request->id);


            ?>
            <div class="col-11 px-0">
                <div class="inputField">
                    <label class="inputTitle">Zip Code</label>

                    <select name="surveyer_post_code" id="postal_code_select"
                            class="form-control border-info fas" required>
                        <?php foreach ($result as $results) { ?>
                            <option value="<?php echo $results; ?>"><?php echo $results ?></option>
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
            
           $result= Common::singlePostcodeInfo($request->id1,$request->id);
            ?>

                <div class="formInfo d-flex align-items-center">
                    <div class="inputLabel">Zip Code</div>
                    <div class="userInputField">
                        <select name="surveyer_post_code" id="postal_code_select" class="userInput form-control border-info placeicon">
                            <?php foreach ($result as $results) { ?>
                                <option value="<?php echo $results; ?>"><?php echo $results ?></option>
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
            
           $items= Common::upzillaInfo($request->id);


            ?>
            <div class="col-11 px-0">
                <div class="inputField">
                    <label class="inputTitle">Upazila</label>

                    <select name="surveyer_zone" id="postal_code_select"
                            class="form-control border-info fas" required onchange="getZipCode(this.value)">
                        <?php foreach ($items as $item) { ?>
                            <option value="<?php echo $item; ?>"><?php echo $item ?></option>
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
            
           $items= Common::upzillaInfo($request->id);


            ?>

                <div class="formInfo d-flex align-items-center">
                    <div class="inputLabel">
                        Upazila
                    </div>
                    <div class="userInputField">
                        <select name="surveyer_address" id="postal_code_select" class="userInput form-control border-info placeicon" onchange="getZipCodeForProfile(this.value)">

                          <?php foreach ($items as $item) { ?>
                            <option value="<?php echo $item; ?>"><?php echo $item ?></option>
                        <?php } ?>

                        </select>
                </div>
            </div>

            <?php
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
}

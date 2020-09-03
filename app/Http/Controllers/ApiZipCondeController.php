<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiZipCondeController extends Controller
{
    public function getPostalCodeByDistrictId(Request $request)
    {

        try {
            $items = DB::table('tbl_postcodes')->where('district_id', $request->id)->get();

            ?>
            <div class="col-11 px-0">
                <div class="inputField">
                    <label class="inputTitle">Postal Code</label>

                    <select name="surveyer_post_code" id="postal_code_select"
                            class="form-control border-info fas" required>
                        <?php foreach ($items as $item) { ?>
                            <option value="<?php echo $item->id; ?>"><?php echo $item->upazila ." " . $item->postCode . " " . $item->postOffice ?></option>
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

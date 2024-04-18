<?php

namespace App\Http\Controllers;

use App\CvInfo;
use App\EducationInfo;
use App\OtherInfo;
use App\ProfessionalInfo;
use App\ReferanceInfo;
use App\TrainingInfo;
use Illuminate\Http\Request;
use Auth;

class CvManagementController extends Controller
{
    //
    public function __construct(Request $request)
    {
        // $this->page_title = ucfirst($request->route()->getName());
        // \App\System::AccessLogWrite();
    }

    public function cvManage(){
        // $data['headerActive']='about_usActive';
        // $data['page_title'] = $this->page_title;
        // return view('cv.index' , $data);
        if(\Auth::check()){
            $userId = Auth::id();
            $cvDetail = CvInfo::where('user_id', $userId)->first();
            if(isset($cvDetail)){
                return redirect()->route('cv-detail', ['cvId' =>$cvDetail->id]);
            }else{
                return view('cv.index');
            }            
        }else{
            return view('cv.index');
        }        
    }

    public function cvSunmmit(Request $request)
    {
//        echo 'ssdsds';exit;
//        echo '<pre>';
//        print_r($request->input('skill'));
//        print_r($request->all());
//        exit;
//        dd($request);

        if($request->hasFile('profileImage')) {
            $profile_image = $this->imageUpload($request,'profileImage');
        }else{
            $profile_image = '';
        }

        $cvInfo = new CvInfo();
        $cvInfo->fast_name = $request->firstName;
        $cvInfo->last_name = $request->lastName;
        $cvInfo->father_name = $request->fatherName;
        $cvInfo->mother_name = $request->motherName;
        $cvInfo->email = $request->email;
        $cvInfo->phone_number = $request->phoneNumber;
        $cvInfo->date_of_birth = $request->dateOfBirth;
        $cvInfo->gender = $request->gender;
        $cvInfo->religion = $request->religion;
        $cvInfo->marital_status = $request->maritalStatus;
        $cvInfo->nationality = $request->nationality;
        $cvInfo->nid = $request->nationalId;
        $cvInfo->present_address = $request->presentAddress;
        $cvInfo->permanent_address = $request->permanentAddress;
        $cvInfo->user_status = 0;
        $cvInfo->user_profile_image = $profile_image;
        $cvInfo->save();

        $cvId = $cvInfo->id;

        $eduCount = count($request->levelOfEducation);
        for ($i=0;$i<$eduCount;$i++){
            $educationInfo = new EducationInfo();
            $educationInfo->cv_id = $cvId;
            $educationInfo->level_of_education = $request->levelOfEducation[$i];
            $educationInfo->board = $request->board[$i];
            $educationInfo->institute_name = $request->instituteName[$i];
            $educationInfo->result_type = $request->resultType[$i];
            $educationInfo->result = $request->result[$i];
            $educationInfo->passing_year = $request->passingYear[$i];
            $educationInfo->duration = $request->duration[$i];
            $educationInfo->save();
        }


        $professionCount = count($request->companyName);
        for ($j=0;$j<$professionCount;$j++){
            $professionInfo = new ProfessionalInfo();
            $professionInfo->cv_id = $cvId;
            $professionInfo->company_name = $request->companyName[$j];
            $professionInfo->designation = $request->designation[$j];
            $professionInfo->date_of_join = $request->jobStartDate[$j];
            $professionInfo->date_of_leave = $request->jobEndDate[$j];
            $professionInfo->responsibility = $request->keyResponsibility[$j];
            $professionInfo->is_current = '';
            $professionInfo->save();
        }

        $trainingInfo = new TrainingInfo();
        $trainingInfo->cv_id = $cvId;
        $trainingInfo->training_title = $request->trainingTitle;
        $trainingInfo->institute_name = $request->trainingInstituteName;
        $trainingInfo->country = $request->trainingCountry;
        $trainingInfo->topic_cover = $request->trainingCovered;
        $trainingInfo->training_year = $request->trainingYear;
        $trainingInfo->duration = $request->trainingDuration;
        $trainingInfo->location = $request->trainingLocation;
        $trainingInfo->save();


        $refCount = count($request->refFirstName);
        for ($k=0;$k<$refCount;$k++) {
            $referanceInfo = new ReferanceInfo();
            $referanceInfo->cv_id = $cvId;
            $referanceInfo->ref_fast_name = $request->refFirstName[$k];
            $referanceInfo->ref_last_name = $request->refLastName[$k];
            $referanceInfo->ref_designation = $request->refDesignation[$k];
            $referanceInfo->ref_contact_number = $request->refContactNumber[$k];
            $referanceInfo->save();
        }

        $OtherInfo = new OtherInfo();
        $OtherInfo->cv_id = $cvId;
        $OtherInfo->skills = $request->skills;
        $OtherInfo->career_objective = $request->careerObjective;
        $OtherInfo->save();


        if(\Auth::check()){
            $userId = Auth::id();
            CvInfo::where('id', $cvId)
            ->update([
                'user_id' => $userId,
            ]);
            $totalInfo = CvInfo::find($cvId);
            return redirect()->route('cv-detail', ['cvId' =>$cvId]);
        }else{
            // $request->session()->put('key', $cvId);
            session()->put('cv_id', $cvId);
            return redirect()->route('survey-otp');
            // return view('cv.index');
        }    



        $totalInfo = CvInfo::find($cvId);
//        echo '<pre>';
//        print_r($totalInfo->getProfessionInfo) ;
        return redirect()->route('cv-detail', ['cvId' =>$cvId]);

        return view('cv.resume-preview',compact('totalInfo'));

    }

    public function cvEdit($id)
    {
        $totalInfo = CvInfo::find($id);
        return view('cv.cv-edit',compact('totalInfo'));
    }

    public function cvUpdate(Request $request)
    {
//        echo 'ssdsds';exit;
    //    echo '<pre>';
    //    print_r($request->input('skill'));
    //    print_r($request->all());
    //    exit;
//        dd($request);

        if($request->hasFile('profileImage')) {
            $profile_image = $this->imageUpload($request,'profileImage');
        }else{
            $profile_image = '';
        }

        $cvInfo = new CvInfo();
        $cvInfo = CvInfo::find($request->cv_id);
        $cvInfo->fast_name = $request->firstName;
        $cvInfo->last_name = $request->lastName;
        $cvInfo->father_name = $request->fatherName;
        $cvInfo->mother_name = $request->motherName;
        $cvInfo->email = $request->email;
        $cvInfo->phone_number = $request->phoneNumber;
        $cvInfo->date_of_birth = $request->dateOfBirth;
        $cvInfo->gender = $request->gender;
        $cvInfo->religion = $request->religion;
        $cvInfo->marital_status = $request->maritalStatus;
        $cvInfo->nationality = $request->nationality;
        $cvInfo->nid = $request->nationalId;
        $cvInfo->present_address = $request->presentAddress;
        $cvInfo->permanent_address = $request->permanentAddress;
        $cvInfo->user_status = 0;
        $cvInfo->user_profile_image = $profile_image;
        $cvInfo->save();

        $cvId = $cvInfo->id; 
        // echo $request->cv_id;
        // exit;

        $eduCount = count($request->levelOfEducation);
        for ($i=0;$i<$eduCount;$i++){
            if($request->edu_id[$i]==0){
            $educationInfo = new EducationInfo();
            $educationInfo->cv_id = $cvId;
            $educationInfo->level_of_education = $request->levelOfEducation[$i];
            $educationInfo->board = $request->board[$i];
            $educationInfo->institute_name = $request->instituteName[$i];
            $educationInfo->result_type = $request->resultType[$i];
            $educationInfo->result = $request->result[$i];
            $educationInfo->passing_year = $request->passingYear[$i];
            $educationInfo->duration = $request->duration[$i];
            $educationInfo->save();
            }else{
            $educationInfo = new EducationInfo();
            $educationInfo = EducationInfo::find($request->edu_id[$i]);
            $educationInfo->cv_id = $cvId;
            $educationInfo->level_of_education = $request->levelOfEducation[$i];
            $educationInfo->board = $request->board[$i];
            $educationInfo->institute_name = $request->instituteName[$i];
            $educationInfo->result_type = $request->resultType[$i];
            $educationInfo->result = $request->result[$i];
            $educationInfo->passing_year = $request->passingYear[$i];
            $educationInfo->duration = $request->duration[$i];
            $educationInfo->save();

            }
            
        }


        $professionCount = count($request->companyName);
        for ($j=0;$j<$professionCount;$j++){
            if($request->work_id[$j]==0){
            $professionInfo = new ProfessionalInfo();
            $professionInfo->cv_id = $cvId;
            $professionInfo->company_name = $request->companyName[$j];
            $professionInfo->designation = $request->designation[$j];
            $professionInfo->date_of_join = $request->jobStartDate[$j];
            $professionInfo->date_of_leave = $request->jobEndDate[$j];
            $professionInfo->responsibility = $request->keyResponsibility[$j];
            $professionInfo->is_current = '';
            $professionInfo->save();

            }else{
            $professionInfo = new ProfessionalInfo();
            $professionInfo = ProfessionalInfo::find($request->work_id[$j]);
            $professionInfo->cv_id = $cvId;
            $professionInfo->company_name = $request->companyName[$j];
            $professionInfo->designation = $request->designation[$j];
            $professionInfo->date_of_join = $request->jobStartDate[$j];
            $professionInfo->date_of_leave = $request->jobEndDate[$j];
            $professionInfo->responsibility = $request->keyResponsibility[$j];
            $professionInfo->is_current = '';
            $professionInfo->save();

            }
            
        }

        $trainingInfo = new TrainingInfo();
        $trainingInfo = TrainingInfo::where('cv_id', $request->cv_id)->first();
        $trainingInfo->cv_id = $cvId;
        $trainingInfo->training_title = $request->trainingTitle;
        $trainingInfo->institute_name = $request->trainingInstituteName;
        $trainingInfo->country = $request->trainingCountry;
        $trainingInfo->topic_cover = $request->trainingCovered;
        $trainingInfo->training_year = $request->trainingYear;
        $trainingInfo->duration = $request->trainingDuration;
        $trainingInfo->location = $request->trainingLocation;
        $trainingInfo->save();


        $refCount = count($request->refFirstName);
        for ($k=0;$k<$refCount;$k++) {
            if($request->ref_id[$k]==0){
            $referanceInfo = new ReferanceInfo();
            $referanceInfo->cv_id = $cvId;
            $referanceInfo->ref_fast_name = $request->refFirstName[$k];
            $referanceInfo->ref_last_name = $request->refLastName[$k];
            $referanceInfo->ref_designation = $request->refDesignation[$k];
            $referanceInfo->ref_contact_number = $request->refContactNumber[$k];
            $referanceInfo->save();
            }else{
            $referanceInfo = new ReferanceInfo();
            $referanceInfo = ReferanceInfo::find($request->ref_id[$k]);
            $referanceInfo->cv_id = $cvId;
            $referanceInfo->ref_fast_name = $request->refFirstName[$k];
            $referanceInfo->ref_last_name = $request->refLastName[$k];
            $referanceInfo->ref_designation = $request->refDesignation[$k];
            $referanceInfo->ref_contact_number = $request->refContactNumber[$k];
            $referanceInfo->save();
            }           
        }

        $OtherInfo = new OtherInfo();
        $OtherInfo = OtherInfo::where('cv_id', $request->cv_id)->first();
        $OtherInfo->cv_id = $cvId;
        $OtherInfo->skills = $request->skills;
        $OtherInfo->career_objective = $request->careerObjective;
        $OtherInfo->save();



        $totalInfo = CvInfo::find($cvId);
//        echo '<pre>';
//        print_r($totalInfo->getProfessionInfo) ;
        return redirect()->route('cv-detail', ['cvId' =>$cvId]);

        return view('cv.resume-preview',compact('totalInfo'));

    }

    public function CvDetail($cvId){
        $totalInfo = CvInfo::find($cvId);
        return view('cv.resume-preview',compact('totalInfo'));
    }


    private function imageUpload($request,$file_name){
//        return $request->file('question_option_1_image');
        if($request->hasFile($file_name)) {
            $random = rand(1,99);
            $file = $request->file($file_name);
            $fileName = $random.time() . '.' . $file->extension();
            $path = '/cv/common/profile_image/';
            $hostwithHttp = request()->getSchemeAndHttpHost();
            $new_file = $hostwithHttp.'/cv/common/profile_image/'.$fileName;
//        $fileName = time().'.'.$request->dis_file->getClientOriginalName();
            $file->move(public_path($path), $fileName);
        }
        return isset($new_file)?$new_file:'';
//        $currentURL = Request::root();
//        return $file_name = isset($new_file)?$currentURL.'/'.$new_file:'';
    }

    public function cvDownload($id)
    {
        $totalInfo = CvInfo::find($id);
        return view('cv.resume-preview-pdf',compact('totalInfo'));
    }

   
}

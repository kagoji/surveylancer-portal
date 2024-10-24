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
use DB;
use App\Model\System;
use Barryvdh\DomPDF\Facade as PDF;

class CvManagementController extends Controller
{
    //
    public function __construct(Request $request)
    {
        // $this->page_title = ucfirst($request->route()->getName());
        // \App\System::AccessLogWrite();
    }

    public function cvManage(){
        try{
        // $data['headerActive']='about_usActive'; x
        // $data['page_title'] = $this->page_title;
        // return view('cv.index' , $data);
        if(\Auth::check()){
            $userId = Auth::id();
            $cvDetail = CvInfo::where('user_id', $userId)->first();
            if(isset($cvDetail)){
                $enCvId = base64_encode($cvDetail->id);
                return redirect()->route('cv-detail', ['cvId' => $enCvId]);
            }else{
                return view('cv.index');
            }            
        }else{
            return view('cv.index');
        }   
    } catch (\Exception $e) {
        $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
        System::ErrorLogWrite($message);
        return redirect('/404')->with('error_message', $e->getMessage());
    }     
    }

    public function cvSubmmit(Request $request)
    {
        // try{
//        echo 'ssdsds';exit;
    //    echo '<pre>';
    //    print_r($request->input('skill'));
    //    print_r($request->all());
    //    exit;
//        dd($request);

        // if($request->hasFile('profileImage')) {
        //     $profile_image = $this->imageUpload($request,'profileImage');
        // }else{
        //     $profile_image = '';
        // }

        if($request->profileImage) {
            $profile_image = $request->profileImage;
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
            if($request->levelOfEducation[$i]==null){
                continue;
            }
            $educationInfo = new EducationInfo();
            $educationInfo->cv_id = $cvId;
            $educationInfo->level_of_education = $request->levelOfEducation[$i]??'';
            $educationInfo->board = $request->board[$i]??'';
            $educationInfo->institute_name = $request->instituteName[$i]??'';
            $educationInfo->result_type = $request->resultType[$i]??'';
            $educationInfo->result = $request->result[$i]??'';
            $educationInfo->passing_year = $request->passingYear[$i]??'';
            $educationInfo->duration = $request->duration[$i]??'';
            $educationInfo->save();
        }


        $professionCount = count($request->companyName);
        for ($j=0;$j<$professionCount;$j++){
            if($request->companyName[$j]==null){
                continue;
            }
            $professionInfo = new ProfessionalInfo();
            $professionInfo->cv_id = $cvId;
            $professionInfo->company_name = $request->companyName[$j]??'';
            $professionInfo->designation = $request->designation[$j]??'';
            $professionInfo->date_of_join = $request->jobStartDate[$j]??'';
            $professionInfo->date_of_leave = $request->jobEndDate[$j]??'';
            $professionInfo->responsibility = $request->keyResponsibility[$j]??'';
            if( $request->jobEndDate[$j]=='' && $request->jobStartDate[$j]!=''){
                $professionInfo->is_current = 1;
            }else{
                $professionInfo->is_current = 0;
            }   
            $professionInfo->save();
        }

        // if($request->trainingTitle!=''){
        // $trainingInfo = new TrainingInfo();
        // $trainingInfo->cv_id = $cvId;
        // $trainingInfo->training_title = $request->trainingTitle??'';
        // $trainingInfo->institute_name = $request->trainingInstituteName??'';
        // $trainingInfo->country = $request->trainingCountry??'';
        // $trainingInfo->topic_cover = $request->trainingCovered??'';
        // $trainingInfo->training_year = $request->trainingYear??'';
        // $trainingInfo->duration = $request->trainingDuration??'';
        // $trainingInfo->location = $request->trainingLocation??'';
        // $trainingInfo->save();
        // }

        $trainingCount = count($request->trainingTitle);

        for ($l=0;$l<$trainingCount;$l++) {
            if($request->trainingTitle[$l]==null){
                continue;
            }
            $trainingInfo = new TrainingInfo();
            $trainingInfo->cv_id = $cvId;
            $trainingInfo->training_title = $request->trainingTitle[$l]??'';
            $trainingInfo->institute_name = $request->trainingInstituteName[$l]??'';
            $trainingInfo->country = $request->trainingCountry[$l]??'';
            $trainingInfo->topic_cover = $request->trainingCovered[$l]??'';
            $trainingInfo->training_year = $request->trainingYear[$l]??'';
            $trainingInfo->duration = $request->trainingDuration[$l]??'';
            $trainingInfo->location = $request->trainingLocation[$l]??'';
            $trainingInfo->save();
        }


        $refCount = count($request->refFirstName);
        for ($k=0;$k<$refCount;$k++) {
            if($request->refFirstName[$k]==null){
                continue;
            }
            $referanceInfo = new ReferanceInfo();
            $referanceInfo->cv_id = $cvId;
            $referanceInfo->ref_fast_name = $request->refFirstName[$k]??'';
            $referanceInfo->ref_last_name = $request->refLastName[$k]??'';
            $referanceInfo->ref_designation = $request->refDesignation[$k]??'';
            $referanceInfo->ref_contact_number = $request->refContactNumber[$k]??'';
            $referanceInfo->save();
        }

        $OtherInfo = new OtherInfo();
        $OtherInfo->cv_id = $cvId;
        $OtherInfo->skills = $request->skills??'';
        $OtherInfo->career_objective = $request->careerObjective??'';
        $OtherInfo->other_career_objective = $request->careerObjectiveOther??'';
        $OtherInfo->template = $request->resumePreview??'';
        $OtherInfo->save();

        $enCvId = base64_encode($cvId);
            // return redirect()->route('cv-detail', ['cvId' =>$enCvId]);


        if(\Auth::check()){
            $userId = Auth::id();
            CvInfo::where('id', $cvId)
            ->update([
                'user_id' => $userId,
            ]);
            $totalInfo = CvInfo::find($cvId);
            $enCvId = base64_encode($cvId);
            return redirect()->route('cv-detail', ['cvId' =>$enCvId]);
        }else{
            // $request->session()->put('key', $cvId);
            session()->put('cv_id', $cvId);
            return redirect()->route('survey-login');
            // return view('cv.index');
        }   
        // } catch (\Exception $e) {
        //     $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
        //     System::ErrorLogWrite($message);
        //     return redirect('/404')->with('error_message', $e->getMessage());
        // }



        $totalInfo = CvInfo::find($cvId);
//        echo '<pre>';
//        print_r($totalInfo->getProfessionInfo) ;
        $enCvId = base64_encode($cvId);
        return redirect()->route('cv-detail', ['cvId' =>$enCvId]);

        return view('cv.resume-preview',compact('totalInfo'));

    }

    public function cvEdit($id)
    {
        try{
            $cv_id = base64_decode($id);
        $totalInfo = CvInfo::find($cv_id);
        return view('cv.cv-edit',compact('totalInfo'));
    } catch (\Exception $e) {
        $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
        System::ErrorLogWrite($message);
        return redirect('/404')->with('error_message', $e->getMessage());
    }
    }

    public function cvUpdate(Request $request)
    {
        // try{
//        echo 'ssdsds';exit;
    //    echo '<pre>';
    //    print_r($request->input('skill'));
    //    print_r($request->all());
    //    exit;
//        dd($request);

        // if($request->hasFile('profileImage')) {
        //     $profile_image = $this->imageUpload($request,'profileImage');
        // }else{
        //     $profile_image = '';
        // }

        if($request->profileImage) {
            $profile_image = $request->profileImage;
        }else{
            $profile_image = '';
        }

        $cvInfo = new CvInfo();
        $cvInfo = CvInfo::find($request->cv_id);
        $cvInfo->fast_name = $request->firstName??'';
        $cvInfo->last_name = $request->lastName??'';
        $cvInfo->father_name = $request->fatherName??'';
        $cvInfo->mother_name = $request->motherName??'';
        $cvInfo->email = $request->email??'';
        $cvInfo->phone_number = $request->phoneNumber??'';
        $cvInfo->date_of_birth = $request->dateOfBirth??'';
        $cvInfo->gender = $request->gender??'';
        $cvInfo->religion = $request->religion??'';
        $cvInfo->marital_status = $request->maritalStatus??'';
        $cvInfo->nationality = $request->nationality??'';
        $cvInfo->nid = $request->nationalId??'';
        $cvInfo->present_address = $request->presentAddress??'';
        $cvInfo->permanent_address = $request->permanentAddress??'';
        $cvInfo->user_status = 0;
        // if($request->hasFile('profileImage')){
         if($request->profileImage!=''){
        $cvInfo->user_profile_image = $profile_image;
        }
        $cvInfo->save();

        $cvId = $cvInfo->id; 
        // echo $request->cv_id;
        // exit;

        $eduCount = count($request->levelOfEducation);
        for ($i=0;$i<$eduCount;$i++){
            if($request->levelOfEducation[$i]==null){
                continue;
            }
            if($request->edu_id[$i]==0){
            $educationInfo = new EducationInfo();
            $educationInfo->cv_id = $cvId;
            $educationInfo->level_of_education = $request->levelOfEducation[$i]??'';
            $educationInfo->board = $request->board[$i]??'';
            $educationInfo->institute_name = $request->instituteName[$i]??'';
            $educationInfo->result_type = $request->resultType[$i]??'';
            $educationInfo->result = $request->result[$i]??'';
            $educationInfo->passing_year = $request->passingYear[$i]??'';
            $educationInfo->duration = $request->duration[$i]??'';
            $educationInfo->save();
            }else{
            $educationInfo = new EducationInfo();
            $educationInfo = EducationInfo::find($request->edu_id[$i]);
            $educationInfo->cv_id = $cvId;
            $educationInfo->level_of_education = $request->levelOfEducation[$i]??'';
            $educationInfo->board = $request->board[$i]??'';
            $educationInfo->institute_name = $request->instituteName[$i]??'';
            $educationInfo->result_type = $request->resultType[$i]??'';
            $educationInfo->result = $request->result[$i]??'';
            $educationInfo->passing_year = $request->passingYear[$i]??'';
            $educationInfo->duration = $request->duration[$i]??'';
            $educationInfo->save();

            }
            
        }


        $professionCount = count($request->companyName);
        for ($j=0;$j<$professionCount;$j++){
            if($request->companyName[$j]==null){
                continue;
            }
            if($request->work_id[$j]==0){
            $professionInfo = new ProfessionalInfo();
            $professionInfo->cv_id = $cvId;
            $professionInfo->company_name = $request->companyName[$j]??'';
            $professionInfo->designation = $request->designation[$j]??'';
            $professionInfo->date_of_join = $request->jobStartDate[$j]??'';
            $professionInfo->date_of_leave = $request->jobEndDate[$j]??'';
            $professionInfo->responsibility = $request->keyResponsibility[$j]??'';            
            if( $request->jobStartDate[$j]!=null && $request->jobEndDate[$j]==''){
                $professionInfo->is_current = 1;
            }else{
                $professionInfo->is_current = 0;
            }          
            $professionInfo->save();
            }else{
            $professionInfo = new ProfessionalInfo();
            $professionInfo = ProfessionalInfo::find($request->work_id[$j]);
            $professionInfo->cv_id = $cvId;
            $professionInfo->company_name = $request->companyName[$j]??'';
            $professionInfo->designation = $request->designation[$j]??'';
            $professionInfo->date_of_join = $request->jobStartDate[$j]??'';
            $professionInfo->date_of_leave = $request->jobEndDate[$j]??'';
            $professionInfo->responsibility = $request->keyResponsibility[$j]??'';
            // if(isset($request->jobContinue[$j])){
            //     $professionInfo->is_current = $request->jobContinue[$j];
            // } 
            if( $request->jobStartDate[$j]!=null && $request->jobEndDate[$j]==''){
                $professionInfo->is_current = 1;
            }else{
                $professionInfo->is_current = 0;
            }    
            $professionInfo->save();

            }
            
        }

  

        $trainingCount = count($request->trainingTitle);
        for ($l=0;$l<$trainingCount;$l++) {
            if($request->trainingTitle[$l]==null){
                continue;
            }
            if($request->training_id[$l]==0){
                $trainingInfo = new TrainingInfo();
                $trainingInfo->cv_id = $cvId;
                $trainingInfo->training_title = $request->trainingTitle[$l]??'';
                $trainingInfo->institute_name = $request->trainingInstituteName[$l]??'';
                $trainingInfo->country = $request->trainingCountry[$l]??'';
                $trainingInfo->topic_cover = $request->trainingCovered[$l]??'';
                $trainingInfo->training_year = $request->trainingYear[$l]??'';
                $trainingInfo->duration = $request->trainingDuration[$l]??'';
                $trainingInfo->location = $request->trainingLocation[$l]??'';
                $trainingInfo->save();
            }else{
                $trainingInfo = new TrainingInfo();
                $trainingInfo = TrainingInfo::find($request->training_id[$l]);
                $trainingInfo->cv_id = $cvId;
                $trainingInfo->training_title = $request->trainingTitle[$l]??'';
                $trainingInfo->institute_name = $request->trainingInstituteName[$l]??'';
                $trainingInfo->country = $request->trainingCountry[$l]??'';
                $trainingInfo->topic_cover = $request->trainingCovered[$l]??'';
                $trainingInfo->training_year = $request->trainingYear[$l]??'';
                $trainingInfo->duration = $request->trainingDuration[$l]??'';
                $trainingInfo->location = $request->trainingLocation[$l]??'';
                $trainingInfo->save();
            }           
        }


        $refCount = count($request->refFirstName);
        for ($k=0;$k<$refCount;$k++) {
            if($request->refFirstName[$k]==null){
                continue;
            }
            if($request->ref_id[$k]==0){
            $referanceInfo = new ReferanceInfo();
            $referanceInfo->cv_id = $cvId;
            $referanceInfo->ref_fast_name = $request->refFirstName[$k]??'';
            $referanceInfo->ref_last_name = $request->refLastName[$k]??'';
            $referanceInfo->ref_designation = $request->refDesignation[$k]??'';
            $referanceInfo->ref_contact_number = $request->refContactNumber[$k]??'';
            $referanceInfo->save();
            }else{
            $referanceInfo = new ReferanceInfo();
            $referanceInfo = ReferanceInfo::find($request->ref_id[$k]);
            $referanceInfo->cv_id = $cvId;
            $referanceInfo->ref_fast_name = $request->refFirstName[$k]??'';
            $referanceInfo->ref_last_name = $request->refLastName[$k]??'';
            $referanceInfo->ref_designation = $request->refDesignation[$k]??'';
            $referanceInfo->ref_contact_number = $request->refContactNumber[$k]??'';
            $referanceInfo->save();
            }           
        }

        $OtherInfo = new OtherInfo();
        $OtherInfo = OtherInfo::where('cv_id', $request->cv_id)->first();
        $OtherInfo->cv_id = $cvId;
        $OtherInfo->skills = $request->skills??'';
        $OtherInfo->career_objective = $request->careerObjective??'';
        $OtherInfo->other_career_objective = $request->careerObjectiveOther??'';
        $OtherInfo->template = $request->resumePreview??'';
        $OtherInfo->save();



        $totalInfo = CvInfo::find($cvId);
//        echo '<pre>';
//        print_r($totalInfo->getProfessionInfo) ;
        $enCvId = base64_encode($cvId);
        return redirect()->route('cv-detail', ['cvId' =>$enCvId]);

        return view('cv.resume-preview',compact('totalInfo'));
    // } catch (\Exception $e) {
    //     $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
    //     System::ErrorLogWrite($message);
    //     return redirect('/404')->with('error_message', $e->getMessage());
    // }

    }

    public function CvDetail($cvId){
        // try{
            $id = base64_decode($cvId);
        $totalInfo = CvInfo::find($id);


        // print_r($totalInfo);exit;

        if($totalInfo->getOtherInfo->template=='it'){
            return view('cv.resume-preview-it',compact('totalInfo'));
        }elseif($totalInfo->getOtherInfo->template=='account'){
            return view('cv.resume-preview-account',compact('totalInfo'));
        }elseif($totalInfo->getOtherInfo->template=='mechanical'){
            return view('cv.resume-preview-mechanical',compact('totalInfo'));
        }elseif($totalInfo->getOtherInfo->template=='marketing'){
            return view('cv.resume-preview-marketing',compact('totalInfo'));
        }elseif($totalInfo->getOtherInfo->template=='dataEntry'){
            return view('cv.resume-preview-data-entry',compact('totalInfo'));
        }elseif($totalInfo->getOtherInfo->template=='callCenter'){
            return view('cv.resume-preview-call-center',compact('totalInfo'));
        }else{
            return view('cv.resume-preview',compact('totalInfo'));
        }
        
    // } catch (\Exception $e) {
    //     $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
    //     System::ErrorLogWrite($message);
    //     return redirect('/404')->with('error_message', $e->getMessage());
    // }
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

    public function cropImage(Request $request)
    {
        // Check if the request has a file
        if ($request->hasFile('croppedImage')) {
            // Get the uploaded file
            // $image = $request->file('croppedImage');
            $path = $this->imageUpload($request,'croppedImage');
            
            // Save the image to a directory
            // $path = $image->store('images', 'public'); // Adjust storage path as needed
            
            // Respond with the path or any other data
            return response()->json(['success' => true, 'path' => $path]);
        }

        return response()->json(['success' => false, 'message' => 'No image uploaded'], 400);
    }

    public function cvDownload($id)
    {
        // try{

            // $data = [
            //     'title' => 'Sample PDF',
            //     'content' => 'This is a sample PDF generated with Laravel and Dompdf.'
            // ];

            // $cv_id = base64_decode($id);
            // $totalInfo = CvInfo::find($cv_id);
            // $data = [
            //     'title' => 'Sample PDF',
            //     'totalInfo' => $totalInfo,
            //     'content' => 'This is a sample PDF generated with Laravel and Dompdf.'
            // ];
        
            // $pdf = PDF::loadView('pdf.sample', $data);
        
            // return $pdf->download('sample.pdf');

            
            // $cv_id = base64_decode($id);
            // $totalInfo = CvInfo::find($cv_id);

            // $data = [
            //     'totalInfo' => $totalInfo
            // ];
        
            // $pdf = PDF::loadView('cv.resume-preview-pdf', $data);
        
            // return $pdf->download('sample.pdf');
            // return view('cv.resume-preview-pdf',compact('totalInfo'));



            $cv_id = base64_decode($id);
        $totalInfo = CvInfo::find($cv_id);
        if($totalInfo->getOtherInfo->template=='it'){

            // $pdf = PDF::loadView('cv.resume-preview-it-pdf', $totalInfo);
        
            // return $pdf->download('sample.pdf');


            return view('cv.resume-preview-it-pdf',compact('totalInfo'));
        }elseif($totalInfo->getOtherInfo->template=='account'){
            // return view('cv.resume-preview',compact('totalInfo'));
            return view('cv.resume-preview-account-pdf',compact('totalInfo'));
        }elseif($totalInfo->getOtherInfo->template=='mechanical'){
            return view('cv.resume-preview-mechanical-pdf',compact('totalInfo'));
        }elseif($totalInfo->getOtherInfo->template=='marketing'){
            return view('cv.resume-preview-marketing-pdf',compact('totalInfo'));
        }elseif($totalInfo->getOtherInfo->template=='dataEntry'){
            return view('cv.resume-preview-data-entry-pdf',compact('totalInfo'));
        }elseif($totalInfo->getOtherInfo->template=='callCenter'){
            return view('cv.resume-preview-call-center-pdf',compact('totalInfo'));
        }else{
            return view('cv.resume-preview-pdf',compact('totalInfo'));
        }
        // return view('cv.resume-preview-pdf',compact('totalInfo'));
    // } catch (\Exception $e) {
    //     $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
    //     System::ErrorLogWrite($message);
    //     return redirect('/404')->with('error_message', $e->getMessage());
    // }
    }


    

   
}

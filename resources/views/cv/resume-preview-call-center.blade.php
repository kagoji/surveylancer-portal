@extends('cv.layout.master')

@section('content')
<section class="resume-sec-wrp">
  <div class="container">
      <div class="row">
        <div class="col-sm-12">
          <div class="resume-main-block">
             <div class="resume-banner-wrp inline-bg" style="background-image: url('{{ asset('cv/assets/images/banner.png') }}');">
                <h1>Resume</h1>
             </div><!-- End Off resume-banner-wrp -->
              <div class="block-750" style="max-width:1000px;width:100%;margin:0 auto;">
               <div class="resume-preview-wrap" style="padding-top:30px;padding-left:10px">
                  <table class="table">
                    <tbody>
                       <tr class="clearfix">
                         <td class="call-edtry-lft">
                            <div class="call__center__profile">
                              <div class="call-center-data-info">
                                  <h4>{{$totalInfo->fast_name}}</h4>
                                  <h5>{{$totalInfo->last_name}}</h5>
                              </div>
                              <div class="profile-call-info">
                                <img src="{{$totalInfo->user_profile_image??''}}">
                              </div>
                            </div>
                            <div class="personal-info-call-wrap">
                                <h4>Personal</h4>
                                <ul class="clearfix reset-list">
                                    <li>
                                       <span></span/>
                                       <p>Father’s name</p>
                                       <h5>{{$totalInfo->father_name??''}}</h5>
                                    </li>
                                    <li>
                                       <span></span/>
                                       <p>Mother’s name</p>
                                       <h5>{{$totalInfo->mother_name??''}}</h5>
                                    </li>
                                    <li>
                                       <span></span/>
                                      <p>Nationality</p>
                                      <h5>{{$totalInfo->nationality??''}}</h5>
                                    </li>
                                    <li>
                                       <span></span/>
                                       <p>National ID</p>
                                       <h5>{{$totalInfo->nid??''}}</h5>
                                    </li>
                                    <li>
                                       <span></span/>
                                      <p>Religion</p>
                                      <h5>{{$totalInfo->religion??''}}</h5>
                                    </li>
                                </ul>
                            </div>
                            <div class="personal-info-call-wrap">
                                <h4>SKILLS</h4>
                                <ul class="clearfix reset-list">
                                    <li>
                                       <span></span/>
                                       <h5>User Interface</h5>
                                    </li>
                                    <li>
                                       <span></span/>
                                       <h5>Visual Design</h5>
                                    </li>
                                    <li>
                                       <span></span/>
                                      <h5>UI/UX Design</h5>
                                    </li>
                                    <li>
                                       <span></span/>
                                       <h5>Web Design</h5>
                                    </li>
                                </ul>
                            </div>
                            <div class="personal-info-call-wrap contact-call">
                                <h4>CONTACT</h4>
                                <ul class="clearfix reset-list">
                                    <li>
                                       <span></span/>
                                      <p>{{$totalInfo->present_address??''}} <img src="{{asset('cv/assets/images/data-map-icon.svg')}}"></p>
                                    </li>
                                    <li>
                                       <span></span/>
                                       <p>{{$totalInfo->email??''}}  <img src="{{asset('cv/assets/images/data-msg-icon.svg')}}"></p>
                                    </li>
                                    <li>
                                       <span></span/>
                                        <p>{{$totalInfo->phone_number??''}} <img src="{{asset('cv/assets/images/data-phone-Icon.svg')}}"></p>
                                    </li>
                                </ul>
                            </div>
                         </td>
                         <td class="data-edtry-rgt clearfix">
                            <div class="call-center-customer">
                            <span></span>
                              <?php 
                                 $latest_designation = '';
                                 foreach($totalInfo->getProfessionInfo as $profession){
                                 if($profession->company_name==null){
                                    Continue;
                                 }
                                 $latest_designation = $profession->designation;
                                }
                                 ?>

                              <h4>{{$latest_designation}}</h4>
                            </div>
                            @if($totalInfo->getOtherInfo->career_objective!=null)
                            <div class="call-profile__text">
                               <h4>Profile</h4>
                               <p>{{$totalInfo->getOtherInfo->career_objective=='Other'?$totalInfo->getOtherInfo->other_career_objective:$totalInfo->getOtherInfo->career_objective}}</p>
                            </div>
                            @endif
                            <div class="call-experience">
                                <h4>EXPERIENCE</h4>
                                <?php 
                                    $orderProfessionalInfo = $totalInfo->getProfessionInfo->sortByDesc('date_of_join');
                                    
                                    ?>
                                 @foreach($orderProfessionalInfo as $profession)
                                 <?php 
                                 if($profession->company_name==null){
                                    Continue;
                                 }

                                 $latest_designation = $profession->designation;

                                 ?>
                                <ul class="clearfix reset-list">
                                   <li><span>{{$profession->date_of_join?date('Y', strtotime($profession->date_of_join)):''}} - 
                                        
                                    <?php
                                      if($profession->is_current==1){
                                        echo 'Continue';
                                      }else{
                                        if(isset($profession->date_of_leave)){
                                          echo date('Y', strtotime($profession->date_of_leave));
                                        }else{
                                          echo '';
                                        }
                                      }
                                      
                                      
                                      ?></span></li>
                                   <li>
                                       <h5>{{$profession->company_name??''}}</h5>
                                       <h5>{{$profession->designation??''}}</h5>
                                   </li>
                                </ul>
                                @endforeach                                
                            </div>
                            <div class="call-experience" style="margin-top:40px">
                                <h4>Education</h4>
                                @foreach($totalInfo->getEducationInfo as $education)
                                <?php 
                                if($education->institute_name==null){
                                    Continue;
                                }
                                ?>
                                <ul class="clearfix reset-list">
                                   <li><span>{{$education->passing_year??''}}</span></li>
                                   <li>
                                       <h5>{{$education->institute_name??''}}</h5>
                                       <h5 style="font-weight: 400;">{{$education->level_of_education??''}}</h5>
                                       <h5 style="font-weight: 400;">{{$education->result_type??''}}: {{$education->result??''}}</h5>
                                   </li>
                                </ul>
                                @endforeach
                            </div>
                            <?php if(count($totalInfo->getTrainingInfo)>0){
                              ?>
                            <div class="call-experience" style="margin-top:40px">
                                <h4>Training</h4>
                                @foreach($totalInfo->getTrainingInfo as $training)
                                 <?php 
                                 if($training->training_title==null){
                                    Continue;
                                 }
                                 ?>
                                <ul class="clearfix reset-list">
                                   <li><span>{{$training->training_year}}</span></li>
                                   <li>
                                       <h5>{{$training->training_title??''}}</h5>
                                       <h5 style="font-weight: 400;">Institute : {{$training->institute_name??''}}</h5>
                                       <h5 style="font-weight: 400;">Duration : {{$training->duration??''}}</h5>
                                   </li>
                                </ul>
                                @endforeach
                            </div>
                            <?php } ?>
                            <div class="call-experience" style="margin-top:40px">
                                <h4>Reference</h4>
                                @foreach($totalInfo->getReferanceInfo as $key => $referance)
                                 <?php 
                                 if($referance->ref_fast_name==null){
                                    Continue;
                                 }
                                 ?>
                                <ul class="clearfix reset-list">
                                   <li><span>{{$key+1}}</span></li>
                                   <li>
                                       <h5>{{$referance->ref_fast_name.' '.$referance->ref_last_name}}</h5>
                                       <h5 style="font-weight: 400;">{{$referance->ref_designation??''}}</h5>
                                       <h5 style="font-weight: 400;">Contact : {{$referance->ref_contact_number??''}}</h5>
                                   </li>
                                </ul>
                                @endforeach                                
                            </div>
                         </td>
                       </tr>
                    </tbody>
                  </table>
               </div>
               @if(\Auth::check())
               <div class="cv-Continue-btn cv-preview-btn">
                   <a target="_blank" href="/cv-download/{{base64_encode($totalInfo->id)}}"><button id="download-pdfs">Download</button></a>
                   <a style="float: right" href="/cv-edit/{{base64_encode($totalInfo->id)}}"><button>Edit</button></a>
                </div>
                @endif
             </div><!--End Of block-680 -->
          </div><!-- End Of resume-main-block -->
        </div>
      </div>
  </div>    
</section><!-- end of .resume-content-wrp -->
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.2/jspdf.min.js"></script> --}}


@endsection






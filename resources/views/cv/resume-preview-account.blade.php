@extends('cv.layout.master')

@section('content')
<section class="resume-sec-wrp pdf-pd-tp-0">
  <div class="container">
      <div class="row">
        <div class="col-sm-12">
          <div class="resume-main-block">
             <div class="resume-banner-wrp inline-bg" style="background-image: url('{{ asset('cv/assets/images/banner.png') }}');">
                <h1>Resume</h1>
             </div><!-- End Off resume-banner-wrp -->
              <div class="block-750">
               <div class="resume-preview-wrap">
                  <table class="table">
                     <tbody>
                        <tr class="clearfix" style="padding-bottom: 0;">
                          <td class="clearfix account-lft">
                             <table class="table profile-card">
                                <tbody>
                                  <tr class="profile-info">
                                    <td width='100'>
                                      <img src="{{$totalInfo->user_profile_image??''}}">
                                    </td>
                                    <?php 
                                 $latest_designation = '';
                                 foreach($totalInfo->getProfessionInfo as $profession){
                                 if($profession->company_name==null){
                                    Continue;
                                 }
                                 $latest_designation = $profession->designation;
                                }
                                 ?>
                                    <td>
                                      <h5>{{$latest_designation}}</h5>
                                      <h4>{{$totalInfo->fast_name.' '.$totalInfo->last_name}}</h4>
                                    </td>
                                  </tr>
                                  <tr class="account-info">
                                    <td>
                                      <p><img src="{{ asset('cv/assets/images/phone.svg')}}"> {{$totalInfo->phone_number??''}}</p>
                                      <p><img src="{{ asset('cv/assets/images/email.svg')}}"> {{$totalInfo->email??''}}</p>
                                      <p><img src="{{ asset('cv/assets/images/address.svg')}}"> {{$totalInfo->present_address??''}}</p>
                                    </td>
                                  </tr>
                                  @if($totalInfo->getOtherInfo->career_objective!=null)
                                  <tr>
                                    <td class="about-text">
                                      <h4>About me</h4>
                                      <p>{{$totalInfo->getOtherInfo->career_objective=='Other'?$totalInfo->getOtherInfo->other_career_objective:$totalInfo->getOtherInfo->career_objective}}</p>
                                    </td>
                                  </tr>
                                  @endif
                                  <tr>
                                    <td class="personal-info">
                                      <h4>Personal</h4>
                                      <p>Father’s name</p>
                                      <h5>{{$totalInfo->father_name??''}}</h5>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="personal-info">
                                      <p>Mother’s name</p>
                                      <h5>{{$totalInfo->mother_name??''}}</h5>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="personal-info">
                                      <p>Nationality</p>
                                      <h5>{{$totalInfo->nationality??''}}</h5>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="personal-info">
                                      <p>National ID</p>
                                      <h5>{{$totalInfo->nid??''}}</h5>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="personal-info">
                                      <p>Religion</p>
                                      <h5>{{$totalInfo->religion??''}}</h5>
                                    </td>
                                  </tr>
                                  @if($totalInfo->getOtherInfo->skills!=null)
                                  <tr>
                                    <td class="personal-info"><h4 style="margin-bottom: 0;">Skills</h4></td>
                                  </tr>
                                  <?php
                                  if($totalInfo->getOtherInfo->skills==null){
                                    $skill_arr = [];
                                  }else{
                                    $skills= $totalInfo->getOtherInfo->skills;
                                  $skill_arr = explode(",",$skills);
                                  }                                  
                                  ?>
                                  <tr class="skill-text">
                                    @for($l=0;$l<count($skill_arr);$l++)
                                      <td>{{$skill_arr[$l]}}</td>
                                        @endfor
                                    
                                  </tr>
                                  @endif
                                </tbody>
                             </table>
                          </td>
                          <td class="account-rgt">
                            <table class="table">
                              <tbody>
                                <tr class="account-content">
                                  <td>
                                    <h4>Experience</h4>
                                    {{-- <span>2012 – 2015</span>
                                    <h5>UI Designer at Market Studios</h5> --}}
                                  </td>
                                </tr>
                                <?php 
                                    $orderProfessionalInfo = $totalInfo->getProfessionInfo->sortByDesc('date_of_join');
                                    
                                    ?>
                                 @foreach($orderProfessionalInfo as $profession)
                                 <?php 
                                 if($profession->company_name==null){
                                    Continue;
                                 }

                                //  $latest_designation = $profession->designation;

                                 ?>
                                <tr class="account-content">
                                  <td>
                                    {{$profession->date_of_join?date('Y', strtotime($profession->date_of_join)):''}} - 
                                        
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
                                        
                                        
                                        ?>
                                    <h5>{{$profession->designation??''}} at {{$profession->company_name??''}}</h5>
                                  </td>
                                </tr>
                                @endforeach
                                <tr class="account-content">
                                  <td><h4 style="margin-bottom:0">Education</h4></td>
                                </tr>

                                @foreach($totalInfo->getEducationInfo as $education)
                                 <?php 
                                 if($education->institute_name==null){
                                    Continue;
                                 }
                                 ?>                                
                                <tr class="account-content">
                                  <td>
                                    <span>Pssing Year: {{$education->passing_year??''}}</span>
                                    <h5 style="margin-bottom:13px">{{$education->institute_name??''}}</h5>
                                    <p>{{$education->level_of_education??''}}</p>
                                    <p>{{$education->result_type??''}}: {{$education->result??''}}</p>
                                  </td>
                                </tr>
                                @endforeach

                                @if(count($totalInfo->getTrainingInfo)>0)
                                <tr class="account-content">
                                  <td><h4 style="margin-bottom:0">Training</h4></td>
                                </tr>

                                @foreach($totalInfo->getTrainingInfo as $training)
                                 <?php 
                                 if($training->training_title==null){
                                    Continue;
                                 }
                                 ?>
                                <tr class="account-content">
                                  <td>
                                    <span>{{$training->training_year}}</span>
                                    <h5 style="margin-bottom:13px">{{$training->training_title??''}} </h5>
                                    <p>Institute : {{$training->institute_name??''}}</p>
                                    <p>Duration : {{$training->duration??''}}</p>
                                  </td>
                                </tr>
                                @endforeach

                                @endif
                                
                                <tr class="account-content">
                                  <td><h4 style="margin-bottom:0">Reference</h4></td>
                                </tr>

                                @foreach($totalInfo->getReferanceInfo as $key => $referance)
                                <?php 
                                if($referance->ref_fast_name==null){
                                   Continue;
                                }
                                ?>
                                <tr class="account-content">
                                  <td>
                                    <span>{{$key+1}}</span>
                                    <h5 style="margin-bottom:13px">{{$referance->ref_fast_name.' '.$referance->ref_last_name}}</h5>
                                    <p>{{$referance->ref_designation??''}}</p>
                                    <p>Contact : {{$referance->ref_contact_number??''}}</p>
                                  </td>
                                </tr>
                                @endforeach                                
                              </tbody>
                            </table>
                          </td>
                        </tr>
                     </tbody>
                  </table>
               </div>
               @if(\Auth::check())
               <div class="cv-Continue-btn cv-preview-btn">
                <a target="_blank" href="/cv-download/{{base64_encode($totalInfo->id)}}"><button>Download</button></a>
                <a style="float: right" href="/cv-edit/{{base64_encode($totalInfo->id)}}"><button>Edit</button></a>
                </div>
                @endif
             </div><!--End Of block-680 -->
          </div><!-- End Of resume-main-block -->
        </div>
      </div>
  </div>    
</section><!-- end of .resume-content-wrp -->
@endsection






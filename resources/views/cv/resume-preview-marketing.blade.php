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
              <div class="block-750">
               <div class="resume-marketing-wrap">
                  <table class="table">
                     <tbody>
                        <tr class="clearfix" style="padding-bottom: 0;">
                          <td class="clearfix marketing-lft" style="padding:0">
                             <table class="table profile-card" style="border-radius: 0;">
                                <tbody>
                                  <tr class="profile-info marketing-profile-info">
                                    <td>
                                      <img src="{{$totalInfo->user_profile_image??''}}">
                                    </td>
                                    <td>
                                      <h4>{{$totalInfo->fast_name.' '.$totalInfo->last_name}}</h4>
                                      <?php 
                                          $latest_designation = '';
                                          foreach($totalInfo->getProfessionInfo as $profession){
                                          if($profession->company_name==null){
                                              Continue;
                                          }
                                          $latest_designation = $profession->designation;
                                          }
                                      ?>
                                      <h5>{{$latest_designation}}</h5>
                                    </td>
                                  </tr>
                                  <tr class="marketing-info">
                                    <td>
                                      <p>{{$totalInfo->date_of_birth?date('j F, Y', strtotime($totalInfo->date_of_birth)):''}}</p>
                                      <p>{{$totalInfo->phone_number??''}}</p>
                                      <p>{{$totalInfo->email??''}}</p>
                                      <p>{{$totalInfo->present_address??''}}</p>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="personal-info mk-personal-info">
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
                                  <?php if($totalInfo->getOtherInfo->skills!=null){ ?>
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
                                  <tr class="mk-skill-text">
                                    @for($l=0;$l<count($skill_arr);$l++)
                                    <td><i class="fa fa-circle" aria-hidden="true"></i> {{$skill_arr[$l]}}</td>
                                    @endfor                                    
                                  </tr>
                                  <?php } ?>
                                </tbody>
                             </table>
                          </td>
                          <td class="marketing-rgt">
                            <table class="table">
                              <tbody>
                                @if($totalInfo->getOtherInfo->career_objective!=null)
                                <tr class="mk-about-content">
                                  <td>
                                    <h4 class="mk-head-title">
                                        About
                                        <span></span>
                                    </h4>
                                    <p>{{$totalInfo->getOtherInfo->career_objective=='Other'?$totalInfo->getOtherInfo->other_career_objective:$totalInfo->getOtherInfo->career_objective}}</p>
                                  </td>
                                </tr>
                                @endif
                                <tr>
                                  <td style="border-top:0">
                                    <h4 class="mk-head-title">
                                        Education
                                        <span></span>
                                    </h4>
                                  </td>
                                </tr>
                                @foreach($totalInfo->getEducationInfo as $education)
                                 <?php 
                                 if($education->institute_name==null){
                                    Continue;
                                 }
                                 ?>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>Passing Year: {{$education->passing_year??''}}</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>{{$education->institute_name??''}}</h5>
                                    <p>{{$education->level_of_education??''}} | {{$education->result_type??''}}: {{$education->result??''}}</p>
                                  </td>
                                </tr>
                                @endforeach
                                {{-- <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>2018 – 2019</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>Stamford University</h5>
                                    <p>Bachelor of Fine Arts in Graphic Design | GPA: 3.4/4.0</p>
                                  </td>
                                </tr>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>2018 – 2019</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>Stamford University</h5>
                                    <p>Bachelor of Fine Arts in Graphic Design | GPA: 3.4/4.0</p>
                                  </td>
                                </tr> --}}
                                <tr>
                                  <td style="border-top:0">
                                    <h4 class="mk-head-title">
                                        Experience
                                        <span></span>
                                    </h4>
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

                                 $latest_designation = $profession->designation;

                                 ?>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>{{$profession->date_of_join?date('Y', strtotime($profession->date_of_join)):''}} to 
                                        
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
                                        
                                        
                                        ?></span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>{{$profession->company_name??''}}</h5>
                                    <p>{{$profession->designation??''}}</p>
                                  </td>
                                </tr>
                                @endforeach
                                
                                <tr>
                                  <td style="border-top:0">
                                    <h4 class="mk-head-title">
                                        Training
                                        <span></span>
                                    </h4>
                                  </td>
                                </tr>

                                <?php if(count($totalInfo->getTrainingInfo)>0){
                                  ?>
                                  @foreach($totalInfo->getTrainingInfo as $training)
                                  <?php 
                                  if($training->training_title==null){
                                     Continue;
                                  }
                                  ?>

                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>{{$training->training_year}}</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>{{$training->training_title??''}}</h5>
                                    <p>Institute : {{$training->institute_name??''}} | Duration : {{$training->duration??''}}</p>
                                  </td>
                                </tr>
                                @endforeach
                                <?php } ?>                                
                                <tr>
                                  <td style="border-top:0">
                                    <h4 class="mk-head-title">
                                        References
                                        <span></span>
                                    </h4>
                                  </td>
                                </tr>
                                @foreach($totalInfo->getReferanceInfo as $key => $referance)
                                 <?php 
                                 if($referance->ref_fast_name==null){
                                    Continue;
                                 }
                                 ?>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>0{{$key+1}}</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>{{$referance->ref_fast_name.' '.$referance->ref_last_name}}</h5>
                                    <p>{{$referance->ref_designation??''}} | Contact : {{$referance->ref_contact_number??''}}</p>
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
    document.getElementById('download-pdf').addEventListener('click', function() {
        const content = document.getElementById('content');
        html2pdf().from(cvContent).save();
    });
</script>
@endsection






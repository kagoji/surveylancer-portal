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
                <div class="motor-technician-banner inline-bg" style="background-image: url('{{ asset('cv/assets/images/motor-technician-banner.png') }}');"></div>
               <div class="resume-preview-wrap" style="padding-top: 0;">
                  <table class="table">
                    <tbody>
                      <tr style="padding-bottom:15px">
                        <td style="display: block;">
                          <div class="mt-personal-img">
                             <img src="{{$totalInfo->user_profile_image??''}}">
                          </div>
                        </td>
                      </tr>
                      <tr class="personal-cv">
                        <td colspan="10" class="technician-info">
                          <div class="personal-contact mt-contact-info">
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
                            <span>{{$latest_designation}}</span>
                            <ul class="clearfix reset-list">
                              <li>
                                <img src="{{ asset('cv/assets/images/gender-icon.png')}}" alt="Gender Icon">
                                {{$totalInfo->gender??''}}
                              </li>
                              <li>
                                <img src="{{ asset('cv/assets/images/birth-day-icon.png')}}" alt="Birth Day Icon">
                                {{$totalInfo->date_of_birth?date('j F, Y', strtotime($totalInfo->date_of_birth)):''}}
                              </li>
                              <li>
                                <img src="{{ asset('cv/assets/images/single-icon.png')}}" alt="Single Icon">
                                {{$totalInfo->marital_status??''}}
                              </li>
                            </ul>
                            <ul class="clearfix reset-list">
                              <li>
                                <img src="{{ asset('cv/assets/images/phone-icon.png')}}" alt="Phone Icon">
                                {{$totalInfo->phone_number??''}}
                              </li>
                              <li>
                                <img src="{{ asset('cv/assets/images/email-icon.png')}}" alt="Email Icon">
                                {{$totalInfo->email??''}}
                              </li>
                            </ul>
                            <ul class="clearfix reset-list">
                              <li>
                                <img src="{{ asset('cv/assets/images/address-icon.png')}}" alt="Address Icon">
                                {{$totalInfo->present_address??''}}
                              </li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      @if($totalInfo->getOtherInfo->career_objective!=null)
                      <tr>
                        <td>
                          <div class="preview-profile technician-text">
                            <h5 class="preview-head"><span>Profile</span></h5>
                            <p style="color:#575757">{{$totalInfo->getOtherInfo->career_objective=='Other'?$totalInfo->getOtherInfo->other_career_objective:$totalInfo->getOtherInfo->career_objective}}</p>
                          </div>
                        </td>
                      </tr>
                      @endif
                      <tr>
                        <td style="display:block;">
                          <div class="preview-personal">
                              <h5 class="preview-head"><span>Personal</span></h5>
                              <table class="table">
                                 <tbody>
                                    <tr>
                                      <td>Father’s name</td>
                                      <td><strong>{{$totalInfo->father_name??''}}</strong></td>
                                    </tr>
                                    <tr>
                                      <td>Mother’s name</td>
                                      <td><strong>{{$totalInfo->mother_name??''}}</strong></td>
                                    </tr>
                                    <tr>
                                      <td>Nationality</td>
                                      <td><strong>{{$totalInfo->nationality??''}}</strong></td>
                                    </tr>
                                    <tr>
                                      <td>National ID</td>
                                      <td><strong>{{$totalInfo->nid??''}}</strong></td>
                                    </tr>
                                    <tr>
                                      <td>Religion</td>
                                      <td><strong>{{$totalInfo->religion??''}}</strong></td>
                                    </tr>
                                 </tbody>
                              </table>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td style="display:block;">
                          <div class="preview-education">
                              <h5 class="preview-head"><span>Education</span></h5>
                              <table class="table">
                                 <tbody>
                                  @foreach($totalInfo->getEducationInfo as $education)
                                 <?php 
                                 if($education->institute_name==null){
                                    Continue;
                                 }
                                 ?>
                                    <tr>
                                      <td>Passing Year: {{$education->passing_year??''}}</td>
                                      <td>
                                        <strong>{{$education->institute_name??''}}</strong>
                                        <p>{{$education->level_of_education??''}}, {{$education->result_type??''}}: {{$education->result??''}}</p>
                                      </td>
                                    </tr>
                                      @endforeach                                      
                                 </tbody>
                              </table>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td style="display:block;">
                          <div class="preview-work">
                              <h5 class="preview-head"><span>Work</span></h5>
                              <table class="table">
                                 <tbody>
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
                                    <tr>
                                      <td>{{$profession->date_of_join?date('Y', strtotime($profession->date_of_join)):''}} to 
                                        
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
                                          
                                          
                                          ?></td>
                                      <td><strong>{{$profession->designation??''}} at {{$profession->company_name??''}}</strong></td>
                                    </tr>

                                    @endforeach
                                    {{-- <tr>
                                      <td>2015 – 2017</td>
                                      <td><strong>Graphic Designer at FireWeb</strong></td>
                                    </tr>
                                    <tr>
                                      <td>2018 – 2019</td>
                                      <td><strong>Graphic Designer at 5Tech</strong></td>
                                    </tr> --}}
                                 </tbody>
                              </table>
                          </div>
                        </td>
                       </tr>
                       <tr>
                        <?php if($totalInfo->getOtherInfo->skills!=null){ ?>
                        <td style="display:block;">
                          <div class="preview-skills">
                              <h5 class="preview-head"><span>Skills</span></h5>
                              <table class="table">
                                 <tbody>
                                  <?php
                                  if($totalInfo->getOtherInfo->skills==null){
                                    $skill_arr = [];
                                  }else{
                                    $skills= $totalInfo->getOtherInfo->skills;
                                  $skill_arr = explode(",",$skills);
                                  }                                  
                                  ?>
                                    <tr>

                                      @for($l=0;$l<count($skill_arr);$l++)
                                      <td><span>{{$skill_arr[$l]}}</span></td>
                                        @endfor
                                      
                                    </tr>
                                    <tr>
                                      
                                    </tr>
                                 </tbody>
                              </table>
                          </div>
                        </td>
                        <?php } ?>          

                       </tr>

                       <?php if(count($totalInfo->getTrainingInfo)>0){ ?>
                       <tr>
                        <td style="display:block;">
                          <div class="preview-training">
                              <h5 class="preview-head"><span>Training</span></h5>
                              <table class="table">
                                 <tbody>
                                  @foreach($totalInfo->getTrainingInfo as $training)
                                 <?php 
                                 if($training->training_title==null){
                                    Continue;
                                 }
                                 ?>
                                    <tr>
                                      <td>{{$training->training_year}} </td>
                                      <td>
                                        <strong>{{$training->training_title??''}}</strong>
                                        <span>Institute : {{$training->institute_name??''}} </span>
                                        <span>Duration :{{$training->duration??''}}</span>
                                      </td>
                                    </tr>
                                    @endforeach
                                    
                                 </tbody>
                              </table>
                          </div>
                        </td>
                       </tr>
                       <?php } ?>
                       <tr>
                        <td style="display:block;">
                          <div class="preview-training">
                              <h5 class="preview-head"><span>Reference</span></h5>
                              <table class="table">
                                 <tbody>
                                  @foreach($totalInfo->getReferanceInfo as $key => $referance)
                                  <?php 
                                  if($referance->ref_fast_name==null){
                                     Continue;
                                  }
                                  ?>
                                     <tr>
                                       <td>{{$key+1}} </td>
                                       <td>
                                         <strong>{{$referance->ref_fast_name.' '.$referance->ref_last_name}}</strong>
                                         <span>{{$referance->ref_designation??''}}</span>
                                         <span>Contact : {{$referance->ref_contact_number??''}}</span>
                                       </td>
                                     </tr>
                                  @endforeach                                    
                                 </tbody>
                              </table>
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
    document.getElementById('download-pdf').addEventListener('click', function() {
        const content = document.getElementById('content');
        html2pdf().from(cvContent).save();
    });
</script>
@endsection






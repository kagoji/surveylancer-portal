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
               <div class="resume-preview-wrap">
                  <table class="table">
                    <tbody>
                      <tr class="personal-cv it-cv">
                        <td width="160">
                          <div class="personal-img it-cv-img">
                             <span><img src="{{asset('cv/assets/images/second-braket-lft.svg')}}"></span>
                             <img src="{{$totalInfo->user_profile_image}}">
                             <span><img src="{{asset('cv/assets/images/second-braket-rgt.svg')}}"></span>
                          </div>
                        </td>
                        <td colspan="10">
                          <div class="it-contact">
                            <h4>{{$totalInfo->fast_name.' '.$totalInfo->last_name}}</h4>
                            <p>Resume for programmers</p>
                          </div>
                        </td>
                      </tr>

                      <?php 
                                 $latest_designation = '';
                                 foreach($totalInfo->getProfessionInfo as $profession){
                                 if($profession->company_name==null){
                                    Continue;
                                 }
                                 $latest_designation = $profession->designation;
                                }
                                 ?>
                      <tr>
                        <td class="it-contact-info">
                          <span>// {{$latest_designation}}</span>
                          <span>// {{$totalInfo->email??''}}</span>
                          <span>// t: {{$totalInfo->phone_number??''}}</span>
                        </td>
                      </tr>
                      @if($totalInfo->getOtherInfo->career_objective!=null)
                      <tr>
                        <td>
                          <div class="it-profile">
                            <h5>About Me</h5> {
                            <p>{{$totalInfo->getOtherInfo->career_objective=='Other'?$totalInfo->getOtherInfo->other_career_objective:$totalInfo->getOtherInfo->career_objective}}</p>
                            }
                          </div>
                        </td>
                      </tr>
                      @endif
                      <tr>
                        <td style="display:block;">
                          <div class="preview-personal it-personal">
                              <h5>Personal</h5> {
                              <table class="table">
                                 <tbody>
                                    <tr>
                                      <td>Father’s name</td>
                                      <td>: <strong>{{$totalInfo->father_name??''}}</strong></td>
                                    </tr>
                                    <tr>
                                      <td>Mother’s name</td>
                                      <td>: <strong>{{$totalInfo->mother_name??''}}</strong></td>
                                    </tr>
                                    <tr>
                                      <td>Nationality</td>
                                      <td>: <strong>{{$totalInfo->nationality??''}}</strong></td>
                                    </tr>
                                    <tr>
                                      <td>National ID</td>
                                      <td>: <strong>{{$totalInfo->nid??''}}</strong></td>
                                    </tr>
                                    <tr>
                                      <td>Religion</td>
                                      <td>: <strong style="color:#3C3C3B">{{$totalInfo->religion??''}}</strong></td>
                                    </tr>
                                 </tbody>
                              </table>
                              }
                          </div>
                        </td>
                      </tr>

                      @foreach($totalInfo->getEducationInfo as $key=>$education)
                                 <?php 
                                 if($education->institute_name==null){
                                    Continue;
                                 }
                                 ?>
                      <tr>
                        <td style="display:block;">
                          <div class="it__education">
                              <h5>Education</h5> {
                              <table class="table">
                                 <tbody>
                                    <tr>
                                      <td>{{$education->level_of_education??''}}</td>
                                      <td>{{$education->institute_name??''}}</td>
                                    </tr>
                                    <tr>
                                      <td>Pssing Year: {{$education->passing_year??''}}</td>                                     
                                    </tr>
                                    <tr>
                                      <td>Duration: {{$education->duration??''}}</td>                                     
                                    </tr>
                                 </tbody>
                              </table>
                            }
                          </div>
                        </td>
                      </tr>
                      @endforeach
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
                        <td style="display:block;">
                          <div class="work-experience-it">
                              <h5>Work Experience</h5> {
                              <table class="table">
                                 <tbody>
                                    <tr>
                                      <td>Title: </td>
                                      <td>{{$profession->designation??''}}</td>
                                    </tr>
                                    <tr>
                                      <td>Company Name: </td>
                                      <td> {{$profession->company_name??''}}</td>
                                    </tr>
                                    <tr>
                                      <td>Date: </td>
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
                                    </tr>
                                 </tbody>
                              </table>
                            }
                          </div>
                        </td>
                       </tr>
                       @endforeach
                       {{-- <tr>
                        <td style="display:block;">
                          <div class="work-experience-it">
                              <h5>Work Experience</h5> {
                              <table class="table">
                                 <tbody>
                                    <tr>
                                      <td>Title: </td>
                                      <td> “Sr. Progrramer”</td>
                                    </tr>
                                    <tr>
                                      <td>Company Name: </td>
                                      <td> “Market Studios”</td>
                                    </tr>
                                    <tr>
                                      <td>Date: </td>
                                      <td> 20220 2022</td>
                                    </tr>
                                 </tbody>
                              </table>
                            }
                          </div>
                        </td>
                       </tr> --}}

                       <?php if($totalInfo->getOtherInfo->skills!=null){ ?>
                       <tr>
                        <td style="display:block;">
                          <div class="skills-it">
                              <h5>Skills</h5> {
                              <table class="table">
                                <?php
                                  if($totalInfo->getOtherInfo->skills==null){
                                    $skill_arr = [];
                                  }else{
                                    $skills= $totalInfo->getOtherInfo->skills;
                                  $skill_arr = explode(",",$skills);
                                  }                                  
                                  ?>
                                 <tbody>
                                  @for($l=0;$l<count($skill_arr);$l++)
                                    <tr>
                                      <td>“{{$skill_arr[$l]}}”</td>
                                    </tr>
                                    @endfor
                                    {{-- <tr>
                                      <td>“REST APIs”</td>
                                    </tr>
                                    <tr>
                                      <td>“SQL”</td>
                                    </tr>
                                    <tr>
                                      <td>“Angular.js”</td>
                                    </tr>
                                    <tr>
                                      <td>“JavaScript”</td>
                                    </tr>
                                    <tr>
                                      <td>“HTML/CSS”</td>
                                    </tr>
                                    <tr>
                                      <td>“Jest”</td>
                                    </tr>
                                    <tr>
                                      <td>“Eclipse”</td>
                                    </tr>
                                    <tr>
                                      <td>“Django”</td>
                                    </tr> --}}
                                 </tbody>
                              </table>
                            }
                          </div>
                        </td>
                       </tr>
                       <?php } 
                       if(count($totalInfo->getTrainingInfo)>0){ ?>
                       <tr>
                        <td style="display:block;">
                          <div class="work-experience-it">
                              <h5>Training</h5> {
                              <table class="table">
                                @foreach($totalInfo->getTrainingInfo as $training)
                                 <?php 
                                 if($training->training_title==null){
                                    Continue;
                                 }
                                 ?> 
                                <tbody>
                                    <tr>
                                      <td>Title: </td>
                                      <td> {{$training->training_title??''}}</td>
                                    </tr>
                                    <tr>
                                      <td>Institue: </td>
                                      <td> “{{$training->institute_name??''}}”</td>
                                    </tr>
                                    <tr>
                                      <td>Duration: </td>
                                      <td> {{$training->duration??''}}</td>
                                    </tr>
                                 </tbody>
                                 @endforeach
                              </table>
                            }
                          </div>
                        </td>
                       </tr>
                       <?php } ?>
                       <tr>
                        <td style="display:block;">
                          <div class="work-experience-it">
                              <h5>References</h5> {
                              <table class="table">
                                @foreach($totalInfo->getReferanceInfo as $key => $referance)
                                 <?php 
                                 if($referance->ref_fast_name==null){
                                    Continue;
                                 }
                                 ?>
                                 <tbody>
                                    <tr>
                                      <td>Title: </td>
                                      <td> {{$referance->ref_fast_name.' '.$referance->ref_last_name}}</td>
                                    </tr>
                                    <tr>
                                      <td>Designation:</td>
                                      <td>{{$referance->ref_designation??''}} </td>                                      
                                    </tr>
                                    <tr>
                                      <td>Contact : </td>
                                      <td> {{$referance->ref_contact_number??''}}</td>
                                    </tr>
                                 </tbody>
                                 @endforeach
                              </table>
                            }
                          </div>
                        </td>
                       </tr>
                    </tbody>
                  </table>
               </div>
               {{-- <div class="cv-Continue-btn cv-preview-btn">
                   <button>Download</button>
                   <button>Edit</button>
                </div> --}}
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






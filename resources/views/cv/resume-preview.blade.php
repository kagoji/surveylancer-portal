@extends('cv.layout.master')

@section('content')
<section class="resume-sec-wrp">
  <div class="container" id="content">
      <div class="row">
        <div class="col-sm-12">
          <div class="resume-main-block">
            {{-- <div class="resume-banner-wrp inline-bg" style="background:url(cv/assets/images/banner.png)"> --}}
              <div class="resume-banner-wrp inline-bg" style="background-image: url('{{ asset('cv/assets/images/banner.png') }}');">
              
              <h1>Resume</h1>
           </div><!-- End Off resume-banner-wrp -->
              <div class="block-750">
               <div class="resume-preview-wrap" id="cvContent">
                  <table class="table">
                    <tbody>
                      <tr class="personal-cv">
                        <td width="150">
                          <div class="personal-img">
{{--                             <img src="assets/images/personal-img.png">--}}
                             <img src="{{$totalInfo->user_profile_image??''}}">
                          </div>
                        </td>
                        <td colspan="10">
                          <div class="personal-contact">
                            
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
                            <h4>{{$totalInfo->fast_name.' '.$totalInfo->last_name}}</h4>
                            <ul class="clearfix reset-list">
                              <li>
                                <img src="{{asset('cv/assets/images/gender-icon.png')}}" alt="Gender Icon">
                                {{$totalInfo->gender??''}}
                              </li>
                              <li>
                                <img src="{{asset('cv/assets/images/birth-day-icon.png')}}" alt="Birth Day Icon">
                                  {{$totalInfo->date_of_birth?date('j F, Y', strtotime($totalInfo->date_of_birth)):''}}
                              </li>
                              <li>
                                <img src="{{asset('cv/assets/images/single-icon.png')}}" alt="Single Icon">
                                {{$totalInfo->marital_status??''}}
                              </li>
                            </ul>
                            <ul class="clearfix reset-list">
                              <li>
                                <img src="{{asset('cv/assets/images/phone-icon.png')}}" alt="Phone Icon">
                                  {{$totalInfo->phone_number??''}}
                              </li>
                              <li>
                                <img src="{{asset('cv/assets/images/email-icon.png')}}" alt="Email Icon">
                                  {{$totalInfo->email??''}}
                              </li>
                            </ul>
                            <ul class="clearfix reset-list">
                              <li>
                                <img src="{{asset('cv/assets/images/address-icon.png')}}" alt="Address Icon">
                                  {{$totalInfo->present_address??''}}
                              </li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        @if($totalInfo->getOtherInfo->career_objective!=null)
                        <td>
                          <div class="preview-profile">
                            <h5 class="preview-head"><span>Career Objective</span></h5>
                              <p>{{$totalInfo->getOtherInfo->career_objective=='Other'?$totalInfo->getOtherInfo->other_career_objective:$totalInfo->getOtherInfo->career_objective}}</p>
{{--                            <p>Graphic designer with +8 years of experience in branding and print design. Skilled at Adobe Creative Suite (Photoshop, Illustrator, InDesign) as well as sketching and hand drawing. Supervised 23 print design projects that resulted in an increase of 32% in savings.</p>--}}
                          </div>
                        </td>
                        @endif
                      </tr>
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
                                      <td>{{$education->passing_year??''}}</td>
                                      <td>
                                        <strong>{{$education->institute_name??''}}</strong>
                                        <p>{{$education->level_of_education??''}}, Duration: {{$education->duration??''}}, {{$education->result_type??''}}: {{$education->result??''}}</p>
                                      </td>
                                    </tr>
                                 @endforeach
                                    {{--<tr>
                                      <td>2007 – 2012</td>
                                      <td>
                                        <strong>Stamford University</strong>
                                        <p>Master of Graphic Design, GPA: 3.8/4.0</p>
                                      </td>
                                    </tr>--}}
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
                                        
                                        {{-- {{($profession->is_current==1)?'Continue': $profession->date_of_leave ? date('Y', strtotime($profession->date_of_leave)):''}}</td> --}}
                                      <td><strong>{{$profession->designation??''}} at {{$profession->company_name??''}}</strong></td>
                                    </tr>
                                 @endforeach
                                    {{--<tr>
                                      <td>2015 – 2017</td>
                                      <td><strong>Graphic Designer at FireWeb</strong></td>
                                    </tr>
                                    <tr>
                                      <td>2018 – 2019</td>
                                      <td><strong>Graphic Designer at 5Tech</strong></td>
                                    </tr>--}}
                                 </tbody>
                              </table>
                          </div>
                        </td>
                       </tr>
                       <?php if($totalInfo->getOtherInfo->skills!=null){ ?>
                       <tr>
                        <td style="display:block;">
                          <div class="preview-skills">
                              <h5 class="preview-head"><span>Skills</span></h5>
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
                                    <tr>
                                        @for($l=0;$l<count($skill_arr);$l++)
                                      <td><span>{{$skill_arr[$l]}}</span></td>
                                        @endfor
                                     {{-- <td><span>After Effects</span></td>
                                      <td><span>Sketch</span></td>
                                      <td><span>HTML/CSS</span></td>
                                        <td><span>Photoshop</span></td>
                                        <td><span>Indesign</span></td>
                                        <td><span>Illustrator</span></td>--}}
                                    </tr>

                                 </tbody>
                              </table>
                          </div>
                        </td>
                       </tr>
                       <?php } 
                       
                       if(count($totalInfo->getTrainingInfo)>0){
                       ?>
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
                                        <span>Duration : {{$training->duration??''}}</span>
                                      </td>
                                    </tr>
                                 @endforeach
                                    {{--<tr>
                                      <td>2009 </td>
                                      <td>
                                        <strong>Design System</strong>
                                        <span>Institute : Hallmark</span>
                                        <span>Duration : 06 Months</span>
                                      </td>
                                    </tr>--}}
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
                                    {{--<tr>
                                      <td>02 </td>
                                      <td>
                                        <strong>Mahbubur Rahman</strong>
                                        <span>Advocate</span>
                                        <span>Contact : 0123 456789</span>
                                      </td>
                                    </tr>--}}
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
  <a href="javascript:demoFromHTML()" class="button">Run Code</a>
</section><!-- end of .resume-content-wrp -->
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.2/jspdf.min.js"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
    function demoFromHTML() {
        var pdf = new jsPDF('p', 'pt', 'letter');
        // source can be HTML-formatted string, or a reference
        // to an actual DOM element from which the text will be scraped.
        source = $('#content')[0];

        // we support special element handlers. Register them with jQuery-style 
        // ID selector for either ID or node name. ("#iAmID", "div", "span" etc.)
        // There is no support for any other type of selectors 
        // (class, of compound) at this time.
        specialElementHandlers = {
            // element with id of "bypass" - jQuery style selector
            '#bypassme': function (element, renderer) {
                // true = "handled elsewhere, bypass text extraction"
                return true
            }
        };
        margins = {
            top: 80,
            bottom: 60,
            left: 40,
            width: 522
        };
        // all coords and widths are in jsPDF instance's declared units
        // 'inches' in this case
        pdf.fromHTML(
            source, // HTML string or DOM elem ref.
            margins.left, // x coord
            margins.top, { // y coord
                'width': margins.width, // max width of content on PDF
                'elementHandlers': specialElementHandlers
            },

            function (dispose) {
                // dispose: object with X, Y of the last line add to the PDF 
                //          this allow the insertion of new lines after html
                pdf.save('Test.pdf');
            }, margins
        );
    }
</script>

@endsection






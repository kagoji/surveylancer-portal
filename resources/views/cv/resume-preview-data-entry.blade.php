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
               <div class="resume-preview-wrap" style="padding-top:30px">
                  <table class="table">
                    <tbody>
                       <tr class="clearfix">
                         <td class="data-edtry-lft">
                            <table class="table">
                               <tbody>
                                  <tr class="clearfix">
                                      <td class="profile-data-info"><img src="{{$totalInfo->user_profile_image??''}}"></td>
                                      <td class="profile-data-info"><?php 
                                        $latest_designation = '';
                                        foreach($totalInfo->getProfessionInfo as $profession){
                                        if($profession->company_name==null){
                                           Continue;
                                        }
                                        $latest_designation = $profession->designation;
                                       }
                                        ?>


                                        <h5>{{$latest_designation}}</h5>
                                        <h4>{{$totalInfo->fast_name.' '.$totalInfo->last_name}}</h4>
                                      </td>
                                   </tr>
                                   <tr class="clearfix">
                                      <td class="data-ebtry-btn" style="display: block;text-align: center;border-top: 0;">
                                        <a href="#">Contacts</a>
                                      </td>
                                      <td class="data-contact-info" style="display: block;">
                                        <p><img src="{{asset('cv/assets/images/data-phone-Icon.svg')}}">  {{$totalInfo->phone_number??''}} </p>
                                        <p><img src="{{asset('cv/assets/images/data-msg-icon.svg')}}"> {{$totalInfo->email??''}}</p>
                                        <p><img src="{{asset('cv/assets/images/data-map-icon.svg')}}"> {{$totalInfo->present_address??''}}</p>
                                      </td>
                                  </tr>
                                  <tr>
                                      <td class="data-ebtry-btn" style="display: block;text-align: center;border-top: 0;">
                                        <a href="#">Personal</a>
                                      </td>
                                  </tr>
                                  <tr class="data-personal-info clearfix">
                                    <td style="display:block;padding-top:25px;">
                                       <p>Father’s name</p>
                                       <h5>{{$totalInfo->father_name??''}}</h5>
                                    </td>
                                  </tr>
                                  <tr class="data-personal-info clearfix">
                                    <td style="display:block;">
                                       <p>Mother’s name</p>
                                       <h5>{{$totalInfo->mother_name??''}}</h5>
                                    </td>
                                  </tr>
                                  <tr class="data-personal-info clearfix">
                                    <td style="display:block;">
                                       <p>Nationality</p>
                                       <h5>{{$totalInfo->nationality??''}}</h5>
                                    </td>
                                  </tr>
                                  <tr class="data-personal-info clearfix">
                                    <td style="display:block;">
                                       <p>National ID</p>
                                       <h5>{{$totalInfo->nid??''}}</h5>
                                    </td>
                                  </tr>
                                  <tr class="data-personal-info clearfix">
                                    <td style="display:block;">
                                       <p>Religion</p>
                                       <h5>{{$totalInfo->religion??''}}</h5>
                                    </td>
                                  </tr>
                                  <?php if($totalInfo->getOtherInfo->skills!=null){ ?>
                                  <tr>
                                      <td class="data-ebtry-btn" style="display: block;text-align: center;border-top: 0; padding-top: 20px;padding-bottom: 20px;">
                                        <a href="#">Skills</a>
                                      </td>
                                  </tr>

                                  <?php
                                  if($totalInfo->getOtherInfo->skills==null){
                                    $skill_arr = [];
                                  }else{
                                    $skills= $totalInfo->getOtherInfo->skills;
                                  $skill_arr = explode(",",$skills);
                                  }                                  
                                  ?>


                                  <tr class="data-skill-text">
                                    <td>
                                       <ul class="clearfix reset-list">
                                        @for($l=0;$l<count($skill_arr);$l++)
                                        <li><span></span>{{$skill_arr[$l]}}</li>
                                        @endfor
                                         {{-- <li><span></span>Big Data</li>
                                         <li><span></span>Access</li>
                                         <li><span></span>Excel</li>
                                         <li><span></span>MySQL</li> --}}
                                       </ul>
                                    </td>
                                  </tr>
                                  <?php } ?>
                               </tbody>
                            </table>
                         </td>
                         <td class="data-edtry-rgt clearfix">
                            <table class="table">
                              <tbody>
                                @if($totalInfo->getOtherInfo->career_objective!=null)
                                  <tr>
                                    <td class="data-ebtry-btn" style="display: block;border:0;text-align: left;border-top: 0; padding-bottom: 15px;">
                                        <a href="#" style="max-width:170px;width: 100%;">Profile</a>
                                    </td>
                                  </tr>
                                  <tr class="profile__text">
                                    <td>
                                      <p>{{$totalInfo->getOtherInfo->career_objective=='Other'?$totalInfo->getOtherInfo->other_career_objective:$totalInfo->getOtherInfo->career_objective}}</p>
                                    </td>
                                  </tr>
                                  @endif
                                  <tr>
                                    <td class="data-ebtry-btn" style="display: block;text-align: left;border-top: 0; padding-bottom: 15px;">
                                      <a href="#" style="max-width:170px;width: 100%;">Education</a>
                                    </td>
                                  </tr>

                                  @foreach($totalInfo->getEducationInfo as $education)
                                 <?php 
                                 if($education->institute_name==null){
                                    Continue;
                                 }
                                 ?>

                                  <tr class="data__enty__education">
                                    <td>
                                       <h5>{{$education->institute_name??''}}</h5>
                                       <p>{{$education->level_of_education??''}}</p>
                                    </td>
                                    <td><p>Passing year: {{$education->passing_year??''}}</p>
                                    </td>
                                  </tr>

                                  @endforeach

                                  {{-- <tr class="data__enty__education">
                                    <td>
                                       <h5>City College</h5>
                                       <p>HSC</p>
                                    </td>
                                    <td>2016-2018</td>
                                  </tr>
                                  <tr class="data__enty__education">
                                    <td style="padding-bottom:20px">
                                       <h5>Khilgaon Model High School</h5>
                                       <p>SSC</p>
                                    </td>
                                    <td>2014-2016</td>
                                  </tr> --}}
                                  <tr>
                                    <td class="data-ebtry-btn" style="display: block; padding-bottom: 15px; border:0;text-align: left;border-top: 0;">
                                      <a href="#" style="max-width:170px;width: 100%;">Work</a>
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
                                  <tr class="data__enty__education">
                                    <td style="padding-bottom:20px">
                                       <h5>{{$profession->company_name??''}}</h5>
                                       <p>{{$profession->designation??''}}</p>
                                    </td>
                                    <td>
                                      {{$profession->date_of_join?date('Y', strtotime($profession->date_of_join)):''}} to 
                                        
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
                                    </td>
                                  </tr>
                                  @endforeach

                                  <?php if(count($totalInfo->getTrainingInfo)>0){   ?>
                                  
                                  <tr>
                                    <td class="data-ebtry-btn" style="display: block;padding-bottom: 15px;text-align: left;border-top: 0;">
                                      <a href="#" style="max-width:170px;width: 100%;">Training</a>
                                    </td>
                                  </tr>
                                  @foreach($totalInfo->getTrainingInfo as $training)
                                 <?php 
                                 if($training->training_title==null){
                                    Continue;
                                 }
                                 ?>
                                  <tr class="data__enty__education">
                                    <td>
                                       <h5> {{$training->institute_name??''}}</h5>
                                       <p>{{$training->training_title??''}}</p>
                                    </td>
                                    <td>{{$training->training_year}}</td>
                                  </tr>
                                  @endforeach

                                  <?php } ?>

                                 
                                  <tr>
                                    <td class="data-ebtry-btn" style="display: block;padding-bottom: 15px;text-align: left;border-top: 0;">
                                      <a href="#" style="max-width:170px;width: 100%;">Reference</a>
                                    </td>
                                  </tr>
                                  @foreach($totalInfo->getReferanceInfo as $key => $referance)
                                 <?php 
                                 if($referance->ref_fast_name==null){
                                    Continue;
                                 }
                                 ?>
                                  <tr class="data__enty__education">
                                    <td>
                                       <h5>{{$referance->ref_fast_name.' '.$referance->ref_last_name}}</h5>
                                       <p>{{$referance->ref_designation??''}}</p>
                                    </td>
                                    <td>{{$referance->ref_contact_number??''}}</td>
                                  </tr>
                                  @endforeach                                  
                              </tbody>
                            </table>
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






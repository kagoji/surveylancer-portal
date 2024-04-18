@extends('cv.layout.master')

@section('content')
<section class="resume-sec-wrp">
  <div class="container">
      <div class="row">
        <div class="col-sm-12">
          <div class="resume-main-block">
             <div class="resume-banner-wrp inline-bg" style="{{asset('background:url(assets/images/banner.png)')}}">
                <h1>Resume</h1>
             </div><!-- End Off resume-banner-wrp -->
              <div class="block-750">
               <div class="resume-preview-wrap">
                  <table class="table">
                    <tbody>
                      <tr class="personal-cv">
                        <td width="150">
                          <div class="personal-img">
                             <img src="assets/images/personal-img.png">
                          </div>
                        </td>
                        <td colspan="10">
                          <div class="personal-contact">
                            <span>Graphic Designer</span>
                            <h4>Ananna Haldar</h4>
                            <ul class="clearfix reset-list">
                              <li>
                                <img src="assets/images/gender-icon.png" alt="Gender Icon">
                                Female
                              </li>
                              <li>
                                <img src="assets/images/birth-day-icon.png" alt="Birth Day Icon">
                                01 February 1986
                              </li>
                              <li>
                                <img src="assets/images/single-icon.png" alt="Single Icon">
                                Single
                              </li>
                            </ul>
                            <ul class="clearfix reset-list">
                              <li>
                                <img src="assets/images/phone-icon.png" alt="Phone Icon">
                                0123 456 789
                              </li>
                              <li>
                                <img src="assets/images/email-icon.png" alt="Email Icon">
                                annana@text.m
                              </li>
                            </ul>
                            <ul class="clearfix reset-list">
                              <li>
                                <img src="assets/images/address-icon.png" alt="Address Icon">
                                2207 Rasel Sqare, Dhaka 1212
                              </li>
                            </ul>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <div class="preview-profile">
                            <h5 class="preview-head"><span>Profile</span></h5>
                            <p>Graphic designer with +8 years of experience in branding and print design. Skilled at Adobe Creative Suite (Photoshop, Illustrator, InDesign) as well as sketching and hand drawing. Supervised 23 print design projects that resulted in an increase of 32% in savings.</p>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td style="display:block;">
                          <div class="preview-personal">
                              <h5 class="preview-head"><span>Personal</span></h5>
                              <table class="table">
                                 <tbody>
                                    <tr>
                                      <td>Father’s name</td>
                                      <td><strong>Salauddin Chowdhury</strong></td>
                                    </tr>
                                    <tr>
                                      <td>Mother’s name</td>
                                      <td><strong>Amena Begum</strong></td>
                                    </tr>
                                    <tr>
                                      <td>Nationality</td>
                                      <td><strong>Bangladeshi by Birth</strong></td>
                                    </tr>
                                    <tr>
                                      <td>National ID</td>
                                      <td><strong>0123 4567 7897</strong></td>
                                    </tr>
                                    <tr>
                                      <td>Religion</td>
                                      <td><strong>Islam</strong></td>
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
                                    <tr>
                                      <td>2005 – 2007</td>
                                      <td>
                                        <strong>Stamford University</strong>
                                        <p>Bachelor of Fine Arts in Graphic Design, GPA: 3.4/4.0</p>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>2007 – 2012</td>
                                      <td>
                                        <strong>Stamford University</strong>
                                        <p>Master of Graphic Design, GPA: 3.8/4.0</p>
                                      </td>
                                    </tr>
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
                                    <tr>
                                      <td>2012 – 2015</td>
                                      <td><strong>UI Designer at Market Studios</strong></td>
                                    </tr>
                                    <tr>
                                      <td>2015 – 2017</td>
                                      <td><strong>Graphic Designer at FireWeb</strong></td>
                                    </tr>
                                    <tr>
                                      <td>2018 – 2019</td>
                                      <td><strong>Graphic Designer at 5Tech</strong></td>
                                    </tr>
                                 </tbody>
                              </table>
                          </div>
                        </td>
                       </tr>
                       <tr>
                        <td style="display:block;">
                          <div class="preview-skills">
                              <h5 class="preview-head"><span>Skills</span></h5>
                              <table class="table">
                                 <tbody>
                                    <tr>
                                      <td><span>Figma</span></td>
                                      <td><span>After Effects</span></td>
                                      <td><span>Sketch</span></td>
                                      <td><span>HTML/CSS</span></td>
                                    </tr>
                                    <tr>
                                      <td><span>Photoshop</span></td>
                                      <td><span>Indesign</span></td>
                                      <td><span>Illustrator</span></td>
                                    </tr>
                                 </tbody>
                              </table>
                          </div>
                        </td>
                       </tr>
                       <tr>
                        <td style="display:block;">
                          <div class="preview-training">
                              <h5 class="preview-head"><span>Training</span></h5>
                              <table class="table">
                                 <tbody>
                                    <tr>
                                      <td>2007 </td>
                                      <td>
                                        <strong>UX & UI : From Sketch to Prototype</strong>
                                        <span>Institute : Design Solution </span>
                                        <span>Duration : 03 Months</span>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>2009 </td>
                                      <td>
                                        <strong>Design System</strong>
                                        <span>Institute : Hallmark</span>
                                        <span>Duration : 06 Months</span>
                                      </td>
                                    </tr>
                                 </tbody>
                              </table>
                          </div>
                        </td>
                       </tr>
                       <tr>
                        <td style="display:block;">
                          <div class="preview-training">
                              <h5 class="preview-head"><span>Reference</span></h5>
                              <table class="table">
                                 <tbody>
                                    <tr>
                                      <td>01 </td>
                                      <td>
                                        <strong>Zakir Hossain</strong>
                                        <span>Senior Graphic Designer</span>
                                        <span>Contact : 0123 456789</span>
                                      </td>
                                    </tr>
                                    <tr>
                                      <td>02 </td>
                                      <td>
                                        <strong>Mahbubur Rahman</strong>
                                        <span>Advocate</span>
                                        <span>Contact : 0123 456789</span>
                                      </td>
                                    </tr>
                                 </tbody>
                              </table>
                          </div>
                        </td>
                       </tr>
                    </tbody>
                  </table>
               </div>
               <div class="cv-Continue-btn cv-preview-btn">
                   <button>Download</button>
                   <button>Edit</button>
                </div>
             </div><!--End Of block-680 -->
          </div><!-- End Of resume-main-block -->
        </div>
      </div>
  </div>
</section><!-- end of .resume-content-wrp -->

@endsection




@extends('cv.layout.master')

@section('content')

<link rel="stylesheet" href="{{asset('cv/assets/css/bootstrap-select.min.css')}}">

<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>

<style>
     /* Input arrow off */

  /* Hide the spinners for WebKit browsers (Chrome, Safari, Edge) */
  input[type="number"]::-webkit-outer-spin-button,
  input[type="number"]::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
  }

  /* Hide the spinners for Firefox */
  input[type="number"] {
      -moz-appearance: textfield;
  }
</style>

    



{{-- @extends('frontend.layouts.CommonApp')
@section('title', 'About Us')
@section('content') --}}

<section class="resume-sec-wrp">
  <div class="container">
      <div class="row">
        <div class="col-sm-12">
          <div class="resume-main-block">
             <div class="resume-banner-wrp inline-bg" style="background:url(cv/assets/images/banner.png)">
                <h1>Resume</h1>
             </div><!-- End Off resume-banner-wrp -->

                <form id="msform" method="post" action="{{ url('/cv-submit') }}"  enctype="multipart/form-data">
                    <!-- progressbar -->

                    {!! csrf_field() !!}
                      <div class="nav-tabs-innr">
                          <ul class="nav-tabs" id="progressbar">
                            <li class="active" id="account">
                              <a href="#">
                                <p><i class="fa fa-check" aria-hidden="true"></i></p>
                                 <div class="tab-menu">
                                    <svg class="personal-icon-svg" width="23" height="29" viewBox="0 0 23 29" fill="#CE367F">
                                      <use xlink:href="#personal-icon-svg"></use>
                                    </svg>
                                    <span>Personal</span>
                                  </div>
                              </a>
                            </li>
                            <li id="personal">
                              <a href="#">
							  <p><i class="fa fa-check" aria-hidden="true"></i></p>
                                <div class="tab-menu">
                                  <svg class="education-icon" width="29" height="21" viewBox="0 0 29 21" fill="#CE367F">
                                    <use xlink:href="#education-icon"></use>
                                  </svg>
                                  <span>Education</span>
                                </div>
                              </a>
                            </li>
                            <li id="payment">
                              <a href="#">
							  <p><i class="fa fa-check" aria-hidden="true"></i></p>
                                <div class="tab-menu">
                                  <svg class="work-icon" width="29" height="29" viewBox="0 0 29 29" fill="#CE367F">
                                    <use xlink:href="#work-icon"></use>
                                  </svg>
                                  <span>Work</span>
                                </div>
                              </a>
                            </li>
                            <li id="confirm">
                              <a href="#">
							  <p><i class="fa fa-check" aria-hidden="true"></i></p>
                                <div class="tab-menu">
                                  <svg class="skill-icon" width="27" height="29" viewBox="0 0 27 29" fill="#CE367F">
                                    <use xlink:href="#skill-icon"></use>
                                  </svg>
                                  <span>Skill</span>
                                </div>
                              </a>
                            </li>
                            <li id="confirm">
                               <a href="#">
                                  <div class="tab-menu">
                                    <svg class="others-icon" width="29" height="29" viewBox="0 0 29 29" fill="#CE367F">
                                      <use xlink:href="#others-icon"></use>
                                    </svg>
                                    <span>Others</span>
                                  </div>
                                </a>
                            </li>
                        </ul>
                      </div>
                      <!-- Fieldset Start -->
                      <fieldset class="block-750">
                        <div class="tabpanel-innr">
                          <div class="row">
                            <div class="col-sm-12">
                              <div class="resume-upload-wrp">
                                 <div class="upload-img" >
                                   <img id="upImage" src="{{asset('cv/assets/images/upload-img.png')}}">
                                 </div>
                                 <div class="upload-btn clearfix">
                                    <span class="control-fileupload">
                                      <label class="btn" for="profileImage">Upload</label>
                                      <input type="file" accept="image/*" name="profileImage_bk" onchange="show_image(1)" id="profileImage">
                                      <input type="hidden" name="profileImage" id="profileImageHide" value="">
                                    </span>
{{--                                    <button class="btn btn-danger">Remove</button>--}}
                                 </div>                             
                                 
                                 
                                 
                                 {{-- image crop start --}}
                                 <div>
                                    {{-- <input type="file" id="imageInput" accept="image/*"> --}}
                                    <div id="cropperContainer" style="display:none;">
                                        <img id="image" src="" alt="Picture">
                                        <button type="button" id="cropButton">Crop Image</button>
                                    </div>
                                 </div>



                                 <script>
                                    document.addEventListener('DOMContentLoaded', function () {                                        
                                        let image = document.getElementById('image');
                                        let cropper;


                                        // if (image.complete && image.naturalHeight !== 0) {
                                        //     cropper = new Cropper(image, {
                                        //         aspectRatio: 1,
                                        //         viewMode: 3,
                                        //     });
                                        // } else {
                                        //     image.addEventListener('load', function () {
                                        //         cropper = new Cropper(image, {
                                        //             aspectRatio: 1,
                                        //             viewMode: 3,
                                        //         });
                                        //     });
                                        // }


                                        // if (!image) {
                                        //     console.error('Image element not found');
                                        //     return;
                                        // }

                                        // function initializeCropper() {
                                        //     cropper = new Cropper(image, {
                                        //     aspectRatio: 1,
                                        //     viewMode: 3,
                                        // });
                                        // }

                                        // if (image.complete && image.naturalHeight !== 0) {
                                        //     initializeCropper();
                                        // } else {
                                        //     image.addEventListener('load', function () {
                                        //         initializeCropper();
                                        //     });
                                        // }




                            
                                        document.getElementById('profileImage').addEventListener('change', function (e) {
                                            const files = e.target.files;
                                            const reader = new FileReader();
                                            reader.onload = function () {
                                                image.src = reader.result;
                                                document.getElementById('cropperContainer').style.display = 'block';
                                                cropper = new Cropper(image, {
                                                    aspectRatio: 1,
                                                    viewMode: 3,
                                                });
                                            };
                                            reader.readAsDataURL(files[0]);
                                            // Initialize the cropper with the new image
                                                initializeCropper();
                                        });
                            
                                        document.getElementById('cropButton').addEventListener('click', function () {
                                            const croppedCanvas = cropper.getCroppedCanvas();
                                            croppedCanvas.toBlob(function (blob) {
                                                const formData = new FormData();
                                                formData.append('croppedImage', blob);
                            
                                                // Post cropped image to Laravel server
                                                fetch('/crop-image', {
                                                    method: 'POST',
                                                    body: formData,
                                                    headers: {
                                                        //  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                                        // 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                        'X-CSRF-TOKEN': "{{csrf_token()}}",
                                                    },
                                                }).then(response => response.json())
                                                  .then(data => {
                                                    console.log(data); // Log the full response

                                                    // Ensure 'path' exists in the response
                                                    if (data.path) {
                                                        console.log('Image saved at: ' + data.path);
                                                        var image_id = 'upImage';
                                                        // var file = $(file_id + "[type=file]").get(0).files[0];
                                                        // if (file) {
                                                            document.getElementById(image_id).src = data.path;
                                                            document.getElementById('cropperContainer').style.display = 'none';
                                                            // document.getElementById("#profileImageHide").value = data.path; 
                                                            document.getElementById("profileImageHide").setAttribute('value',data.path);

                                                            cropper.reset();
                                                        // }
                                                    } else {
                                                        console.error('Path is undefined in the response');
                                                    }
                                                })                                                  
                                                  .catch(error => console.error(error));
                                            });
                                        });
                                    });
                                </script>


                                {{-- image crop end --}}


                              </div>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-6">
                              <div class="cv-input-field">
                                <label>First Name <span style="color: red">*</span></label>
                                <input onchange="preButtonEnable()" type="text" id="firstName" name="firstName" placeholder="First Name....">
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="cv-input-field">
                                <label>Last Name <span style="color: red">*</span></label>
                                <input onchange="preButtonEnable()" id="lastName" type="text" name="lastName" placeholder="Last Name....">
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="cv-input-field">
                                <label>Father’s Name <span style="color: red">*</span></label>
                                <input onchange="preButtonEnable()" type="text" id="fatherName" name="fatherName" placeholder="Father’s Name....">
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="cv-input-field">
                                <label>Mother’s Name <span style="color: red">*</span></label>
                                <input onchange="preButtonEnable()" type="text" id="motherName" name="motherName" placeholder="Mother’s Name....">
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="cv-input-field">
                                  <label>Gender <span style="color: red">*</span></label>
                                  <select onchange="preButtonEnable()" name="gender" class="custom-select" id="gender">
                                    <option value="">Select</option>  
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                  </select>
                              </div>
                            </div>
                            <div class='col-sm-6'>
                              <div class="cv-input-field">
                                 <label>Date of Birth <span style="color: red">*</span></label>
                                 <input onchange="preButtonEnable()" max="<?php echo date('Y-m-d'); ?>" type="date" id="dateOfBirth" name="dateOfBirth">
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="cv-input-field">
                                  <label>Religion <span style="color: red">*</span></label>
                                  <select onchange="preButtonEnable()" name="religion" class="custom-select" id="religion">
                                    <option value="">Select</option>
                                    <option value="Buddhism">Buddhism</option>
                                    <option value="Christianity">Christianity</option> 
                                    <option value="Hinduism">Hinduism</option> 
                                    <option value="Islam">Islam</option>
                                    <option value="Other">Others</option>
                                  </select>
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="cv-input-field">
                                  <label>Marital Status </label>
                                  <select onchange="preButtonEnable()" name="maritalStatus"  class="custom-select" id="inputGroupSelect01">                                    
                                    <option value="">Select</option>  
                                    <option value="Unmarried">Unmarried</option>
                                    <option value="Married">Married</option>
                                  </select>
                              </div>
                            </div>
                            <div class="col-md-12">
                              <div class="cv-input-field">
                                  <label>Nationality <span style="color: red">*</span></label>
                                   <input onchange="preButtonEnable()" type="text" name="nationality" id="nationality" placeholder="EX: Bangladeshi">
                              </div>
                            </div>
                            <div class="col-md-12">
                              <div class="cv-input-field">
                                  <label>National ID</label>
                                   <input onchange="preButtonEnable()" type="number" name="nationalId" placeholder="Ex: 12345">
                              </div>
                            </div>
                            <div class="col-md-12">
                              <div class="cv-input-field">
                                  <label>E-mail <span style="color: red">*</span></label>
                                   <input onchange="preButtonEnable()" type="email" id="email" name="email" placeholder="E-mail">
                              </div>
                            </div>
                              <div class="col-md-12">
                              <div class="cv-input-field">
                                  <label>Phone Number <span style="color: red">*</span></label>
                                   <input onchange="preButtonEnable()" type="number" name="phoneNumber" id="phoneNumber" autofocus="off" placeholder="Ex: 8801XXXXX">
                              </div>
                            </div>

                            <div class="col-md-12">
                              <div class="cv-input-field">
                                  <label>Present Address <span style="color: red">*</span></label>
                                   <input onchange="preButtonEnable()" type="text" id="presentAddress" name="presentAddress" placeholder="Present Address">
                              </div>
                            </div>
                            <div class="col-md-12">
                              <div class="cv-input-field">
                                  <label>Permanent Address</label>
                                   <input onchange="preButtonEnable()" type="text" name="permanentAddress" placeholder="Permanent Address">
                              </div>
                            </div>

                          </div>
                        </div>
                        <input disabled id="btPersonal" type="button" name="next" class="next action-button" value="Continue" />
                      </fieldset>
                      <!-- Fieldset Start -->
                      <fieldset class="block-750">
                          <div class="tabpanel-innr">
                              <div class="row">
                                  <div id="mainEduDiv">
                                      <div id="eduDiv1">
                                          <div class="col-md-12">
                                              <div class="tabpanel-head">
                                                  <h5>Education 1</h5>
{{--                                                  <a href="#"><i class="fa fa-trash" aria-hidden="true"></i> Remove</a>--}}
                                              </div>
                                          </div>
                                          <div class="col-sm-6">
                                              <div class="cv-input-field">
                                                  <label>Level of Education <span style="color: red">*</span></label>
                                                  <input onchange="eduButtonEnable()" type="text" id="level_of_education" name="levelOfEducation[]" placeholder="Ex: SSC">
                                              </div>
                                          </div>
                                          <div class="col-sm-6">
                                              <div class="cv-input-field">
                                                  <label>Board <span style="color: red">*</span></label>
                                                  <select onchange="eduButtonEnable()" name="board[]" class="custom-select" id="board">
                                                    <option value="">Select</option>
                                                    <option value="Barishal">Barishal</option>
                                                    <option value="Chattogram">Chattogram</option>                                                      
                                                      <option value="Cumilla">Cumilla</option>
                                                      <option value="Dhaka">Dhaka</option>
                                                      <option value="Dinajpur">Dinajpur</option>
                                                      <option value="Jashore">Jashore</option>
                                                      <option value="Mymensingh">Mymensingh</option>
                                                      <option value="Rajshahi">Rajshahi</option>
                                                      <option value="Sylhet">Sylhet</option>
                                                      <option value="Madrasah">Madrasah</option>
                                                      <option value="Technical">Technical</option>
                                                  </select>
                                              </div>
                                          </div>

                                          <div class="col-md-12">
                                              <div class="cv-input-field">
                                                  <label>Institute Name <span style="color: red">*</span></label>
                                                  <input onchange="eduButtonEnable()" type="text" name="instituteName[]" id="institute_name" placeholder="Ex: SSC Institute Name">
                                              </div>
                                          </div>
                                          <div class="col-sm-6">
                                              <div class="cv-input-field">
                                                  <label>Result Type <span style="color: red">*</span></label>
                                                  <select onchange="eduButtonEnable()" class="custom-select" name="resultType[]" id="result_type">
                                                    <option value="">Select</option>  
                                                    <option value="GRADE">GRADE</option>
                                                      <option value="CLASS">CLASS</option>
                                                  </select>
                                              </div>
                                          </div>
                                          <div class="col-sm-6">
                                              <div class="cv-input-field">
                                                  <label>Result <span style="color: red">*</span></label>
                                                  <input onchange="eduButtonEnable()" type="text" name="result[]" id="result" placeholder="Result">
                                              </div>
                                          </div>
                                          <div class="col-sm-6">
                                              <div class="cv-input-field">
                                                  <label>Year of Passing <span style="color: red">*</span></label>
                                                  <input onchange="eduButtonEnable()" type="number" name="passingYear[]" id="passing_year" placeholder="Year of Passing">
                                              </div>
                                          </div>
                                          <div class="col-sm-6">
                                              <div class="cv-input-field">
                                                  <label>Duration <span style="color: red">*</span></label>
                                                  <input onchange="eduButtonEnable()" type="number" name="duration[]" id="duration" placeholder="Duration">
                                              </div>
                                          </div>
                                      </div>
                                      <div id="eduDiv2">
                                          <div class="col-md-12">
                                              <div class="tabpanel-head" style="border-top:1px solid#e1e1e6;padding-top: 30px;">
                                                  <h5>Education 2</h5>
{{--                                                  <a href="#"><i class="fa fa-trash" aria-hidden="true"></i> Remove</a>--}}
                                              </div>
                                          </div>
                                          <div class="col-sm-6">
                                              <div class="cv-input-field">
                                                  <label>Level of Education</label>
                                                  <input onchange="eduButtonEnable()" type="text" name="levelOfEducation[]" placeholder="EX: SSC">
                                              </div>
                                          </div>
                                          <div class="col-sm-6">
                                              <div class="cv-input-field">
                                                  <label>Board</label>
                                                  <select onchange="eduButtonEnable()" name="board[]" class="custom-select" id="inputGroupSelect01">
                                                    <option value="">Select</option>  
                                                    <option value="Barishal">Barishal</option>
                                                    <option value="Chattogram">Chattogram</option>                                                      
                                                      <option value="Cumilla">Cumilla</option>
                                                      <option value="Dhaka">Dhaka</option>
                                                      <option value="Dinajpur">Dinajpur</option>
                                                      <option value="Jashore">Jashore</option>
                                                      <option value="Mymensingh">Mymensingh</option>
                                                      <option value="Rajshahi">Rajshahi</option>
                                                      <option value="Sylhet">Sylhet</option>
                                                      <option value="Madrasah">Madrasah</option>
                                                      <option value="Technical">Technical</option>
                                                  </select>
                                              </div>
                                          </div>

                                          <div class="col-md-12">
                                              <div class="cv-input-field">
                                                  <label>Institute Name</label>
                                                  <input onchange="eduButtonEnable()" type="text" name="instituteName[]" placeholder="Institute Name">
                                              </div>
                                          </div>
                                          <div class="col-sm-6">
                                              <div class="cv-input-field">
                                                  <label>Result Type</label>
                                                  <select onchange="eduButtonEnable()" name="resultType[]" class="custom-select" id="inputGroupSelect01">
                                                    <option value="">Select</option>  
                                                    <option value="GRADE">GRADE</option>
                                                      <option value="CLASS">Class</option>
                                                  </select>
                                              </div>
                                          </div>
                                          <div class="col-sm-6">
                                              <div class="cv-input-field">
                                                  <label>Result</label>
                                                  <input onchange="eduButtonEnable()" type="text" name="result[]" placeholder="Result">
                                              </div>
                                          </div>
                                          <div class="col-sm-6">
                                              <div class="cv-input-field">
                                                  <label>Year of Passing</label>
                                                  <input onchange="eduButtonEnable()" type="number" name="passingYear[]" placeholder="Year of Passing">
                                              </div>
                                          </div>
                                          <div class="col-sm-6">
                                              <div class="cv-input-field">
                                                  <label>Duration</label>
                                                  <input onchange="eduButtonEnable()" type="number" name="duration[]" placeholder="Duration">
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-md-12">
                                      <div class="cv-add-btn">
                                          <button type="button" id="eduDivBtn" data-myval="2">Add Another</button>
                                      </div>
                                  </div>
                              </div>
                          </div>
                          <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                          <input disabled type="button" name="next" class="next action-button" id="btEducation" value="Continue" />
                      </fieldset>
                      <!-- Fieldset Start -->
                      <fieldset class="block-750">
                          <div class="tabpanel-innr">
                              <div class="row">
                                  <div id="mainWorkDiv">
                                      <div id="workDiv1">
                                          <div class="col-md-12">
                                              <div class="tabpanel-head">
                                                  <h5>Work 1</h5>
{{--                                                  <a href="#"><i class="fa fa-trash" aria-hidden="true"></i> Remove</a>--}}
                                              </div>
                                          </div>
                                          <div class="col-md-12">
                                              <div class="cv-input-field">
                                                  <label>Company Name <span style="color: red">*</span></label>
                                                  <input onchange="workButtonEnable()" type="text" name="companyName[]" id="company_name1" placeholder="Company Name">
                                              </div>
                                          </div>
                                          <div class="col-md-12">
                                              <div class="cv-input-field">
                                                  <label>Designation <span style="color: red">*</span></label>
                                                  <input onchange="workButtonEnable()" type="text" name="designation[]" id="designation1" placeholder="Designation">
                                              </div>
                                          </div>
                                          <div class="col-md-12">
                                              <div class="cv-input-field">
                                                  <label>Key Responsibility <span style="color: red">*</span></label>
                                                  <input onchange="workButtonEnable()" type="text" name="keyResponsibility[]" id="key_responsibility1" placeholder="Key Responsibility">
                                              </div>
                                          </div>
                                          <div class='col-sm-6'>
                                              <div class="cv-input-field">
                                                  <label>Starting Date <span style="color: red">*</span></label>
                                                  <input onchange="workButtonEnable()" type="date" id="jab_start_date1" name="jobStartDate[]">
                                              </div>
                                          </div>
                                          <div class='col-sm-6'>
                                              <div class="cv-input-field inputtype-checkbox">
                                                  <label>End Date</label>
                                                  <input onchange="workButtonEnable()" readonly type="date" id="jab_end_date1" name="jobEndDate[]">
                                                  <label class="container">Continuing
                                                      <input name="jobContinue[]" id="jobContinue1" onclick="jobDateControl(1)" value="1" type="checkbox">
                                                      <span class="checkmark"></span>
                                                  </label>
                                              </div>
                                          </div>
                                      </div>
                                      <div id="workDiv2">
                                          <div class="col-md-12">
                                              <div class="tabpanel-head" style="border-top:1px solid#e1e1e6;padding-top: 30px;">
                                                  <h5>Work 2</h5>
{{--                                                  <a href="#"><i class="fa fa-trash" aria-hidden="true"></i> Remove</a>--}}
                                              </div>
                                          </div>
                                          <div class="col-md-12">
                                              <div class="cv-input-field">
                                                  <label>Company Name</label>
                                                  <input type="text" name="companyName[]" placeholder="Company Name">
                                              </div>
                                          </div>
                                          <div class="col-md-12">
                                              <div class="cv-input-field">
                                                  <label>Designation</label>
                                                  <input onchange="workButtonEnable()" type="text" name="designation[]" id="designation1" placeholder="Designation">
                                              </div>
                                          </div>
                                          <div class="col-md-12">
                                              <div class="cv-input-field">
                                                  <label>Key Responsibility</label>
                                                  <input type="text" name="keyResponsibility[]" placeholder="Key Responsibility">
                                              </div>
                                          </div>
                                          <div class='col-sm-6'>
                                              <div class="cv-input-field">
                                                  <label>Starting Date</label>
                                                  <input type="date" onchange="jobDateRestrict()" name="jobStartDate[]" id="jab_start_date2">
                                              </div>
                                          </div>
                                          <div class='col-sm-6'>
                                              <div class="cv-input-field inputtype-checkbox">
                                                  <label>End Date</label>
                                                  <input type="date" readonly name="jobEndDate[]" id="jab_end_date2">
                                                  <label class="container">Continuing
                                                      <input name="jobContinue[]" id="jobContinue2" onclick="jobDateControl(0)" type="checkbox" value="1">
                                                      <span class="checkmark"></span>
                                                  </label>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-md-12">
                                      <div class="cv-add-btn">
                                          <button type="button" id="workDivBtn" data-myval="2">Add Another</button>
                                      </div>
                                  </div>
                              </div>
                          </div>
                          <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                          <input type="button" disabled name="next" class="next action-button" id="btWork" value="Continue" />
                      </fieldset>
                      <!-- Fieldset Start -->
                      <fieldset class="block-750">
                          <div class="tabpanel-innr">
                            <div class="row">
                                <div id="mainTrainingDiv">
                                    <div id="trainingDiv1">
                             <div class="col-md-12">
                               <div class="tabpanel-head">
                                 <h5>Training</h5>
                                 {{-- <a href="#"><i class="fa fa-trash" aria-hidden="true"></i> Remove</a> --}}
                                </div>
                             </div>
                             
                             <div class="col-sm-12">
                               <div class="cv-input-field">
                                  <label>Training Title</label>
                                   <input onchange="skillButtonEnable()" type="text" name="trainingTitle[]" id="training_title" placeholder="Training Title">
                                </div>
                             </div>
                             <div class="col-sm-6">
                               <div class="cv-input-field">
                                  <label>Institute Name </label>
                                   <input onchange="skillButtonEnable()" type="text" name="trainingInstituteName[]" id="institute_name" placeholder="Institute Name">
                                </div>
                             </div>
                             <div class="col-sm-6">
                               <div class="cv-input-field">
                                  <label>Country </label>
                                  <select onchange="skillButtonEnable()" class="custom-select" name="trainingCountry[]" id="skill_country">
                                    <option value="">Select</option>   
                                    <option value="Bangladesh">Bangladesh</option>                                        
                                  </select>
                               </div>
                             </div>
                             <div class='col-sm-6'>
                                <div class="cv-input-field">
                                   <label>Training Covered</label>
                                   <input onchange="skillButtonEnable()" type="text" name="trainingCovered[]" placeholder="Training Covered">
                                </div>
                             </div>
                             <div class="col-sm-6">
                               <div class="cv-input-field">
                                  <label>Training Year</label>
                                  <select onchange="skillButtonEnable()" class="custom-select" name="trainingYear[]" id="inputGroupSelect01">
                                    <option value="">Select</option>
                                    <option value="2014">2014</option>
                                    <option value="2015">2015</option>
                                    <option value="2016">2016</option>
                                    <option value="2017">2017</option>
                                    <option value="2018">2018</option>
                                    <option value="2019">2019</option>
                                    <option value="2020">2020</option>
                                    <option value="2021">2021</option>
                                    <option value="2022">2022</option>
                                    <option value="2023">2023</option>
                                    <option value="2024">2024</option>
                                  </select>
                               </div>
                             </div>
                             <div class='col-sm-6'>
                                <div class="cv-input-field">
                                   <label>Duration</label>
                                   <input onchange="skillButtonEnable()" type="text"  name="trainingDuration[]" placeholder="Duration">
                                </div>
                             </div>
                             <div class="col-sm-6">
                               <div class="cv-input-field">
                                  <label>Location</label>
                                   <input onchange="skillButtonEnable()" type="text" name="trainingLocation[]" placeholder="Location">
                               </div>
                             </div>
                            </div>
                                </div>
                            
                             {{--<div class='col-sm-12'>
                                <div class="cv-input-field" style="border-bottom:1px solid#e1e1e6; padding-bottom: 30px;">
                                   <label>Institute Name</label>
                                   <input type="text" name="" placeholder="Institute Name">
                                </div>
                             </div>--}}
                             {{--<div class='col-sm-12'>
                               <h4 style="margin-top:0;margin-bottom: 20px;font-size: 18px;color: #312D60;">Skill</h4>
                               <div class="tag-area">
                                  <!-- <label for="tag-input" class="label">Add Languages</label> -->
                                  <ul>
                                      <input onchange="skillButtonEnable()" name="skill" type="text" class="tag-input" id="tag-input" />
                                  </ul>
                               </div>
                             </div>--}}
                                <div class="col-sm-12">
                                    <div class="cv-input-field">
                                        <label>Skill</label>
                                        <input onchange="skillButtonEnable()" type="text" name="skills" placeholder="Eg: Skill1, Skill2, Skill3">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="cv-add-btn">
                                        <button type="button" id="trainingDivBtn" data-myval="1">Add Another</button>
                                    </div>
                                </div>
                            </div>
                          </div>
                          <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                          <input type="button" name="next" class="next action-button" id="btSkill" value="Continue" />
                      </fieldset>
                      <!-- Fieldset Start -->
                      <fieldset class="block-750">
                          <div class="tabpanel-innr">
                              <div class="row">
                                  <div id="mainRefDiv">
                                      <div id="refDiv1">
                                        <div class="col-md-12">
                                            {{-- <div class="cv-input-field">
                                               <label>Career Objective</label>
                                               <select onchange="careerObjectiveChange()" id="careerObjective" class="custom-select" name="careerObjective">
                                                 <option value="">Select</option>
                                                 <option value="To work in an organization which provides me with ample opportunities to enhance my skills and knowledge along with contributing to the growth of the organisation.">To work in an organization which provides me with ample opportunities to enhance my skills and knowledge along with contributing to the growth of the organisation.</option>
                                                 <option value="To explore the challenges and opportunities of real job environment and to work alone and with 
                                                 other to achieve personal as well as organization goal with merit, diversity and commitment.">To explore the challenges and opportunities of real job environment and to work alone and with 
                                                 other to achieve personal as well as organization goal with merit, diversity and commitment.</option>
                                                 <option value="To utilize my technical skills for achieving the target and developing the best performance in the organization. I would like to implement my innovative ideas, skills and creativity for accomplishing the projects.">To utilize my technical skills for achieving the target and developing the best performance in the organization. I would like to implement my innovative ideas, skills and creativity for accomplishing the projects.</option>                                                
                                                 <option value="Other">Other</option>
                                                </select>
                                            </div> --}}

                                            <div class="select-dep form-group cv-input-field">
                                                <label >Career Objective</label>
                                                <div class="select-dep">
                                                  <select name="careerObjective" onchange="careerObjectiveChange()" id="careerObjective" class="selectpicker form-control" title="Select">
                                                    <option value="To work in an organization which provides me with ample opportunities to enhance my skills and knowledge along with contributing to the growth of the organisation.">To work in an organization which provides me with ample opportunities to enhance my skills and knowledge along with contributing to the growth of the organisation.</option>
                                                    <option value="To explore the challenges and opportunities of real job environment and to work alone and with 
                                                    other to achieve personal as well as organization goal with merit, diversity and commitment.">To explore the challenges and opportunities of real job environment and to work alone and with 
                                                        other to achieve personal as well as organization goal with merit, diversity and commitment.</option>
                                                    <option value="To utilize my technical skills for achieving the target and developing the best performance in the organization. I would like to implement my innovative ideas, skills and creativity for accomplishing the projects.">To utilize my technical skills for achieving the target and developing the best performance in the organization. I would like to implement my innovative ideas, skills and creativity for accomplishing the projects.</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                                </div>
                                              </div>
                                          </div>
                                          <div class="col-md-12" id="objectiveDiv" hidden>
                                              <div class="cv-input-field">
                                                  {{-- <label>Career Objective</label> --}}
                                                  <textarea name="careerObjectiveOther" placeholder="Write your text here"></textarea>
                                              </div>
                                          </div>
                                          <div class="col-md-12">
                                              <div class="tabpanel-head">
                                                  <h5>Reference 1</h5>
{{--                                                  <a href="#"><i class="fa fa-trash" aria-hidden="true"></i> Remove</a>--}}
                                              </div>
                                          </div>
                                          <div class='col-sm-6'>
                                              <div class="cv-input-field">
                                                  <label>First Name <span style="color: red">*</span></label>
                                                  <input onchange="othButtonEnable()" type="text" name="refFirstName[]" id="refFirstName" placeholder="First Name">
                                              </div>
                                          </div>
                                          <div class='col-sm-6'>
                                              <div class="cv-input-field">
                                                  <label>Last Name <span style="color: red">*</span></label>
                                                  <input onchange="othButtonEnable()" type="text" name="refLastName[]" id="refLastName" placeholder="Last Name">
                                              </div>
                                          </div>
                                          <div class='col-sm-12'>
                                              <div class="cv-input-field">
                                                  <label>Designation <span style="color: red">*</span></label>
                                                  <input onchange="othButtonEnable()" type="text" id="refDesignation" name="refDesignation[]" placeholder="Designation">
                                              </div>
                                          </div>
                                          <div class='col-sm-12'>
                                              <div class="cv-input-field">
                                                  <label>Contact Number <span style="color: red">*</span></label>
                                                  <input onchange="othButtonEnable()" type="number" id="refContactNumber" name="refContactNumber[]" autofocus="off" placeholder="Contact Number">
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                      <div class="col-md-12">
                                          <div class="cv-add-btn">
                                              <button type="button" id="refDivBtn" data-myval="1">Add Another</button>
                                          </div>
                                      </div>
                                      <div class="col-sm-12">
                                        <style>
                                            /* .template .form-check-inline{
                                                position: relative;
                                                padding-left: 20px;
                                                margin-right: 30px;
                                            }
                                            .template .form-check-inline input {
                                                position: absolute;
                                                left: 0;
                                                top: 0;
                                                margin-top: 2px;
                                            }
                                            .template .form-check-inline label{
                                                margin-bottom: 0
                                            } */
                                        </style>
                                        <div class="cv-input-field">
                                           <label style="margin-bottom: 20px">Select Template</label>
                                        <div class="template" style="display: flex">
                                           <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="resumePreview" id="inlineRadio1" value="default" checked>
                                            <label class="form-check-label" for="inlineRadio1">DEFAULT</label>
                                          </div>
                                          <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="resumePreview" id="inlineRadio2" value="account">
                                            <label class="form-check-label" for="inlineRadio2">ACCOUNT</label>
                                          </div>
                                          <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="resumePreview" id="inlineRadio3" value="it">
                                            <label class="form-check-label" for="inlineRadio3">IT</label>
                                          </div>
                                          <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="resumePreview" id="inlineRadio4" value="marketing">
                                            <label class="form-check-label" for="inlineRadio2">MARKETING</label>
                                          </div>
                                          <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="resumePreview" id="inlineRadio5" value="mechanical">
                                            <label class="form-check-label" for="inlineRadio3">MECHANICAL</label>
                                          </div>
                                          <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="resumePreview" id="inlineRadio5" value="dataEntry">
                                            <label class="form-check-label" for="inlineRadio3">DATA ENTRY</label>
                                          </div>
                                          <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="resumePreview" id="inlineRadio5" value="callCenter">
                                            <label class="form-check-label" for="inlineRadio3">CALL CENTER</label>
                                          </div>
                                        </div>
                                        </div>
                                      </div>

                              </div>
                          </div>
                          <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                          <input type="submit" disabled name="next" class="next action-button" id="btReference" value="Submit" />
                      </fieldset>
                </form>
          </div><!-- End Of resume-main-block -->
        </div>
      </div>
  </div>
</section><!-- end of .resume-content-wrp -->

@endsection


@section('js')
<script src="{{asset('cv/assets/js/bootstrap-select.js')}}"></script>

<script>
    document.getElementById('phoneNumber').addEventListener('input', function () {
      let value = this.value;
      if (value.length > 11) {
        this.value = value.slice(0, 11); // Limiting to 3 digits
      }
    });
  </script>
  <script>
    document.getElementById('refContactNumber').addEventListener('input', function () {
      let value = this.value;
      if (value.length > 11) {
        this.value = value.slice(0, 11); // Limiting to 3 digits
      }
    });
  </script>

<script type="text/javascript">

    function preButtonEnable(){

        var firstNameElement = document.getElementById("firstName");
        var lastNameElement = document.getElementById("lastName");
        var fatherNameElement = document.getElementById("fatherName");
        var motherNameElement = document.getElementById("motherName");
        var genderElement = document.getElementById("gender");
        var dateOfBirthElement = document.getElementById("dateOfBirth");
        var religionElement = document.getElementById("religion");
        var nationalityElement = document.getElementById("nationality");
        var phoneNumberElement = document.getElementById("phoneNumber");
        var emailElement = document.getElementById("email");
        var presentAddressElement = document.getElementById("presentAddress");

        // Get the value of the input element
        var firstName = firstNameElement.value;
        var lastName = lastNameElement.value;
        var fatherName = fatherNameElement.value;
        var motherName = motherNameElement.value;
        var gender = genderElement.value;
        var dateOfBirth = dateOfBirthElement.value;
        var religion = religionElement.value;
        var nationality = nationalityElement.value;
        var phoneNumber = phoneNumberElement.value;
        var email = emailElement.value;
        var presentAddress = presentAddressElement.value; 

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        // alert(firstName);
        if(firstName!='' && lastName!='' && gender!='' && fatherName!='' && motherName!='' && dateOfBirth!='' && religion!='' && nationality!='' && phoneNumber!='' && (emailPattern.test(email)) && presentAddress!=''){
            var button = document.getElementById("btPersonal");
            button.disabled = false;
            // alert('ok');
        }else{
            var preButton = document.getElementById("btPersonal");
            preButton.disabled = true;
            // alert('not ok')
        }

    }

    function eduButtonEnable(){

        var levelOfEducationElement = document.getElementById("level_of_education");
        var boardElement = document.getElementById("board");
        var instituteNameElement = document.getElementById("institute_name");


        var resultTypeElement = document.getElementById("result_type");
        var resultElement = document.getElementById("result");
        var passingYearElement = document.getElementById("passing_year");
        var durationElement = document.getElementById("duration");

        // Get the value of the input element
        var levelOfEducation = levelOfEducationElement.value;
        var board = boardElement.value;
        var instituteName = instituteNameElement.value;

        var resultType = resultTypeElement.value;
        var result = resultElement.value;
        var passingYear = passingYearElement.value;
        var duration = durationElement.value;

        // alert(levelOfEducation);
        if(levelOfEducation!='' && board!='' && instituteName!='' && resultType!='' && result!='' && passingYear!='' && duration!='' ){
            var eduButton = document.getElementById("btEducation");
            eduButton.disabled = false;
            //  alert('ok');
        }else{
            var eduButton = document.getElementById("btEducation");
            eduButton.disabled = true;
            //  alert('not ok');
        }
    }


    $("#jab_start_date1").change(function() {
                var job_start_date = $("#jab_start_date1").val();
                $("#jab_end_date1").prop('readonly', false);
                $("#jab_end_date1").attr("min", job_start_date);
            });

            
            function jobDateRestrict(){
                var btnWorkValue = $('#workDivBtn').data('myval');
                var job_start_date_new = $("#jab_start_date"+btnWorkValue).val();
                $("#jab_end_date"+btnWorkValue).prop('readonly', false);
                $("#jab_end_date"+btnWorkValue).attr("min", job_start_date_new);
            }

            // $("#jab_start_date"+btnWorkValue).change(function() {
            //     alert(btnWorkValue);
            //     var job_start_date_new = $("#jab_start_date"+btnWorkValue).val();
            //     $("#jab_end_date"+btnWorkValue).prop('disabled', false);
            //     $("#jab_end_date"+btnWorkValue).attr("min", job_start_date_new);
            // });


            function jobDateControl(id){
                if(id==1){
                    var checkboxValue = document.getElementById('jobContinue1');
                    if(checkboxValue.checked){
                        $("#jab_end_date1").val('');
                        $("#jab_end_date1").prop('readonly', true);
                    }else{
                        $("#jab_end_date"+btnValue).val('');
                        $("#jab_end_date1").prop('readonly', false);
                    }                    
                }else{
                    var btnValue = $('#workDivBtn').data('myval');
                    var checkboxValue =  document.getElementById("jobContinue"+btnValue);
                    if(checkboxValue.checked){  
                        $("#jab_end_date"+btnValue).val('');                      
                        $("#jab_end_date"+btnValue).prop('readonly', true);
                    }else{
                        $("#jab_end_date"+btnValue).val('');
                        $("#jab_end_date"+btnValue).prop('readonly', false);
                    }                    
                }                
            }

    function workButtonEnable(){

        var companyNameElement = document.getElementById("company_name1");
        var designationElement = document.getElementById("designation1");
        var keyResponsibilityElement = document.getElementById("key_responsibility1");
        var jabStartDateElement = document.getElementById("jab_start_date1");

        // Get the value of the input element
        var companyName = companyNameElement.value;
        var designation = designationElement.value;
        var keyResponsibility = keyResponsibilityElement.value;
        var jabStartDate = jabStartDateElement.value;

        // alert(companyName);
        if(companyName!='' && designation!='' && keyResponsibility!='' && jabStartDate!='' ){
            var workButton = document.getElementById("btWork");
            workButton.disabled = false;
            // alert('ok');
        }else{
            var workButton = document.getElementById("btWork");
            workButton.disabled = true;
            // alert('not ok')
        }

    }

    function skillButtonEnable(){

        // var trainingTitleElement = document.getElementById("training_title");
        // var instituteNameElement = document.getElementById("institute_name");
        // var skillCountryElement = document.getElementById("skill_country");

        // // Get the value of the input element
        // var trainingTitle = trainingTitleElement.value;
        // var instituteName = instituteNameElement.value;
        // var skillCountry = skillCountryElement.value;

        // // alert(firstName);
        // if(trainingTitle!='' && instituteName!='' && skillCountry!='' ){
        //     var skillButton = document.getElementById("btSkill");
        //     skillButton.disabled = false;
        //     // alert('ok');
        // }else{
        //     var skillButton = document.getElementById("btSkill");
        //     skillButton.disabled = true;
        //     // alert('not ok')
        // }

    }

    function othButtonEnable(){

        var refFirstNameElement = document.getElementById("refFirstName");
        var refLastNameElement = document.getElementById("refLastName");
        var refDesignationElement = document.getElementById("refDesignation");
        var refContactNumberElement = document.getElementById("refContactNumber");

        // Get the value of the input element
        var refFirstName = refFirstNameElement.value;
        var refLastName = refLastNameElement.value;
        var refDesignation = refDesignationElement.value;
        var refContactNumber = refContactNumberElement.value;

        // alert(firstName);
        if(refFirstName!='' && refLastName!='' && refDesignation!='' && refContactNumber !='' ){
            var referenceButton = document.getElementById("btReference");
            referenceButton.disabled = false;
            // alert('ok');
        }else{
            var referenceButton = document.getElementById("btReference");
            referenceButton.disabled = true;
            // alert('not ok')
        }

    }

    function careerObjectiveChange(){
        var selectedValue = $('#careerObjective').val();
        if(selectedValue=='Other'){
            $('#objectiveDiv').show();
        }else{
            $('#objectiveDiv').hide();
        }
    }


    $(document).on('click', '#eduDivBtn', function() {
        var btnValue = $('#eduDivBtn').data('myval'); //getter
        btnValue += 1;
        $('#eduDivBtn').data('myval', btnValue);
            $("#mainEduDiv").append(`
                <div id="eduDiv${btnValue}">
                          <div class="col-md-12">
                              <div class="tabpanel-head" style="border-top:1px solid#e1e1e6;padding-top: 30px;">
                                  <h5>Education ${btnValue}</h5>
                                  <a href="#" onclick="removeEduDiv(${btnValue})"><i class="fa fa-trash" aria-hidden="true"></i> Remove</a>
                              </div>
                          </div>
                          <div class="col-sm-6">
                              <div class="cv-input-field">
                                  <label>Level of Education</label>
                                  <input onchange="eduButtonEnable()" type="text" name="levelOfEducation[]" placeholder="EX:SSC">
                              </div>
                          </div>
                          <div class="col-sm-6">
                              <div class="cv-input-field">
                                  <label>Board</label>
                                  <select onchange="eduButtonEnable()" name="board[]" class="custom-select" id="inputGroupSelect01">
                                    <option value="">Select</option>  
                                    <option value="Barishal">Barishal</option>
                                                    <option value="Chattogram">Chattogram</option>                                                      
                                                      <option value="Cumilla">Cumilla</option>
                                                      <option value="Dhaka">Dhaka</option>
                                                      <option value="Dinajpur">Dinajpur</option>
                                                      <option value="Jashore">Jashore</option>
                                                      <option value="Mymensingh">Mymensingh</option>
                                                      <option value="Rajshahi">Rajshahi</option>
                                                      <option value="Sylhet">Sylhet</option>
                                                      <option value="Madrasah">Madrasah</option>
                                                      <option value="Technical">Technical</option>
                                  </select>
                              </div>
                          </div>

                          <div class="col-md-12">
                              <div class="cv-input-field">
                                  <label>Institute Name</label>
                                  <input onchange="eduButtonEnable()" type="text" name="instituteName[]" placeholder="Ex: SSC Institute Name">
                              </div>
                          </div>
                          <div class="col-sm-6">
                              <div class="cv-input-field">
                                  <label>Result Type</label>
                                  <select onchange="eduButtonEnable()" name="resultType[]" class="custom-select" id="inputGroupSelect01">
                                    <option value="">Select</option>  
                                    <option value="GRADE">GRADE</option>
                                      <option value="CLASS">CLASS</option>
                                  </select>
                              </div>
                          </div>
                          <div class="col-sm-6">
                              <div class="cv-input-field">
                                  <label>Result</label>
                                  <input onchange="eduButtonEnable()" type="text" name="result[]" placeholder="Result">
                              </div>
                          </div>
                          <div class="col-sm-6">
                              <div class="cv-input-field">
                                  <label>Year of Passing</label>
                                  <input onchange="eduButtonEnable()" type="number" name="passingYear[]" placeholder="Year of Passing">
                              </div>
                          </div>
                          <div class="col-sm-6">
                              <div class="cv-input-field">
                                  <label>Duration</label>
                                  <input onchange="eduButtonEnable()" type="number" name="duration[]" placeholder="Duration">
                              </div>
                          </div>
                      </div>
                `);
            });

    function removeEduDiv(id){
        $('#eduDiv' + id).remove();
        id -= 1;
        $('#eduDivBtn').data('myval', id);
    }

    $(document).on('click', '#workDivBtn', function() {
        var btnValue = $('#workDivBtn').data('myval'); //getter
        btnValue += 1;
        $('#workDivBtn').data('myval', btnValue);
        $("#mainWorkDiv").append(`
            <div id="workDiv${btnValue}">
                      <div class="col-md-12">
                          <div class="tabpanel-head" style="border-top:1px solid#e1e1e6;padding-top: 30px;">
                              <h5>Work ${btnValue}</h5>
                              <a href="#" onclick="removeWorkDiv(${btnValue})"><i class="fa fa-trash" aria-hidden="true"></i> Remove</a>
                          </div>
                      </div>
                      <div class="col-md-12">
                          <div class="cv-input-field">
                              <label>Company Name</label>
                              <input type="text" name="companyName[]" placeholder="Company Name">
                          </div>
                      </div>
                      <div class="col-md-12">
                          <div class="cv-input-field">
                              <label>Designation</label>
                              <input onchange="workButtonEnable()" type="text" name="designation[]" id="designation1" placeholder="Designation">
                          </div>
                      </div>
                      <div class="col-md-12">
                          <div class="cv-input-field">
                              <label>Key Responsibility</label>
                              <input type="text" name="keyResponsibility[]" placeholder="Key Responsibility">
                          </div>
                      </div>
                      <div class='col-sm-6'>
                          <div class="cv-input-field">
                              <label>Starting Date</label>
                              <input type="date" onchange="jobDateRestrict()" id="jab_start_date${btnValue}" name="jobStartDate[]">
                          </div>
                      </div>
                      <div class='col-sm-6'>
                          <div class="cv-input-field inputtype-checkbox">
                              <label>End Date</label>
                              <input type="date" disabled id="jab_end_date${btnValue}" name="jobEndDate[]">
                              <label class="container">Continuing
                                  <input name="jobContinue[]" id="jobContinue${btnValue}" onclick="jobDateControl(0)" type="checkbox" value="1">
                                  <span class="checkmark"></span>
                              </label>
                          </div>
                      </div>
                  </div>
            `);
                });

    function removeWorkDiv(id){
        $('#workDiv' + id).remove();
        id -= 1;
        $('#workDivBtn').data('myval', id);
    }


    $(document).on('click', '#trainingDivBtn', function() {
        var btnValue = $('#trainingDivBtn').data('myval'); //getter
        btnValue += 1;
        $('#trainingDivBtn').data('myval', btnValue);
        $("#mainTrainingDiv").append(`
        <div id="trainingDiv${btnValue}">
            <div class="col-md-12">
                               <div class="tabpanel-head">
                                 <h5>Training ${btnValue}</h5>
                                 <a href="#" onclick="removeTrainingDiv(${btnValue})"><i class="fa fa-trash" aria-hidden="true"></i> Remove</a>
                                </div>
                             </div>
                             <div class="col-sm-12">
                               <div class="cv-input-field">
                                  <label>Training Title</label>
                                   <input onchange="skillButtonEnable()" type="text" name="trainingTitle[]" id="training_title" placeholder="Training Title">
                                </div>
                             </div>
                             <div class="col-sm-6">
                               <div class="cv-input-field">
                                  <label>Institute Name </label>
                                   <input onchange="skillButtonEnable()" type="text" name="trainingInstituteName[]" id="institute_name" placeholder="Institute Name">
                                </div>
                             </div>
                             <div class="col-sm-6">
                               <div class="cv-input-field">
                                  <label>Country </label>
                                  <select onchange="skillButtonEnable()" class="custom-select" name="trainingCountry[]" id="skill_country">
                                    <option value="">Select</option>   
                                    <option value="Bangladesh">Bangladesh</option>                                        
                                  </select>
                               </div>
                             </div>
                             <div class='col-sm-6'>
                                <div class="cv-input-field">
                                   <label>Training Covered</label>
                                   <input onchange="skillButtonEnable()" type="text" name="trainingCovered[]" placeholder="Training Covered">
                                </div>
                             </div>
                             <div class="col-sm-6">
                               <div class="cv-input-field">
                                  <label>Training Year</label>
                                  <select onchange="skillButtonEnable()" class="custom-select" name="trainingYear[]" id="inputGroupSelect01">
                                    <option value="">Select</option>
                                    <option value="2014">2014</option>
                                    <option value="2015">2015</option>
                                    <option value="2016">2016</option>
                                    <option value="2017">2017</option>
                                    <option value="2018">2018</option>
                                    <option value="2019">2019</option>
                                    <option value="2020">2020</option>
                                    <option value="2021">2021</option>
                                    <option value="2022">2022</option>
                                    <option value="2023">2023</option>
                                    <option value="2024">2024</option>
                                  </select>
                               </div>
                             </div>
                             <div class='col-sm-6'>
                                <div class="cv-input-field">
                                   <label>Duration</label>
                                   <input onchange="skillButtonEnable()" type="text"  name="trainingDuration[]" placeholder="Duration">
                                </div>
                             </div>
                             <div class="col-sm-6">
                               <div class="cv-input-field">
                                  <label>Location</label>
                                   <input onchange="skillButtonEnable()" type="text" name="trainingLocation[]" placeholder="Location">
                               </div>
                             </div>
                            </div>
           `);
    });

    function removeTrainingDiv(id){
        $('#trainingDiv' + id).remove();
        id -= 1;
        $('#trainingDivBtn').data('myval', id);
    }


    $(document).on('click', '#refDivBtn', function() {
        var btnValue = $('#refDivBtn').data('myval'); //getter
        btnValue += 1;
        $('#refDivBtn').data('myval', btnValue);
        $("#mainRefDiv").append(`
            <div id="refDiv${btnValue}">
                  <div class="col-md-12">
                      <div class="tabpanel-head" style="border-top:1px solid#e1e1e6;padding-top: 30px;">
                          <h5>Reference ${btnValue}</h5>
                          <a href="#" onclick="removeRefDiv(${btnValue})"><i class="fa fa-trash" aria-hidden="true"></i> Remove</a>
                      </div>
                  </div>
                  <div class='col-sm-6'>
                      <div class="cv-input-field">
                          <label>First Name</label>
                          <input onchange="othButtonEnable()" type="text" name="refFirstName[]" id="refFirstName" placeholder="First Name">
                      </div>
                  </div>
                  <div class='col-sm-6'>
                      <div class="cv-input-field">
                          <label>Last Name</label>
                          <input onchange="othButtonEnable()" type="text" name="refLastName[]" id="refLastName" placeholder="Last Name">
                      </div>
                  </div>
                  <div class='col-sm-12'>
                      <div class="cv-input-field">
                          <label>Designation</label>
                          <input onchange="othButtonEnable()" type="text" id="refDesignation" name="refDesignation[]" placeholder="Designation">
                      </div>
                  </div>
                  <div class='col-sm-12'>
                      <div class="cv-input-field">
                          <label>Contact Number</label>
                          <input onchange="othButtonEnable()" type="text" name="refContactNumber[]" placeholder="Contact Number">
                      </div>
                  </div>
              </div>
           `);
    });

    function removeRefDiv(id){
        $('#refDiv' + id).remove();
        id -= 1;
        $('#refDivBtn').data('myval', id);
    }





  /**
   * @link https://github.com/hicodersofficial/custom-html-css-js-widgets/tree/main/tag-input-field
   * INSTAGRAM: @hi.coders
   */

  const tagInput = document.querySelector(".tag-input");
  const tagArea = document.querySelector(".tag-area");
  const ul = document.querySelector(".tag-area ul");
  const label = document.querySelector(".label");



  let tags = [];

  function addEvent(element) {
      tagArea.addEventListener("click", () => {
          element.focus();
      });

      element.addEventListener("focus", () => {
          tagArea.classList.add("active");
          label.classList.add("label-active");
      });

      element.addEventListener("blur", (e) => {
          tagArea.classList.remove("active");
          if (element.value === "" && tags.length === 0) {
              label.classList.remove("label-active");
          }
          if (!element.value.match(/^\s+$/gi) && element.value !== "") {
              tags.push(e.target.value.trim());
              element.value = "";
              renderTags();
          }
      });

      element.addEventListener("keydown", (e) => {
          console.log(e.keyCode);
          const value = e.target.value;
          if (
              (e.keyCode === 32 ||
                  e.keyCode === 13 ||
                  value[value.length - 1] === " ") &&
              !value.match(/^\s+$/gi) &&
              value !== ""
          ) {
              tags.push(e.target.value.trim());
              element.value = "";
              renderTags();
          }
          if (e.keyCode === 8 && value === "") {
              tags.pop();
              renderTags();
          }
      });
  }
  addEvent(tagInput);

  function renderTags() {
      ul.innerHTML = "";
      tags.forEach((tag, index) => {
          createTag(tag, index);
      });
      const input = document.createElement("input");
      input.type = "text";
      input.className = "tag-input";
      addEvent(input);
      ul.appendChild(input);
      input.focus();
      setTimeout(() => (input.value = ""), 0);
  }

  function createTag(tag, index) {
      const li = document.createElement("li");
      li.className = "tag";
      const text = document.createTextNode(tag);
      const span = document.createElement("span");
      span.className = "cross";
      span.dataset.index = index;
      span.addEventListener("click", (e) => {
          tags = tags.filter((_, index) => index != e.target.dataset.index);
          renderTags();
      });
      li.appendChild(text);
      li.appendChild(span);
      ul.appendChild(li);
  }




</script>


<script type="text/javascript">

  /*
  -------------------
   Step Form Js
  -------------------
  */

$(document).ready(function(){

var current_fs, next_fs, previous_fs; //fieldsets
var opacity;
var current = 1;
var steps = $("fieldset").length;



setProgressBar(current);

$(".next").click(function(){

current_fs = $(this).parent();
next_fs = $(this).parent().next();

    console.log(current_fs);
    console.log(next_fs);
    console.log(previous_fs);


//Add Class Active
$("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
$("#progressbar li a").eq($("fieldset").index(current_fs)).addClass("complete-active");

//show the next fieldset
next_fs.show();
//hide the current fieldset with style
current_fs.animate({opacity: 0}, {
step: function(now) {
// for making fielset appear animation
opacity = 1 - now;

current_fs.css({
'display': 'none',
'position': 'relative'
});
next_fs.css({'opacity': opacity});
},
duration: 500
});
setProgressBar(++current);
});

console.log(setProgressBar);

$(".previous").click(function(){

current_fs = $(this).parent();
previous_fs = $(this).parent().prev();

//Remove class active
$("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
$("#progressbar li a").eq($("fieldset").index(current_fs)).removeClass("complete-active");

//show the previous fieldset
previous_fs.show();

//hide the current fieldset with style
current_fs.animate({opacity: 0}, {
step: function(now) {
// for making fielset appear animation
opacity = 1 - now;

current_fs.css({
'display': 'none',
'position': 'relative'
});
previous_fs.css({'opacity': opacity});
},
duration: 500
});
setProgressBar(--current);
});

function setProgressBar(curStep){
var percent = parseFloat(100 / steps) * curStep;
percent = percent.toFixed();
$(".progress-bar")
.css("width",percent+"%")
}

$(".submit").click(function(){
return true;
})

});




 </script>

 <script>
    function show_image(id) {
        var file_id = '#profileImage';
        var image_id = 'upImage';
        var file = $(file_id + "[type=file]").get(0).files[0];
        if (file) {
            document.getElementById(image_id).src = URL.createObjectURL(file)
        }
    }
 </script>

@endsection



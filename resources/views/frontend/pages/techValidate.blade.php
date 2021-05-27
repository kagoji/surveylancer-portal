@extends('frontend.layouts.CommonApp')
@section('title', 'Techvalidate')
@section('content')
<!-- Page Content -->



<div class="secPad enterpriseWrap">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="secTop text-center">
                    <h6 class="mstt">Techvalidate</h6>
                    <h4 class="mst"><strong>New customer stories, none of the pain</strong></h4>
                    <p>Why do our customers use TechValidate?</p>
                    <button class="btn btn-success">See more use cases</button>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 col-sm-6 col-12">
                <div class="enterpriseItem">
                    <div class="enterItemInner text-center">
                        <div class="icon">
                            <img src="{{asset('frontend/image/icon1.png')}}" alt="icon">
                        </div>
                        <h6>Manage feedback data securely</h6>
                        <p>Protecting your confidential survey data is our highest priority. With encryption, SSO,
                            SSAE-16 SOC II compliant data centers, and our commitment to HIPAA and GDPR compliance,
                            we keep your data safe.</p>
                        <p class="readMore"><a href="#">Read More</a></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-12">
                <div class="enterpriseItem">
                    <div class="enterItemInner text-center">
                        <div class="icon">
                            <img src="{{asset('frontend/image/icon2.png')}}" alt="icon">
                        </div>
                        <h6>Manage feedback data securely</h6>
                        <p>Protecting your confidential survey data is our highest priority. With encryption, SSO,
                            SSAE-16 SOC II compliant data centers, and our commitment to HIPAA and GDPR compliance,
                            we keep your data safe.</p>
                        <p class="readMore"><a href="#">Read More</a></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-12">
                <div class="enterpriseItem">
                    <div class="enterItemInner text-center">
                        <div class="icon">
                            <img src="{{asset('frontend/image/icon3.png')}}" alt="icon">
                        </div>
                        <h6>Manage feedback data securely</h6>
                        <p>Protecting your confidential survey data is our highest priority. With encryption, SSO,
                            SSAE-16 SOC II compliant data centers, and our commitment to HIPAA and GDPR compliance,
                            we keep your data safe.</p>
                        <p class="readMore"><a href="#">Read More</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="chooseFormWrap secPad bgW">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-6 col-12">
                <div class="audienceLeftImg">
                    <img src="{{asset('frontend/image/cx2.png')}}" alt="img" class="img-fluid">
                </div>
            </div>
            <div class="col-md-6 col-sm-6 col-12">
                <div class="audienceContent">
                    <div class="audienceContentInner">
                        <h4>Fast, easy, and on demand</h4>
                        <p>Intuitive but powerful solutions guide you through the survey process whether you’re an
                            occasional researcher or insights professional.</p>
                        <p>Get insights anytime, anywhere with always-on market research tools, available 24/7.</p>
                        <p>Fast turnaround with additional Express Delivery options help you complete your project
                            in minutes vs. months.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

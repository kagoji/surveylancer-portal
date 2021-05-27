@extends('frontend.layouts.CommonApp')
@section('title', 'Delight more customers. Easily gather actionable customer feedback.')
@section('content')
    <!-- Page Content -->


    <div class="customerFeedBackWrap secPad">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-sm-12 col-12">
                    <div class="cusFeedBackSingleItem text-center">
                        <p>SURVEY PLATFORM</p>
                        <br>
                        <p><b>Need a flexible way to get customer feedback?</b></p>
                        <p>Create on-brand feedback surveys in minutes. Send surveys via multiple channels, easily
                            analyze your data, and share actionable insights with your team.
                        </p>
                        <button class="btn btn-success">See all plans</button>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12 col-12">
                    <div class="cusFeedBackSingleItem text-center">
                        <p>CX SOLUTION</p>
                        <br>
                        <p><b>Want expert help with your Net Promoter Score®?</b></p>
                        <p>Run effective customer experience programs with our dedicated NPS solution. Enjoy automated feedback collection, predictive analysis, and more.
                        </p>
                        <button class="btn btn-success">See how it works</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="secPad enterpriseWrap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="secTop text-center">
                        <h6 class="mstt">Enterprise</h6>
                        <h4 class="mst"><strong>Drive growth and innovation with a secure platform that works for your
                                entire team</strong></h4>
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



@endsection

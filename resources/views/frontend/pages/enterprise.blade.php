@extends('frontend.layouts.CommonApp')
@section('title', 'Enterprise')
@section('content')
    <!-- Page Content -->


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

    <div class="secPad BusinessProblemWrap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="secTop text-center">
                        <h6 class="mstt">Business</h6>
                        <h4 class="mst"><strong>Business problems are complicated. Your survey platform shouldn’t
                                be.</strong></h4>
                        <p>With a user-friendly experience, AI-driven features, and sophisticated functionality, it’s
                            easy to see why SurveyLancer is the survey platform of choice for businesses around the
                            world.</p>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-md-6 col-sm-6 col-12">
                    <div class="businessLeftContent">
                        <div class="leftSingleItem">
                            <h5>Easy to use</h5>
                            <p>Beloved for its power and simplicity, SurveyLancer is known for its user-friendly
                                experience. Capture the data you need fast. Get all the sophistication without the
                                complication.</p>
                        </div>
                        <div class="leftSingleItem">
                            <h5>A trusted favorite</h5>
                            <p>Most of your employees are familiar with our easy-to-use platform, so minimal training is
                                required. Get more responses from your recipients who also know and trust
                                SurveyLancer.</p>
                        </div>
                        <div class="leftSingleItem">
                            <h5>Plug and play</h5>
                            <p>We make onboarding seamless and can help migrate your survey data from other platforms.
                                Enterprise fits easily into most organizations with our vast array of integrations and
                                robust APIs.</p>
                        </div>
                        <div class="leftSingleItem">
                            <h5>Customized pricing</h5>
                            <p>We have pricing for businesses of all sizes to fit your organization's unique needs.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-sm-6 col-12">
                    <div class="businessLeftContent">
                        <div class="imgInner">
                            <img src="{{asset('frontend/image/SurveyLancer-enterprise-v2.png')}}" alt="" class="img-fluid"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>





@endsection

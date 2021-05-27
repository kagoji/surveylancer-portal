@extends('frontend.layouts.CommonApp')
@section('title', 'Audience')
@section('content')
    <!-- Page Content -->



    <div class="chooseFormWrap secPad">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="secTop text-center">
                        <h6 class="mstt">Audience</h6>
                        <h4 class="mst"><strong>Find your target audience now</strong></h4>
                        <button class="btn btn-success">Get started</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="chooseFormWrap secPad">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 col-sm-6 col-12">
                    <div class="audienceLeftImg">
                        <img src="{{asset('frontend/image/audience1.png')}}" alt="img" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-6 col-sm-6 col-12">
                    <div class="audienceContent">
                        <div class="audienceContentInner">
                            <h4>Data quality you can trust</h4>
                            <p>Select respondents from our proprietary panel or tap into panels from our partners who
                                hold the highest standards.</p>
                            <p>We use bot and fraud detection when recruiting and regularly calibrate our panels to
                                ensure our response quality is consistent.</p>
                            <p>We guarantee our data quality so you can be sure you’re getting the results you
                                ordered.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="chooseFormWrap secPad">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 col-sm-6 col-12">
                    <div class="audienceContent">
                        <div class="audienceContentInner">
                            <h4>Target who you want, when you want</h4>
                            <p>Tap into an audience of 144M+ people in 130+ countries using over 50 attributes. Our
                                respondent profiling is refreshed regularly so it's always up to date.</p>
                            <p>Access a representative sample with demographic balancing or choose more flexible
                                targeting.</p>
                            <p>Reach people in niche markets using custom screening questions that let you go beyond our
                                pre-profiled attributes.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-sm-6 col-12">
                    <div class="audienceLeftImg">
                        <img src="{{asset('frontend/image/audience2.png')}}" alt="img" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="chooseFormWrap secPad">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 col-sm-6 col-12">
                    <div class="audienceLeftImg">
                        <img src="{{asset('frontend/image/audience3.png')}}" alt="img" class="img-fluid">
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

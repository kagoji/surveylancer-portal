@extends('frontend.layouts.CommonApp')
@section('title', 'usabilla')
@section('content')
<!-- Page Content -->




<div class="chooseFormWrap secPad bgW">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-6 col-12">
                <div class="audienceContent">
                    <div class="audienceContentInner pl-3">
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
                    <img src="{{asset('frontend/image/cx1.png')}}" alt="img" class="img-fluid">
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
                    <img src="{{asset('frontend/image/cx.png')}}" alt="img" class="img-fluid">
                </div>
            </div>
            <div class="col-md-6 col-sm-6 col-12">
                <div class="audienceContent">
                    <div class="audienceContentInner pl-3  ">
                        <h4>Build a CX program that adapts to customer needs</h4>
                        <p>Quickly evolve your customer experience programs to meet changing customer needs. Use GetFeedback to:</p>
                        <ul class="cxList">
                            <li>Accelerate the launch of your CX program, without an army of paid consultants</li>
                            <li>Leverage pre-built templates and reports, and easily customize them to meet your specific needs</li>
                            <li>Tap into best practices baked into the product to set up your team for success</li>
                            <p><a href="#">Learn more at GetFeedback.com</a></p>
                        </ul>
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
            <div class="col-md-6 col-sm-6 col-12">
                <div class="audienceLeftImg">
                    <img src="{{asset('frontend/image/cx2.png')}}" alt="img" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

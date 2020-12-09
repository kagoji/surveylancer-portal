<header>
    <div id="indicators" class="carousel slide" data-ride="carousel">
        <!-- <ol class="carousel-indicators">
                <li data-target="#indicators" data-slide-to="0" class="active"></li>
                <li data-target="#indicators" data-slide-to="1"></li>
                <li data-target="#indicators" data-slide-to="2"></li>
            </ol> -->


        <div class="carousel-inner" role="listbox">
            <!-- Slide One - Set the background image for this slide in the line below -->
            <div class="carousel-item" style="background-image: url('{{asset('frontend/image/sliderImg01.png')}}');">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #FFB925;font-size: 20px;" class="display-6">Food</small>
                                <h1 class="bannerTitle">Most emerging city of Bangladesh! <br> Chittagong or Dhaka?</h1>
                                <!-- <h1 class="bannerTitle">We pay you for<br> your opinion</h1> -->
                                <!-- <h6 style="color: #cccccc;" class="">Which one would you prefer? Fuchka or Pasta?<br> Restaurant or Street Food? Share your thaughts.</h6> -->
                                <br>

                                <!-- @if(Session::get('hasLogin')== 'Yes')
                                        <a href='{{url("question/bWF6XzM=/0")}}' type="button" class="btn">Take This Survey</a>

                                @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                        <a href="{{url('visitor/bWF6XzM=')}}" type="button" class="btn">Take This Survey</a>
                                @endif -->

                                <a href="/survey/Telecom#SurveyCategoryWrap" type="button" class="btn">Survey</a>

                                @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)

                                &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- Slide Two - Set the background image for this slide in the line below -->
            <div class="carousel-item active" style="background-image: url('{{asset('frontend/image/sliderImg02.jpg')}}');">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">

                                <h1 style="color: #3a97e6;" class="bannerTitle">Chattogram VS Rajshahi<span style="font-size: 22px;line-height: 20px;display:block;">Prediction Quiz</span></h1>
                                <small style="color: #3a97e6;font-size: 20px;" class="display-6">WIN UP TO <br>10 GB MOBILE DATA!<br><br></small>
                                <!-- <h6 style="color: #3a97e6;" class="">What's your opinion?</h6>
                                <br> -->

                                <!-- @if(Session::get('hasLogin')== 'Yes')
                                <a href='{{url("question/bWF6XzU=/0")}}' type="button" class="btn">Take This Survey</a>

                                @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <a href="{{url('visitor/bWF6XzU=')}}" type="button" class="btn">Take This Survey</a>
                                @endif -->
<!-- Surveylancer_wants_to_know_your_opinion/bWF6XzE2 -->
                                <a href="/survey/Sports#SurveyCategoryWrap" type="button" class="btn" >Quiz has been ended.</a>

                                @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)

                                &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- Slide Three - Set the background image for this slide in the line below -->
            <div class="carousel-item" style="background-image: url('{{asset('frontend/image/sliderImg03.png')}}')">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #555555;font-size: 20px;" class="display-6">Bank</small>
                                <h1 style="color: #555555" class="bannerTitle">We pay you <br>for your opinion</h1>
                                <!-- <h6 style="color: #555555;" class="">Earn money freely from the best servey site in Bangladesh,<br>just join the survey, answer it and earn money!</h6>
                                <br> -->

                                <!-- @if(Session::get('hasLogin')== 'Yes')
                                <a href='{{url("question/bWF6XzU=/0")}}' type="button" class="btn">Take This Survey</a>

                                @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <a href="{{url('visitor/bWF6XzU=')}}" type="button" class="btn">Take This Survey</a>
                                @endif -->

                                <a href="/survey/Lifestyle#SurveyCategoryWrap" type="button" class="btn">Survey</a>

                                @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)

                                &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container controlarPoint">
            <div class="row">
                <div class="col-12">
                    <a class="carousel-control-prev" href="#indicators" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#indicators" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
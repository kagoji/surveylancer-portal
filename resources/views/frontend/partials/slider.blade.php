<header>
    <div id="indicators" class="carousel slide" data-ride="carousel">
        <!-- <ol class="carousel-indicators">
                <li data-target="#indicators" data-slide-to="0" class="active"></li>
                <li data-target="#indicators" data-slide-to="1"></li>
                <li data-target="#indicators" data-slide-to="2"></li>
            </ol> -->

        <div class="carousel-inner" role="listbox">
            <!-- Slide One - Set the background image for this slide in the line below -->
            

            <div class="carousel-item" style="background-image: url('https://surveylancer.com/frontend/image/food.png');">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #FFB925;font-size: 20px;" class="display-6"> FOOD </small>
                                <h1 class="bannerTitle">স্ট্রিটফুড নাকি রেস্টুরেন্ট এর খাবার?</h1>
                                <br>

                            @if(Session::get('hasLogin')== 'Yes')

                                <a href='{{url("question/bWF6XzIx/0")}}' type="button" class="btn">Survey</a>

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <a href='{{url("question/bWF6XzIx")}}' type="button" class="btn">Survey</a>
                            @endif


                            @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)

                                &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                            @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="carousel-item active" style="background-image: url('https://surveylancer.com/frontend/image/hand_sanitizer.jpg')">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #FFB925;font-size: 20px;" class="display-6">HEALTH CARE</small>
                                <h1 class="bannerTitle">আপনার পছন্দের স্যানিটাইজার</h1>
                                <br>

                            @if(Session::get('hasLogin')== 'Yes')

                                <a href='{{url("question/bWF6XzMx/0")}}' type="button" class="btn">Survey</a>

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <a href='{{url("question/bWF6XzMx")}}' type="button" class="btn">Survey</a>
                            @endif


                            @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)

                                &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                            @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item" style="background-image: url('https://surveylancer.com/frontend/image/tiktok_1.jpg');">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #FFB925;font-size: 20px;" class="display-6"> SOCIAL </small>
                                <h1 class="bannerTitle">টিকটক নিয়ে আপনার মতামত</h1>
                                <br>

                            @if(Session::get('hasLogin')== 'Yes')

                                <a href='{{url("question/bWF6XzIy/0")}}' type="button" class="btn">Survey</a>

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <a href='{{url("question/bWF6XzIy")}}' type="button" class="btn">Survey</a>
                            @endif


                            @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)

                                &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                            @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item" style="background-image: url('https://surveylancer.com/frontend/image/home_vs_office.png');">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #FFB925;font-size: 20px;" class="display-6"> FUN </small>
                                <h1 class="bannerTitle">হোম অফিস? নাকি অফিস?</h1>
                                <br>

                            @if(Session::get('hasLogin')== 'Yes')

                                <a href='{{url("question/bWF6XzI0/0")}}' type="button" class="btn">Survey</a>

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <a href='{{url("question/bWF6XzI0")}}' type="button" class="btn">Survey</a>
                            @endif


                            @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)

                                &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                            @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item" style="background-image: url('https://surveylancer.com/frontend/image/t20.jpg');">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #FFB925;font-size: 20px;" class="display-6"> SPORTS </small>
                                <h1 class="bannerTitle">টি টুয়েন্টি? নাকি ওয়ানডে?</h1>
                                <br>

                            @if(Session::get('hasLogin')== 'Yes')

                                <a href='{{url("question/bWF6XzI3/0")}}' type="button" class="btn">Survey</a>

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <a href='{{url("question/bWF6XzI3")}}' type="button" class="btn">Survey</a>
                            @endif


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
<header>
    <div id="indicators" class="carousel slide" data-ride="carousel">
        <!-- <ol class="carousel-indicators">
                <li data-target="#indicators" data-slide-to="0" class="active"></li>
                <li data-target="#indicators" data-slide-to="1"></li>
                <li data-target="#indicators" data-slide-to="2"></li>
            </ol> -->

        <div class="carousel-inner" role="listbox">
            <!-- Slide One - Set the background image for this slide in the line below -->
            

            <div class="carousel-item" style="background-image: url('http://192.168.88.47:8000/frontend/image/food.png');">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #FFB925;font-size: 20px;" class="display-6"> FOOD </small>
                                <h1 class="bannerTitle">title</h1>
                                <br>

                            @if(Session::get('hasLogin')== 'Yes')

                                <a href='{{url("question/1/0")}}' type="button" class="btn">Survey</a>

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <a href='{{url("question/1")}}' type="button" class="btn">Survey</a>
                            @endif


                            @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)

                                &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                            @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="carousel-item active" style="background-image: url('http://192.168.88.47:8000/frontend/image/hand_sanitizer.jpg')">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #FFB925;font-size: 20px;" class="display-6"> na </small>
                                <h1 class="bannerTitle">title</h1>
                                <br>

                            @if(Session::get('hasLogin')== 'Yes')

                                <a href='{{url("question/1/0")}}' type="button" class="btn">Survey</a>

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <a href='{{url("question/1")}}' type="button" class="btn">Survey</a>
                            @endif


                            @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)

                                &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                            @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item" style="background-image: url('http://192.168.88.47:8000/frontend/image/home_vs_office.png');">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #FFB925;font-size: 20px;" class="display-6"> FOOD </small>
                                <h1 class="bannerTitle">title</h1>
                                <br>

                            @if(Session::get('hasLogin')== 'Yes')

                                <a href='{{url("question/1/0")}}' type="button" class="btn">Survey</a>

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <a href='{{url("question/1")}}' type="button" class="btn">Survey</a>
                            @endif


                            @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)

                                &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                            @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item" style="background-image: url('http://192.168.88.47:8000/frontend/image/t20.jpg');">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #FFB925;font-size: 20px;" class="display-6"> FOOD </small>
                                <h1 class="bannerTitle">title</h1>
                                <br>

                            @if(Session::get('hasLogin')== 'Yes')

                                <a href='{{url("question/bWF6XzE=/0")}}' type="button" class="btn">Survey</a>

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <a href='{{url("question/1")}}' type="button" class="btn">Survey</a>
                            @endif


                            @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)

                                &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                            @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item" style="background-image: url('http://192.168.88.47:8000/frontend/image/tiktok_1.jpg');">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #FFB925;font-size: 20px;" class="display-6"> FOOD </small>
                                <h1 class="bannerTitle">title</h1>
                                <br>

                            @if(Session::get('hasLogin')== 'Yes')

                                <a href='{{url("question/1/0")}}' type="button" class="btn">Survey</a>

                            @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <a href='{{url("question/1")}}' type="button" class="btn">Survey</a>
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
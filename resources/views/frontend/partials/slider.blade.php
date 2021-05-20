<header>
    <div id="indicators" class="carousel slide" data-ride="carousel">
        <!-- <ol class="carousel-indicators">
                <li data-target="#indicators" data-slide-to="0" class="active"></li>
                <li data-target="#indicators" data-slide-to="1"></li>
                <li data-target="#indicators" data-slide-to="2"></li>
            </ol> -->

        <div class="carousel-inner" role="listbox">
            <!-- Slide One - Set the background image for this slide in the line below -->
            @foreach($top_slider->campaign_info as $data1)

            <div class="carousel-item" style="background-image: url('http://cms.surveylancer.com/@php echo $data1->campaign_image @endphp');">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #FFB925;font-size: 20px;" class="display-6"> {{ $data1->category_name }} </small>
                                <h1 class="bannerTitle">{{ $data1->campaign_title }}</h1>
                                <br>

                          @php
                              $campaign_id=$data1->campaign_id;
                              $campaign_id=base64_encode('maz_'.$campaign_id);
                          @endphp

                          @if(Session::get('hasLogin')== 'Yes')

                            <a href='{{url("question/$campaign_id/0")}}' type="button" class="btn">Survey</a>

                          @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                                <a href='{{url("question/$campaign_id")}}' type="button" class="btn">Survey</a>
                          @endif


                                @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)

                                &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach <!-- Slide Two - Set the background image for this slide in the line below -->
            <div class="carousel-item active" style="background-image: url('http://cms.surveylancer.com/images/survey/campaign/small/cricket-1607938456-7104855.png')">
                <div class="carousel-cap">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <small style="color: #FFB925;font-size: 20px;" class="display-6"> Cricket </small>
                                <h1 class="bannerTitle">Twenty Twenty</h1>
                                <br>
                                <!-- <h6 style="color: #555555;" class="">Earn money freely from the best servey site in Bangladesh,<br>just join the survey, answer it and earn money!</h6>
                                <br> -->


                                <a href="/survey/Gaming#SurveyCategoryWrap" type="button" class="btn">Survey</a>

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
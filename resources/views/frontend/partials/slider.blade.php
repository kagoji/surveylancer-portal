<header>
    <div id="indicators" class="carousel slide" data-ride="carousel">
        <!-- <ol class="carousel-indicators">
                <li data-target="#indicators" data-slide-to="0" class="active"></li>
                <li data-target="#indicators" data-slide-to="1"></li>
                <li data-target="#indicators" data-slide-to="2"></li>
            </ol> -->

        <div class="carousel-inner" role="listbox">
            <!-- Slide One - Set the background image for this slide in the line below -->
            <div class="carousel-item active" style="background-image: url('{{asset('frontend/image/filipe-de-rodrigues-JHUkH7nZvTQ-unsplash.jpg')}}')">
                <div style="" class="carousel-cap">
                    <small style="color: #FFB925;" class="display-6">Food</small>
                    <h1 class=""><strong>Which Burger is<br>the best Burger in Dhaka</strong></h1>
                    <h6 style="color: #cccccc;" class="">Earn money freely from the best servey site in Bangladesh,<br>just join the survey, answer it and earn money!</h6>
                    <br>

                    @if(Session::get('hasLogin')== 'Yes')
                    <a href="{{url('/ParticipateAdd_Assign/3')}}" type="button" style="background-color: #CE367F;color: #ffffff;" class="btn">Take This Survey</a>

                    @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                    <a href="{{url('visitor/2')}}" type="button" style="background-color: #CE367F;color: #ffffff;" class="btn">Take This Survey</a>
                    @endif

                            
                    @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                           
                    &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}"  style="background: none;color: #ffffff;border:1px solid #ffffff;" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                     @endif
                </div>
            </div> <!-- Slide Two - Set the background image for this slide in the line below -->
            <div class="carousel-item" style="background-image: url('{{asset('frontend/image/filipe-de-rodrigues-JHUkH7nZvTQ-unsplash.jpg')}}')">
                <div style="" class="carousel-cap">
                    <small style="color: #FFB925;" class="display-6">Food</small>
                    <h1 class=""><strong>Which Burger is<br>the best Burger in Dhaka</strong></h1>
                    <h6 style="color: #cccccc;" class="">Earn money freely from the best servey site in Bangladesh,<br>just join the survey, answer it and earn money!</h6>
                    <br>

                    @if(Session::get('hasLogin')== 'Yes')
                    <a href="{{url('/ParticipateAdd_Assign/3')}}" type="button" style="background-color: #CE367F;color: #ffffff;" class="btn">Take This Survey</a>

                    @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                    <a href="{{url('visitor/2')}}" type="button" style="background-color: #CE367F;color: #ffffff;" class="btn">Take This Survey</a>
                    @endif
                            
                    @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                           
                    &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}"  style="background: none;color: #ffffff;border:1px solid #ffffff;" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                     @endif
                </div>
            </div> <!-- Slide Three - Set the background image for this slide in the line below -->
            <div class="carousel-item" style="background-image: url('{{asset('frontend/image/filipe-de-rodrigues-JHUkH7nZvTQ-unsplash.jpg')}}')">
                <div style="" class="carousel-cap">
                    <small style="color: #FFB925;" class="display-6">Food</small>
                    <h1 class=""><strong>Which Burger is<br>the best Burger in Dhaka</strong></h1>
                    <h6 style="color: #cccccc;" class="">Earn money freely from the best servey site in Bangladesh,<br>just join the survey, answer it and earn money!</h6>
                    <br>

                    @if(Session::get('hasLogin')== 'Yes')
                    <a href="{{url('/ParticipateAdd_Assign/3')}}" type="button" style="background-color: #CE367F;color: #ffffff;" class="btn">Take This Survey</a>

                    @elseif(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                    <a href="{{url('visitor/2')}}" type="button" style="background-color: #CE367F;color: #ffffff;" class="btn">Take This Survey</a>
                    @endif
                            
                    @if(Session::get('hasLogin')== 'No' || Session::get('hasLogin')== NULL)
                           
                    &nbsp;&nbsp;&nbsp;&nbsp;<a href="{{route('surveyer_login')}}"  style="background: none;color: #ffffff;border:1px solid #ffffff;" class="btn">&nbsp;&nbsp;Log&nbsp;In&nbsp;&nbsp;</a>
                     @endif
                </div>
            </div>
        </div>
        <a class="carousel-control-prev" href="#indicators" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#indicators" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
</header>
@extends('frontend.layouts.CommonApp')
@section('title', 'Products Tour')
@section('content')
    <!-- Page Content -->


    <div class="chooseFormWrap secPad">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="secTop text-center">
                        <h6 class="mstt">OPEN NEW ACCOUNT</h6>
                        <h4 class="mst"><strong>Choose from our most popular plans</strong></h4>
                        <p>Get an individual plan with features that fit your needs, or create a team instead!</p>
                    </div>
                </div>
            </div>
            <div class="row pricingTableWrap">
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="priceTableSingleItem priceTableSingleItem1">
                        <div class="PriceItemInner">
                            <h6 class="priceType">Individual Advantage</h6>
                            <h1 class="price">$43</h1>
                            <p>/ month</p>
                            <p><small>Billed $384 annually</small></p>
                            <div class="priceBtn">
                                <button class="btn btn-success">see all features</button>
                            </div>
                            <p>Tools to help individuals create, send, and analyze surveys—in a snap.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="priceTableSingleItem priceTableSingleItem2 ">
                        <div class="PriceItemInner">
                            <h6 class="priceType">Individual Advantage</h6>
                            <h1 class="price">$43</h1>
                            <p>/ month</p>
                            <p><small>Billed $384 annually</small></p>
                            <div class="priceBtn">
                                <button class="btn btn-success">see all features</button>
                            </div>
                            <p>Tools to help individuals create, send, and analyze surveys—in a snap.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="priceTableSingleItem priceTableSingleItem3">
                        <div class="PriceItemInner">
                            <h6 class="priceType">Individual Advantage</h6>
                            <h1 class="price">$43</h1>
                            <p>/ month</p>
                            <p><small>Billed $384 annually</small></p>
                            <div class="priceBtn">
                                <button class="btn btn-success">see all features</button>
                            </div>
                            <p>Tools to help individuals create, send, and analyze surveys—in a snap.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="howToWorkSurveyWrap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="chooseFormWrapTop text-center">
                        <h6 class="mstt">How To Start</h6><h1 class="SurVsecTitle">How to Earn</h1>
                        <p>It is very easy to work in Survey Lancer and earn points to get gifts. You just have to follow the below steps. You can open an account from anywhere you want. You just need a Mobile/Tab/Laptop or Desktop with internet connection.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="todoSingleItem">
                        <h3 class="todoTitle">Sign Up</h3>
                        <p class="todoPara">In Home Page you will find a

                            <a href="http://127.0.0.1:8000/surveyer_login" style="color: #CE367F;">Login</a>
                            button on top right corner. Press the login button. If you already don’t have an account
                            click

                            <a href="/otp" style="color: #CE367F;">signed up</a>

                            and select <span style="color: #CE367F;">Freelancer</span> while filling up the signup
                            form.</p>
                    </div>


                    <div class="todoSingleItem">
                        <h3 class="todoTitle">Log In</h3>
                        <p class="todoPara">If you already have an account or you just

                            <a href="/otp" style="color: #CE367F;">signed up</a>

                            , please login with your necessary information and enjoy the world of <span
                                style="color: #CE367F;">Survey Lancer</span>.</p>
                    </div>


                    <div class="todoSingleItem">
                        <h3 class="todoTitle">Browsing the Categories</h3>
                        <p class="todoPara">Click <a href="/survey/Telecom#SurveyCategoryWrap"
                                                     style="color: #CE367F;">Survey</a> Menu. You will find the
                            survey categories. Open any category you want to. You will find the list of running
                            surveys. However you can find the categories in Home Page too.</p>
                    </div>


                    <div class="todoSingleItem">
                        <h3 class="todoTitle">Attend Survey</h3>
                        <p class="todoPara">Click on a <a href="/survey/Telecom#SurveyCategoryWrap"
                                                          style="color: #CE367F;">survey</a> you want to attend.
                            Complete the survey by submitting all the answers. You will get the <a
                                href="http://127.0.0.1:8000/reward" style="color: #CE367F;">point</a> accordingly.
                            Your point will be stored and be added with the earlier points.</p>
                    </div>


                    <div class="todoSingleItem">
                        <h3 class="todoTitle">Get Gifts</h3>
                        <p class="todoPara">Gifts are based on points you earn. You can claim a gift if you have
                            enough points to have it. Please go to <a href="/survey/Telecom#SurveyCategoryWrap"
                                                                      style="color: #CE367F;">Reward</a> menu to
                            claim gifts. You can see how much points you have earned from this menu. If you don’t
                            have enough points, please be patience and attend more surveys to earn more point to get
                            your <span style="color: #CE367F;">expected gift</span>!</p>
                    </div>


                    <div style="text-align: center;" class="todoSingleItem">
                        <h1 class="SurVsecTitle">Benefits of Online Earnings</h1>
                    </div>
                    <div class="todoSingleItem">
                        <h3 class="todoTitle">WORK FROM ANYWHERE</h3>
                        <p class="todoPara">You can work from your home or office computer. You can do it in your
                            pajamas. You can take your portable computer with you and do it anywhere, at the beach,
                            at a restaurant, anywhere.</p>
                    </div>


                    <div class="todoSingleItem">
                        <h3 class="todoTitle">FIND OUT MORE ADVANTAGES</h3>
                        <h4 class="todoSubtitle">Fun and Easy Work</h4>
                        <p class="todoPara">Filling out paid online <a href="/survey/Telecom#SurveyCategoryWrap"
                                                                       style="color: #CE367F;">surveys</a> consists
                            of logging on, reading your e-mail, accepting the survey, then spending a <span
                                style="color: #CE367F;">few minutes</span> at the computer screen checking boxes on
                            a questionnaire. There are no right or wrong answers. They just want your honest
                            opinion, how you see it, how does it strike you. Nothing hard about that!</p>
                        <!-- <h4 class="todoSubtitle">Prestige</h4>
                        <p class="todoPara">You get asked for your opinion, your view of things. Who isn’t flattered by that? Gives you a good feeling that your two cents’ worth is being taken into account, that your ideas are influencing the world!</p> -->
                        <h4 class="todoSubtitle">Organize Your lifestyle</h4>
                        <p class="todoPara">One of the biggest advantages of paid <a
                                href="/survey/Telecom#SurveyCategoryWrap" style="color: #CE367F;">surveys</a> is
                            that you can share your opinion as per your own work schedule. So, You are free to
                            schedule your spare time as your own priority and don’t need to miss out on any family
                            party, sports events or your favorite Movie or TV serial.</p>
                        <h4 class="todoSubtitle">Be Your Own Boss</h4>
                        <p class="todoPara">Working from home has a big advantage, you are the one making the
                            decisions. It’s time for you to show how <span style="color: #CE367F;">successful</span>
                            you can be. No one will give you a deadline or a to-do list. But, watch out! The better
                            boss you are, the more <span style="color: #CE367F;">money</span> you will <span
                                style="color: #CE367F;">earn</span>.</p>
                        <h4 class="todoSubtitle">Spend time with Family</h4>
                        <p class="todoPara">Working outside the home makes you lose precious time with your family
                            and friends. Start spending your time with the people who make you happy. That will
                            affect you <span style="color: #CE367F;">positively and increase</span> your everyday
                            productivity.</p>
                        <h4 class="todoSubtitle">Make Your Opinion Count</h4>
                        <p class="todoPara">When filling out online <a href="/survey/Telecom#SurveyCategoryWrap"
                                                                       style="color: #CE367F;">surveys</a>, your
                            opinion is taken into consideration by well-known brands. If there is anything you would
                            like to change from the products you consume, now you have the chance to speak up and
                            share your opinion.</p>
                        <h4 class="todoSubtitle">WANT TO EARN TODAY?</h4>
                        <p class="todoPara">You just have to find a company that will pay you for doing online <a
                                href="/survey/Telecom#SurveyCategoryWrap" style="color: #CE367F;">surveys</a>,
                            login, select the surveys you want to fill out and <span
                                style="color: #CE367F;">get paid</span>
                            for your time. Join


                            <a href="/otp" style="color: #CE367F;">SurveyLancer.</a>

                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>



@endsection

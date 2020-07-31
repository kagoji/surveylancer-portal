@extends('frontend.layouts.CommonApp')
@section('title', 'News')
@section('content')
<!-- Page Content -->



<!-- Survey Category  -->
<div class="SurveyCategoryWrap">

  <!-- Page Content -->
  <div class="container text-center ourFeatures secMarginBottom">
    <div class="historyTabContent">
      <div class="userTabInfo">
        <br>
        <h1 class="SurVsecTitle" style="color: #CE367F;">Choose a Survey Category</h1>
        <br>
        <h5 class="SurOPRA" style="color: #666666;">We value your own area of choice. Explore the various categories of survey and choose the survey that matches with your interest.</h5>
      </div>
    </div>
  </div>
  <div class="SurveyCategoryItems">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="SurveyCategoryItemSlider">
            <div class="SurveyCategoryItemSliderItem">
              <p>Telecom</p>
            </div>
            <div class="SurveyCategoryItemSliderItem">
              <p>Food</p>
            </div>
            <div class="SurveyCategoryItemSliderItem">
              <p>Sports</p>
            </div>
            <div class="SurveyCategoryItemSliderItem">
              <p>Lifestyle</p>
            </div>
            <div class="SurveyCategoryItemSliderItem">
              <p>Fun</p>
            </div>
            <div class="SurveyCategoryItemSliderItem">
              <p>Entertainment</p>
            </div>
            <div class="SurveyCategoryItemSliderItem">
              <p>Social</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="SurveyCategoryItemsContent">
    <div class="SurveyCategoryItemContentSlider">
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">

      @foreach($result_news as $data)
          <div class="col-md-4 col-sm-6 col-12 catItem">
              <a class="surCatSingleItem" href='{{url("surveynewsdetails/$data->id")}}'>
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/{{$data->news_web_image}}" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;">{{$data->news_date}}</h6>
                    <h4 style="font-family: Nunito,sans-serif;margin-top: 15px;">{{str_limit($data->news_title, 22)}}</h4>
                    <p style="color: #000000;">{{str_limit($data->news_details, 80)}}</p>
                  </div>
                </div>
              </a>
            </div>
      @endforeach

          </div>
        </div>
      </div>
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">


          <div class="col-md-4 col-sm-6 col-12 catItem">
              <a class="surCatSingleItem" href='#'>
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/images/survey/campaign/small/telecom-of-bangladesh-1594728131-5522750.jpg" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;">2020-07-26</h6>
                    <h4 style="font-family: Nunito,sans-serif;margin-top: 15px;">COVID-19 VACCINE</h4>
                    <p style="color: #000000;">The results of two phase COVID-19 vaccine trials published earlier this week...</p>
                  </div>
                </div>
              </a>
            </div>

          </div>
        </div>
      </div>
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">


          <div class="col-md-4 col-sm-6 col-12 catItem">
              <a class="surCatSingleItem" href='#'>
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/images/survey/campaign/small/telecom-of-bangladesh-1594728131-5522750.jpg" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;">2020-07-26</h6>
                    <h4 style="font-family: Nunito,sans-serif;margin-top: 15px;">COVID-19 VACCINE</h4>
                    <p style="color: #000000;">The results of two phase COVID-19 vaccine trials published earlier this week...</p>
                  </div>
                </div>
              </a>
            </div>

          </div>
        </div>
      </div>
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">


          <div class="col-md-4 col-sm-6 col-12 catItem">
              <a class="surCatSingleItem" href='#'>
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/images/survey/campaign/small/telecom-of-bangladesh-1594728131-5522750.jpg" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;">2020-07-26</h6>
                    <h4 style="font-family: Nunito,sans-serif;margin-top: 15px;">COVID-19 VACCINE</h4>
                    <p style="color: #000000;">The results of two phase COVID-19 vaccine trials published earlier this week...</p>
                  </div>
                </div>
              </a>
            </div>

          </div>
        </div>
      </div>
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">


          <div class="col-md-4 col-sm-6 col-12 catItem">
              <a class="surCatSingleItem" href='#'>
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/images/survey/campaign/small/telecom-of-bangladesh-1594728131-5522750.jpg" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;">2020-07-26</h6>
                    <h4 style="font-family: Nunito,sans-serif;margin-top: 15px;">COVID-19 VACCINE</h4>
                    <p style="color: #000000;">The results of two phase COVID-19 vaccine trials published earlier this week...</p>
                  </div>
                </div>
              </a>
            </div>

          </div>
        </div>
      </div>
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">

            <div class="col-md-4 col-sm-6 col-12 catItem">
              <a class="surCatSingleItem" href='#'>
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/images/survey/campaign/small/telecom-of-bangladesh-1594728131-5522750.jpg" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;">2020-07-26</h6>
                    <h4 style="font-family: Nunito,sans-serif;margin-top: 15px;">COVID-19 VACCINE</h4>
                    <p style="color: #000000;">The results of two phase COVID-19 vaccine trials published earlier this week...</p>
                  </div>
                </div>
              </a>
            </div>

          </div>
        </div>
      </div>
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row catRow">

            <div class="col-md-4 col-sm-6 col-12 catItem">
              <a class="surCatSingleItem" href='#'>
                <div class="sliderItem">
                  <img style="border-radius: 10px;" src="http://cms.surveylancer.com/images/survey/campaign/small/telecom-of-bangladesh-1594728131-5522750.jpg" class="img-fluid tendingSliderImg" alt="Image">
                  <div class="sliderText">
                    <h6 style="color: #555555;text-transform: capitalize;font-size: 12px;">2020-07-26</h6>
                    <h4 style="font-family: Nunito,sans-serif;margin-top: 15px;">COVID-19 VACCINE</h4>
                    <p style="color: #000000;">The results of two phase COVID-19 vaccine trials published earlier this week...</p>
                  </div>
                </div>
              </a>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Survey Category  -->




</div>

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.6/js/bootstrap.min.js"></script>
<!-- <script src="hide-show-fields-form.js"></script> -->



@endsection
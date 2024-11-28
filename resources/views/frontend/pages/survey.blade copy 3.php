@extends('frontend.layouts.SurveyApp1')
@section('title', 'Survey')
@section('content')

<style>
  .SurveyCategoryWrap {
    padding-top: 30px !important;
  }

  .SurveyCategoryItem {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-grow: 1;
  }

  .SurveyCategoryItems {
    margin-bottom: 20px !important;
  }

  .SurveyCategoryItemsContent {
    min-height: 500px;
    position: relative;
  }

  .SurveyCategoryItemContentSliderItem {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    opacity: 0;
    transform: translateY(20px);
    visibility: hidden;
    transition: all 0.5s ease;
    z-index: 0;
  }

  .SurveyCategoryItemContentSliderItem.active {
    opacity: 1;
    transform: translateY(0);
    visibility: visible;
    z-index: 1;
  }

  .SurveyCategoryItemSliderItem.categaryTabActive {
    background-color: #CE367F;
    color: white;
  }
</style>

<div class="SurveyCategoryWrap">
  <div class="container text-center ourFeatures secMarginBottom">
    <div class="historyTabContent">
      <div class="userTabInfo">
        <h1 class="SurVsecTitle" style="color: #CE367F;">Choose a Survey Category</h1>
        <h5 class="SurOPRA" style="color: #666666;">Explore categories and choose the survey matching your interest.</h5>
      </div>
    </div>
  </div>

  <div class="SurveyCategoryItems">
    <div class="container">
      @if(isset($all_category) && count($all_category) > 0)
      <div class="row">
        <div class="col-12">
          <div class="SurveyCategoryItemSlider">
            @foreach($all_category as $key => $data)
            <div class="SurveyCategoryItem">
              <div class="{{ (isset($categoryName) && $categoryName == $data->category_name) ? 'SurveyCategoryItemSliderItem categaryTabActive' : 'SurveyCategoryItemSliderItem' }}">
                <p>{{ $data->category_name }} ({{ $data->total_active_campaign }})</p>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>

  <div class="SurveyCategoryItemsContent">
    <div class="SurveyCategoryItemContentSlider">
      @if(isset($categoryContents) && count($categoryContents) > 0)
      @foreach($categoryContents as $key => $data)
      <div class="SurveyCategoryItemContentSliderItem">
        <div class="container">
          <div class="row">
            <div class="col-md-4">
              <a href="{{ url('question/' . base64_encode('maz_' . $data->campaign_id)) }}">
                <div class="sliderItem">
                  <img src="{{ $data->campaign_image }}" alt="{{ $data->campaign_title }}" class="img-fluid" />
                  <h4>{{ $data->campaign_title }}</h4>
                  <p>Duration: {{ $data->campaign_start_date }} to {{ $data->campaign_end_date }}</p>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      @else
      <div class="SurveyCategoryItemContentSliderItem active">
        <p class="alert alert-danger">No campaigns available under this category.</p>
      </div>
      @endif
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.SurveyCategoryItemSliderItem');
    const contentItems = document.querySelectorAll('.SurveyCategoryItemContentSliderItem');
    const container = document.querySelector('.SurveyCategoryItemsContent');

    function activateTab(index) {
      tabs.forEach((tab, idx) => {
        tab.classList.toggle('categaryTabActive', idx === index);
        contentItems[idx]?.classList.toggle('active', idx === index);
      });

      if (contentItems[index]) {
        container.style.minHeight = contentItems[index].offsetHeight + 'px';
      }

      localStorage.setItem('activeTabIndex', index);
    }

    tabs.forEach((tab, index) => {
      tab.addEventListener('click', function (e) {
        e.preventDefault();
        activateTab(index);
      });
    });

    const savedIndex = localStorage.getItem('activeTabIndex');
    activateTab(savedIndex ? parseInt(savedIndex, 10) : 0);
  });
</script>
@endsection

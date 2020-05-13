@extends('frontend.layouts.CommonApp')
@section('title', 'Survey Details')
@section('content')
<!-- Page Content -->


<div style="margin-top: -70px;position: relative;border-radius: 8px;" class="container text-left ourFeatures secMarginBottom bg-white">
  <div class="row">
      <div class="col-sm-9">
        <br>
        <h1 style="color: #CE367F;margin-left: 20px;">Which is The Bets Briani in Dhaka?</h1>
        <br><br>
        <form>
          <a href="{{route('surveyquestion')}}" style="background-color: #faeaf3;color: #000000;width: 300px;padding: 20px;margin: 20px;" type="button" class="btn btn-lg">A.&nbsp;&nbsp;Haji Briani</a>
          <a href="{{route('surveyquestion')}}" style="background-color: #faeaf3;color: #000000;width: 300px;padding: 20px;margin: 20px;" type="button" class="btn btn-lg">B.&nbsp;&nbsp;Nanna Briani</a>
          <br><br>
          <a href="{{route('surveyquestion')}}" style="background-color: #faeaf3;color: #000000;width: 300px;padding: 20px;margin: 20px;" type="button" class="btn btn-lg">C.&nbsp;&nbsp;Fokruddin Briani</a>
          <a href="{{route('surveyquestion')}}" style="background-color: #faeaf3;color: #000000;width: 300px;padding: 20px;margin: 20px;" type="button" class="btn btn-lg">D.&nbsp;&nbsp;Madol Briani</a>
          <br><br>
          <a href="{{route('surveyquestion')}}" style="background-color: #CE367F;color: #ffffff;width: 300px;padding: 20px;margin: 20px;" type="button" class="btn btn-lg">Submit&nbsp;&&nbsp;Next</a>
          <br><br><br><br>

  </form>
      </div>
      <div class="col-sm-3">
        <div class="text-right">
          <br>
          <h5 style="color: #666666;"><span>1 Question of 5&nbsp;&nbsp;</span></h5>
        </div>
      </div>
  </div>
</div>


@endsection
@extends('dashboard')
@section('admin')

@php

use App\Models\Boxes2;
use App\Models\Visitors;
use App\Models\City;
use App\Models\Country;

$countries = Country::count();
$cities = City::count();
$boxes = Boxes2::count();
$visitors = Visitors::count();


@endphp

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="content-wrapper">
            <!-- START PAGE CONTENT-->
            <div class="page-content fade-in-up">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="ibox bg-primary color-white widget-stat">
                            <div class="ibox-body">
                                <h2 class="m-b-5 font-strong">{{$countries}}</h2>
                                <div class="m-b-5"> COUNTRIES</div><i class="mdi mdi-map-legend widget-stat-icon"></i>
                                <div><br></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="ibox bg-success color-white widget-stat">
                            <div class="ibox-body">
                                <h2 class="m-b-5 font-strong">{{$cities}}</h2>
                                <div class="m-b-5">CITIES</div><i class="mdi mdi-domain widget-stat-icon"></i>
                                <div><br></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="ibox bg-warning color-white widget-stat">
                            <div class="ibox-body">
                                <h2 class="m-b-5 font-strong">{{$boxes}}</h2>
                                <div class="m-b-5">BOXES</div><i class="mdi mdi-dropbox widget-stat-icon"></i>
                                <div><br></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="ibox bg-danger color-white widget-stat">
                            <div class="ibox-body">
                                <h2 class="m-b-5 font-strong">{{$visitors}}</h2>
                                <div class="m-b-5">VISITORS</div><i class="mdi mdi-bag-carry-on-check widget-stat-icon"></i>
                                <div><br></div>
                            </div>
                        </div>
                    </div>
                   
                </div>
          
               
                </div>
            </div>
            <!-- END PAGE CONTENT-->
            @include('body.footer')
        </div>
@endsection
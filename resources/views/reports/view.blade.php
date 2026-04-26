@extends('dashboard')
@section('admin')

   
<div class="content-wrapper">
            <!-- START PAGE CONTENT-->
            <div class="page-heading">
                <h1 class="page-title">Visitors</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href=""><i class="la la-home font-20"></i></a>
                    </li>
                   
                </ol>
            </div>
            <div class="page-content fade-in-up">
               <div class="row">
                <div class="col-md-6">
            <div class="ibox">
                    <div class="ibox-head">
                        <div class="ibox-title">Visitors Report</div>
                    </div>
                    <div class="ibox-body">
                        <div class="card">
                                <div class="card-body">
                                     <form action="{{ route('visitors.report.pdf') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Start Date:</label>
                                                    <input type="date" name="start_date" class="form-control" min="{{date('2025-08-10')}}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>End Date:</label>
                                                    <input type="date" name="end_date" class="form-control"  value="{{date('Y-m-d')}}" required>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="text-center mt-3" >
                                     <button type="submit" class="btn btn-primary" style="margin-top: -1mm;"><i class="mdi mdi-note-search" style="font-size: 15px;"></i> Generate</button>
                                </div>
                                     </form>
                                </div>
                        </div>
                    </div>
                </div>
                </div>
                <div class="col-md-6">
            <div class="ibox">
                    <div class="ibox-head">
                        <div class="ibox-title">Cities Report</div>
                    </div>
                    <div class="ibox-body">
                        <div class="card">
                                <div class="card-body">
                                     <form action="{{ route('cities.report.pdf') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Start Date:</label>
                                                    <input type="date" name="start_date" class="form-control" min="{{date('2025-08-10')}}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>End Date:</label>
                                                    <input type="date" name="end_date" class="form-control"  value="{{date('Y-m-d')}}" required>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="text-center mt-3" >
                                     <button type="submit" class="btn btn-primary" style="margin-top: -1mm;"><i class="mdi mdi-note-search" style="font-size: 15px;"></i> Generate</button>
                                </div>
                                     </form>
                                </div>
                        </div>
                    </div>
                </div>
                </div>
                </div>
               <div class="row">
                <div class="col-md-6">
            <div class="ibox">
                    <div class="ibox-head">
                        <div class="ibox-title">Country Report</div>
                    </div>
                    <div class="ibox-body">
                        <div class="card">
                                <div class="card-body">
                                     <form action="{{ route('country.report.pdf') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Start Date:</label>
                                                    <input type="date" name="start_date" class="form-control" min="{{date('2025-08-10')}}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>End Date:</label>
                                                    <input type="date" name="end_date" class="form-control"  value="{{date('Y-m-d')}}" required>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="text-center mt-3" >
                                     <button type="submit" class="btn btn-primary" style="margin-top: -1mm;"><i class="mdi mdi-note-search" style="font-size: 15px;"></i> Generate</button>
                                </div>
                                     </form>
                                </div>
                        </div>
                    </div>
                </div>
                </div>
                <div class="col-md-6">
            <div class="ibox">
                    <div class="ibox-head">
                        <div class="ibox-title">Boxe Report</div>
                    </div>
                    <div class="ibox-body">
                        <div class="card">
                                <div class="card-body">
                                     <form action="{{ route('boxe.report.pdf') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Start Date:</label>
                                                    <input type="date" name="start_date" class="form-control" min="{{date('2025-08-10')}}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>End Date:</label>
                                                    <input type="date" name="end_date" class="form-control"  value="{{date('Y-m-d')}}" required>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="text-center mt-3" >
                                     <button type="submit" class="btn btn-primary" style="margin-top: -1mm;"><i class="mdi mdi-note-search" style="font-size: 15px;"></i> Generate</button>
                                </div>
                                     </form>
                                </div>
                        </div>
                    </div>
                </div>
                </div>
                </div>

                
            </div>
            <!-- END PAGE CONTENT-->
           
        </div>


   
@endsection




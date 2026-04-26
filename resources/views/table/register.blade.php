@extends('dashboard')
@section('admin')

   
<div class="content-wrapper">
            <!-- START PAGE CONTENT-->
            <div class="page-heading">
                <h1 class="page-title">Table</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href=""><i class="la la-home font-20"></i></a>
                    </li>
                   
                </ol>
            </div>
            <div class="page-content fade-in-up">
            <div class="ibox">
                    <div class="ibox-head">
                        <div class="ibox-title">Register New Table</div>

                       
                    </div>
                    <div class="ibox-body">
                <form action="{{route('store.table')}}" method="POST">
                            @csrf
                    <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Table Name:</label>
                                    <input type="text"  name="table_name" class="form-control" placeholder="Enter.." required>
                                </div>
                                <div class="form-group">
                                    <label for="">Phone:</label>
                                    <input type="number"  name="phone" class="form-control" placeholder="Enter.." required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Email:</label>
                                    <input type="email"  name="email" class="form-control" placeholder="Enter.." required>
                                </div>
                               
                                <div class="form-group">
                                    <label class="form-control-label">City: </label>
                                    <select class="form-control select2_demo_1" name="city_id" required>
                                                <option selected disabled value="">Select City</option>
                                                @foreach($cities as $city)
                                                <option value="{{ $city->id }}">{{ $city->city_name }}</option>
                                                @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Date:</label>
                                    <input type="date"  name="date" value="{{date('Y-m-d')}}" class="form-control"  required>
                                </div>
                                 <div class="form-group">
                                    <label class="form-control-label">Boxes: </label>
                                    <select class="form-control select2_demo_1" name="box_id" required>
                                                <option selected disabled value="">Select Box</option>
                                                @foreach($boxes as $box)
                                                <option value="{{ $box->id }}">{{ $box->name }}</option>
                                                @endforeach
                                    </select>
                                </div>
                            </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                            <label class="form-control-label">Description: </label>
                            <textarea name="description" rows="4" class="form-control" placeholder="Enter.." required></textarea>
                        </div>
                        </div>
                    </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary"> <i class="fa fa-check-circle"></i> Save  </button>
                                </div>
                </form>
                    </div>
                </div>

                
            </div>
            <!-- END PAGE CONTENT-->
           
        </div>


   
@endsection
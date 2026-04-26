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
            <div class="ibox">
                    <div class="ibox-head">
                        <div class="ibox-title">All visitors</div>
                       
                        <a href="{{url('/register/visitor')}}" type="button" class="btn btn-primary"><i class="fa fa-plus-circle"></i> Add New</a>
                      
                    </div>
                    @error('name')
                        <div class="alert alert-warning alert-dismissable fade show">
                                        <button class="close" data-dismiss="alert" aria-label="Close">×</button><strong>Warning!</strong> {{ $message }}
                        </div>
                    @enderror
                    <div class="ibox-body">
                        <table class="table table-bordered table-responsive table-hover" id="example-table" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Country</th>
                                    <th>City</th>
                                    <th>Box</th>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                                @foreach($visitors as $key=> $item)
                                <tr>
                                    <td>{{ $key+1 }}</td> 
                                    <td>{{$item->name}}</td>
                                    <td>{{$item->phone}}</td>
                                    <td>{{$item->email}}</td>
                                    <td> {{$item['country']['country_name'] ?? 'N/A'}}</td>
                                    <td> {{$item['city']['city_name'] ?? 'N/A'}}</td>
                                    <td> {{$item['box']['name'] ?? 'N/A'}}</td>
                                    <td>{{$item->date}}</td>
                                    <td>{{$item->description}}</td>
                                    <td style="text-align: right;">
                                        <a href="{{ route('edit.visitor',$item->id) }}" class="btn btn-success"  ><i class="fa fa-edit"></i> Edit</a>
                                    <a href="{{ route('delete.city',$item->id) }}" class="btn btn-danger" id="delete"><i class="fas fa-trash-alt"></i> Delete</a>
                                </td>

                                <div class="modal fade" id="edit{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Data</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{route('update.city',$item->id)}}" method="POST">
                                        @csrf
                                        <div class=" form-group">
                                            <label>City Name:</label>
                                           <input class="form-control" type="text" value="{{ $item->city_name }}" name="city_name" placeholder="Enter city name..." required>
                                        </div>
                                        
                                        
                                    
                        
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save chages</button>
                        </div>
                        </form>
                        </div>
                    </div>
                </div>

                                @endforeach
                                </tr>
                                
                                
                            </tbody>
                        </table>
                    </div>
                </div>

               

                <!-- Add Modal -->
                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Add New</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{route('store.city')}}" method="POST">
                                        @csrf
                                        <div class=" form-group">
                                            <label>City Name:</label>
                                            <input class="form-control" type="text" name="city_name" placeholder="Enter city name..." required>
                                        </div>
                                    
                                    
                        
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save info</button>
                        </div>
                        </form>
                        </div>
                    </div>
                </div>
              
                
            </div>
            <!-- END PAGE CONTENT-->
           
        </div>



@endsection
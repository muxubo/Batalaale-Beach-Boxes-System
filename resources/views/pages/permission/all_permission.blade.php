@extends('dashboard')
@section('admin')

<div class="content-wrapper">
            <!-- START PAGE CONTENT-->
            <div class="page-heading">
                <h1 class="page-title">countries</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href=""><i class="la la-home font-20"></i></a>
                    </li>
                   
                </ol>
            </div>
            <div class="page-content fade-in-up">
            <div class="ibox">
                    <div class="ibox-head">
                        <div class="ibox-title">All data</div>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                         <i class="fa fa-plus-circle"></i> Add New
                        </button>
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
                                    <th>Permission</th>
                                    <th>Group Name </th>
                                    <th>Created_at </th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                                 @foreach($permissions as $key=> $item)
                                <tr>
                                    <td>{{ $key+1 }}</td> 
                                            <td>{{$item->name}}</td>
                                            <td>{{$item->group_name}}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y H:i:s') }}</td>
                                            <td style="text-align: right;">
                                                  <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#edit{{$item->id}}">
                                    <i class="fa fa-edit"></i> Edit
                                    </button>
                                                 <a href="{{ route('delete.permission',$item->id) }}" id="delete" class="btn btn-danger" ><i class="mdi mdi-delete"></i> Delete</a>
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
                            <form action="{{route('permission.update',$item->id)}}" method="POST">
                                        @csrf
                                        <div class=" form-group">
                                                                        <label>Name:</label>
                                                                        <input class="form-control" type="text" value="{{$item->name}}" name="name" placeholder="Enter..." required>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Group Name:</label>
                                                                        <select class="form-control" name="group_name"  required >
                                                                            <option selected disabled value="" >Select Group Name</option>
                                                                            <option value="Departments" {{$item->group_name == 'Departments' ? 'selected' : ''}}>Departments</option>
                                                                            <option value="Sections" {{$item->group_name == 'Sections' ? 'selected' : ''}}>Sections</option>
                                                                            <option value="Forums" {{$item->group_name == 'Forums' ? 'selected' : ''}}>Forums</option>
                                                                            <option value="Meetings" {{$item->group_name == 'Meetings' ? 'selected' : ''}}>Meetings</option>
                                                                            <option value="Objectives" {{$item->group_name == 'Objectives' ? 'selected' : ''}}>Objectives</option>
                                                                            <option value="Reports" {{$item->group_name == 'Reports' ? 'selected' : ''}}>Reports</option>
                                                                            <option value="Role" {{$item->group_name == 'Role' ? 'selected' : ''}}>Role</option>
                                                                        </select>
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
                            <form action="{{route('store.countries')}}" method="POST">
                                        @csrf
                                        <div class=" form-group">
                                            <label>Country Name:</label>
                                            <input class="form-control" type="text" name="country_name" placeholder="Enter country name..." required>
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



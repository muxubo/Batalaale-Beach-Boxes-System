

@extends('dashboard')
@section('admin')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Roles in Permissions</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item active">Roles in Permissions</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                             @error('name')
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="mdi mdi-block-helper me-2"></i>
                                    {{ $message }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @enderror
                            <button type="button" class="btn btn-primary waves-effect float-end waves-light" data-bs-toggle="modal" data-bs-target="#myModal"> <i class="mdi mdi-plus-circle-outline"></i> Add New</button>
                            
                            <h4 class="card-title">All Roles in Permissions</h4>
                            <br>
                        <div class="table-responsive">
                            <table class="table " id="datatable" >
                                <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Role Name</th>
                                     <th style="text-align: right;">Action</th>
                                </tr>
                                </thead>


                                <tbody>
                                  @foreach($roles as $key=> $item)
            <tr>
                <td>{{ $key+1 }}</td> 
                <td>{{ $item->name }}</td>
                <td> 
                @foreach($item->permissions as $perm)
     <span class="badge rounded-pill bg-success"> {{ $perm->name }} </span>
                @endforeach

                </td> 
                <td width="18%">
            <a href="{{ route('admin.edit.roles',$item->id) }}" class="btn btn-success"><i class="fa fa-edit"></i> Edit</a>
            <a href="{{ route('admin.delete.roles',$item->id) }}" class="btn btn-danger" id="delete"> <i class="fa fa-trash"></i> Delete</a>

                </td>
            </tr>
            @endforeach
                                </tbody>
                            </table>
                        </div>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div> <!-- container-fluid -->
    </div>

    <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Add New</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                        <form action="{{route('roles.store')}}" method="POST">
                                    @csrf
                                      <div class=" form-group">
                                            <label>Name:</label>
                                            <input class="form-control" type="text" name="name" placeholder="Enter..." required>
                                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light waves-effect" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save info</button>
                    </div>
                    </form>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>
    
    @include('body.footer')
    
</div>

@endsection








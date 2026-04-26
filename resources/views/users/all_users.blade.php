@extends('dashboard')
@section('admin')


<div class="content-wrapper">
            <!-- START PAGE CONTENT-->
            <div class="page-heading">
                <h1 class="page-title">Users</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href=""><i class="la la-home font-20"></i></a>
                    </li>
                   
                </ol>
            </div>
            <div class="page-content fade-in-up">
            <div class="ibox">
                    <div class="ibox-head">
                        <div class="ibox-title">All Users</div>
                        <a href="{{url('/add/user')}}" type="button" class="btn btn-primary"><i class="fa fa-plus-circle"></i> Add New</a>
                      
                    </div>
                    <div class="ibox-body">
                        <table class="table table-bordered table-hover table-responsive" id="example-table" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Photo</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Role</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                                @foreach($users as $key=> $item)
                                <tr>
                                    <td>{{ $key+1 }}</td> 
                                    <td><img src="{{ (!empty($item->photo)) ? url('upload/admin_image/'.$item->photo):url('upload/no_image.jpg') }}" style="width: 50px; height:50px;" >  </td>
                                    <td>{{$item->name}}</td>
                                    <td>{{$item->email}}</td>
                                   
                                    <td>{{$item->phone}}</td>
                                    <td> 
                                        @foreach($item->roles as $role)
                                             <span class="badge badge-pill bg-danger"> {{ $role->name }} </span>
                                        @endforeach
                                    </td>
                                    <td style="text-align: right;">
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#resetModal{{ $item->id }}"><i class="fa fa-key"></i> Reset</button>
                                    <a href="{{ route('edit.user',$item->id) }}" class="btn btn-success"  ><i class="fa fa-edit"></i> Edit</a>
                                    <a href="{{ route('delete.user',$item->id) }}" class="btn btn-danger" id="delete" ><i class="fa fa-trash"></i> Delete</a>

                                    </td>

                                        <!-- Reset Modal -->
                                        <div class="modal fade" id="resetModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Reset Password</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{route('reset.user.password',$item->id)}}" method="POST">
                                                                @csrf
                                                            <div class=" form-group">
                                                                <label>New Password:</label>
                                                                <input class="form-control" type="password"  name="password" placeholder="Enter..." required>
                                                            </div>
                                                          
                                                
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Reset Password</button>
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

                
            </div>
            <!-- END PAGE CONTENT-->
           
        </div>

      
</script>

@endsection
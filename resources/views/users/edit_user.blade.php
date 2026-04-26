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
                        <div class="ibox-title">Edit User</div>

                       
                    </div>
                    <div class="ibox-body">
                <form action="{{route('user.update')}}" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{$user->id}}">
                    <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Username:</label>
                                    <input type="text"  name="name" value="{{$user->name}}" class="form-control" placeholder="Enter.." required>
                                </div>
                                <div class="form-group">
                                    <label for="">Phone:</label>
                                    <input type="number"  name="phone" value="{{$user->phone}}" class="form-control" placeholder="Enter.." required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Email:</label>
                                    <input type="email"  name="email" value="{{$user->email}}" class="form-control" placeholder="Enter.." required>
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label">Role: </label>
                                    <select class="form-control select2_demo_1" name="roles" required>
                                                <option selected disabled value="">Select Role</option>
                                                @foreach($roles as $role)
                                                <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>{{ $role->name }}</option>
                                                @endforeach
                                    </select>
                                </div>
                            </div>
                            
                           
                    </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary"> <i class="fa fa-check-circle"></i> Save changes </button>
                                </div>
                </form>
                    </div>
                </div>

                
            </div>
            <!-- END PAGE CONTENT-->
           
        </div>

   
   
@endsection
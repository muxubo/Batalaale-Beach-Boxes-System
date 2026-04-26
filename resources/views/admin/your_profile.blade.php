@extends('dashboard')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<div class="content-wrapper">
            <!-- START PAGE CONTENT-->
            <div class="page-heading">
                <h1 class="page-title">Profile</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="index.html"><i class="la la-home font-20"></i></a>
                    </li>
                    <li class="breadcrumb-item">Profile</li>
                </ol>
            </div>
            <div class="page-content fade-in-up">
                <div class="row">
                    <div class="col-lg-3 col-md-4">
                        <div class="ibox">
                            <div class="ibox-body text-center">
                                <div class="m-t-20">
                                    <img id="showImage" class="img-circle" src="{{ (!empty($profile->photo)) ? url('upload/admin_image/'.$profile->photo) : url('upload/no_image.jpg') }}" />
                                </div>
                                <h5 class="font-strong m-b-10 m-t-10">{{$profile->name}}</h5>
                                <div class="m-b-20 text-muted">{{$profile->email}} <br> {{$profile->phone}}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-8">
                        <div class="ibox">
                            <div class="ibox-body">
                                <ul class="nav nav-tabs tabs-line">
                                   
                                    
                                    
                                </ul>
                                <div class="tab-content">
                                    
                                    <div class="tab-pane fade show active" id="tab-2">
                                        <form action="{{route('profile.store')}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-sm-6 form-group">
                                                    <label>Name:</label>
                                                    <input class="form-control" type="text" value="{{$profile->name}}" name="name" placeholder="Name" required>
                                                </div>
                                                <div class="col-sm-6 form-group">
                                                    <label>Email:</label>
                                                    <input class="form-control" name="email" value="{{$profile->email}}" type="email" placeholder="Email" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                            <div class="form-group col-sm-6">
                                                <label>Phone:</label>
                                                <input class="form-control" name="phone" value="{{$profile->phone}}" type="text" placeholder="Phone" required>
                                            </div>
                                            <div class="form-group col-sm-6">
                                                <label>Photo:</label>
                                                <input class="form-control" name="photo" id="image" type="file"  >
                                            </div>
                                            </div>
                                           <div class="text-center">
                                            <div class="form-group">
                                                <button class="btn btn-success" type="submit">Save changes</button>
                                            </div>
                                            </div>
                                        </form>
                                    </div>
                                 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <style>
                    .profile-social a {
                        font-size: 16px;
                        margin: 0 10px;
                        color: #999;
                    }

                    .profile-social a:hover {
                        color: #485b6f;
                    }

                    .profile-stat-count {
                        font-size: 22px
                    }
                </style>
                
            </div>
            <!-- END PAGE CONTENT-->
           
        </div>

        <script type="text/javascript">
	
	$(document).ready(function(){
		$('#image').change(function(e){
			var reader = new FileReader();
			reader.onload =  function(e){
				$('#showImage').attr('src',e.target.result);
			}
			reader.readAsDataURL(e.target.files['0']);
		});
	});

</script>
@endsection
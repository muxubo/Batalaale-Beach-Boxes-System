        
      @php

$id = Auth::user()->id;
$adminData = App\Models\User::find($id);

@endphp  
        
@php
 $prefix = Request::route()->getPrefix();
 $route = Route::current()->getName();

 @endphp    
        
        <nav class="page-sidebar" id="sidebar">
            <div id="sidebar-collapse">
                <div class="admin-block d-flex">
                    <div>
                        <img src="{{ (!empty($adminData->photo)) ? url('upload/admin_image/'.$adminData->photo) : url('upload/no_image.jpg') }}" width="45px" />
                    </div>
                    <div class="admin-info">
                        <div class="font-strong">{{$adminData->name}}</div><small>{{$adminData->phone}}</small></div>
                </div>
                <ul class="side-menu metismenu">
                    <li>
                        <a class="{{ ($route == 'dashboard')?'active':'' }}" href="{{url('/dashboard')}}"><i class="sidebar-item-icon fa fa-home"></i>
                            <span class="nav-label">DASHBOARD</span>
                        </a>
                    </li>
                     <li>
                        <a class="{{ ($route == 'all.countries')?'active':'' }}" href="{{url('/all/countries')}}"><i class="sidebar-item-icon mdi mdi-map-legend"></i>
                            <span class="nav-label">Countries</span>
                        </a>
                    </li>

                       <li>
                        <a class="{{ ($route == 'all.visitors')?'active':'' }}" href="{{url('/all/visitors')}}"><i class="sidebar-item-icon mdi mdi-bag-carry-on-check"></i>
                            <span class="nav-label">Visitors</span>
                        </a>
                    </li>


                    
                       <li>
                        <a class="{{ ($route == 'all.status')?'active':'' }}" href="{{url('/all/status')}}"><i class="sidebar-item-icon mdi mdi-bag-carry-on-check"></i>
                            <span class="nav-label">Status</span>
                        </a>
                    </li>

                    
                       <li>
                        <a class="{{ ($route == 'all.check')?'active':'' }}" href="{{url('/all/check')}}"><i class="sidebar-item-icon mdi mdi-bag-carry-on-check"></i>
                            <span class="nav-label">check</span>
                        </a>
                    </li>




                       <li>
                        <a class="{{ ($route == 'all.cities')?'active':'' }}" href="{{url('/all/cities')}}"><i class="sidebar-item-icon mdi mdi-domain"></i>
                            <span class="nav-label">Cities</span>
                        </a>
                    </li>
                

                      <li>
                        <a class="{{ ($route == 'all.boxes')?'active':'' }}" href="{{url('/all/boxes')}}"><i class="sidebar-item-icon mdi mdi-dropbox"></i>
                            <span class="nav-label">Boxes</span>
                        </a>
                    </li>
                    <li>
                        <a class="{{ ($route == 'report.view')?'active':'' }}" href="{{url('/reports')}}"><i class="sidebar-item-icon fas fa fa-file-alt"></i>
                            <span class="nav-label">REPORTS</span>
                        </a>
                    </li>
                   
                    <li class="heading">ROLE AND USERS</li>
                    <li>
                        <a class="{{ ($route == 'all.users')?'active':'' }}" href="{{url('/users')}}"><i class="sidebar-item-icon fa fa-key"></i>
                            <span class="nav-label">USERS</span>
                        </a>
                    </li>
                    <li class="{{ ($route == 'all.permission')?'active':'' }} {{ ($route == 'all.roles')?'active':'' }} {{ ($route == 'add.roles.permission')?'active':'' }} {{ ($route == 'all.roles.permission')?'active':'' }}">
                        <a href=""><i class="sidebar-item-icon fas fa-user-lock"></i>
                            <span class="nav-label">ROLE & PERMISSION</span><i class="fa fa-angle-left arrow"></i></a>
                        <ul class="nav-2-level collapse">
                            <li>
                                <a href="{{url('/all/permission')}}">PERMISSIONS</a>
                            </li>
                            <li>
                                <a href="{{url('/all/roles')}}">ROLES</a>
                            </li>
                            <li>
                                <a href="{{url('/add/roles/permission')}}">ASSIGN ROLE</a>
                            </li>
                            <li>
                                <a href="{{url('/all/roles/permission')}}">ROLES IN PERMISSION</a>
                            </li>
                        </ul>
                    </li>
                 
                </ul>
            </div>
        </nav>
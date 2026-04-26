<header class="header">
            <div class="page-brand">
                <a class="link" href="">
                    <span class="brand">BA
                        <span class="brand-tip">  T BEACH</span>
                    </span>
                    <span class="brand-mini">BA</span>
                </a>
            </div>
            <div class="flexbox flex-1">
                <!-- START TOP-LEFT TOOLBAR-->
                <ul class="nav navbar-toolbar">
                    <li>
                        <a class="nav-link sidebar-toggler js-sidebar-toggler"><i class="ti-menu"></i></a>
                    </li>
                   
                </ul>
                <!-- END TOP-LEFT TOOLBAR-->
                <!-- START TOP-RIGHT TOOLBAR-->
            
                <ul class="nav navbar-toolbar">

                    <li class="dropdown dropdown-inbox">
                       
                        <!-- <a class="nav-link dropdown-toggle" data-toggle="dropdown"><i class="mdi mdi-bell"></i>
                            <span class="badge badge-danger envelope-badge">6</span>
                        </a> -->
                      
                        <ul class="dropdown-menu dropdown-menu-right dropdown-menu-media">
                            <li class="dropdown-menu-header">
                                <div>
                                    <span><strong>8 New</strong> Stock Alert Notifications</span>
                                    <a class="pull-right" href="{{url('/stock/alerts')}}">view all</a>
                                </div>
                            </li>
                            <li class="list-group list-group-divider scroller" data-height="240px" data-color="#71808f">
                                <div>
                               
                                    <a class="list-group-item" href="{{url('/stock/alerts')}}">
                                        <div class="media">
                                            <div class="media-img">
                                                <span class="badge badge-danger badge-big"><i class="mdi mdi-alert"></i></span>
                                            </div>
                                            <div class="media-body">
                                                <div class="font-13">9 New product stock alerts.</div></div>
                                        </div>
                                    </a>
                              
                               
                                <hr>
                                </div>
                            </li>
                        </ul>
                    </li>
                    
                            @php

                            $id = Auth::user()->id;
                            $adminData = App\Models\User::find($id);

                            @endphp
                    <li class="dropdown dropdown-user">
                        <a class="nav-link dropdown-toggle link" data-toggle="dropdown">
                            <img src="{{ (!empty($adminData->photo)) ? url('upload/admin_image/'.$adminData->photo) : url('upload/no_image.jpg') }}" />
                           </a>
                        <ul class="dropdown-menu dropdown-menu-left">
                            <a class="dropdown-item" href="{{route('your.profile')}}"><i class="fa fa-user"></i>Profile</a>
                            <a class="dropdown-item" href="{{route('change.password')}}"><i class="fa fa-lock"></i>Change Password</a>
                            @if(Auth::user()->can('settings.menu'))
                            <a class="dropdown-item" href="{{route('company.setting')}}"><i class="fa fa-cog"></i>Settings</a>
                            @endif
                            <li class="dropdown-divider"></li>
                            <a class="dropdown-item" href="{{route('admin.logout')}}"><i class="fa fa-power-off"></i>Logout</a>
                        </ul>
                    </li>
                </ul>

                <!-- END TOP-RIGHT TOOLBAR-->
            </div>
        </header>
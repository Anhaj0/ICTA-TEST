<?php if(Session()->has('user_id')){ ?>

<body class="hold-transition sidebar-mini">

    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <!--   <li class="nav-item d-none d-sm-inline-block">
        <a href="../../index3.html" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li> -->
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">


                <!-- Notifications Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-user"></i>
                        <span class="">{{ session('fname') }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu dropdown-menu-left text-center">
                        <div class="bg-info">
                            <a href="{{ URL::to('/user_profile') }}">
                                <button type="button" class="btn">My Profile</button>
                            </a>
                        </div>
                        <div class="bg-teal">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn">Logout</button>
                            </form>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a class="brand-link">
                <img src="{{ asset('admin/dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
                    class="brand-image img-circle elevation-3" style="opacity: .8">
                <span class="brand-text font-weight-light">SLDHA</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user (optional) -->

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                        <!--  <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="../../index.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Dashboard v1</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../index2.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Dashboard v2</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="../../index3.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Dashboard v3</p>
                </a>
              </li>
            </ul>
          </li> -->

                        <?php  if(session('user_category') == 'MOH - Health Information Unit Users')   { ?>
                        <li class="nav-item">
                            <a href="{{ URL::to('/users') }}"
                                class="nav-link {{ request()->is('user*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-alt"></i>
                                <p>Users</p>
                            </a>
                        </li>
                        <?php }  ?>


                        <?php  if(session('user_category') == 'Data Entry Officer')   { ?>

                        <li
                            class="nav-item {{ request()->is('application*') ? 'active menu-is-opening menu-open' : '' }}">
                            <a href="#" class="nav-link {{ request()->is('application*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-edit"></i>
                                <p>
                                    Enlistment Forms
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>

                            <ul class="nav nav-treeview">

                                <li class="nav-item">
                                    <a href="{{ URL::to('/application_one') }}"
                                        class="nav-link {{ request()->is('application_one*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Application Form 1</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ URL::to('/application_two') }}"
                                        class="nav-link {{ request()->is('application_two*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Application Form 2</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ URL::to('/application_three') }}"
                                        class="nav-link {{ request()->is('application_three*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Application Form 3</p>
                                    </a>
                                </li>


                            </ul>
                        </li>


                        <?php    }   ?>
                        <li
                            class="nav-item {{ request()->is('load_applications*') ? 'active menu-is-opening menu-open' : '' }}">
                            <a href="#"
                                class="nav-link {{ request()->is('load_applications*') ? 'active' : '' }}">
                                <i class="nav-icon fas  fa-copy"></i>
                                <p>
                                    Enlistment Forms List
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ URL::to('/load_applications_one') }}"
                                        class="nav-link {{ request()->is('load_applications_one*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Form 1 List</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ URL::to('/load_applications_two') }}"
                                        class="nav-link {{ request()->is('load_applications_two*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Form 2 List</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ URL::to('/load_applications_three') }}"
                                        class="nav-link {{ request()->is('load_applications_three*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Form 3 List</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <?php  if(session('user_category') == 'MOH - Health Information Unit Users'  || session('user_category') == 'Observer')   { ?>
                        <li
                            class="nav-item {{ request()->is('report*') ? 'active menu-is-opening menu-open' : '' }}">
                            <a href="#"
                                class="nav-link {{ request()->is('report*') ? 'active' : '' }}">
                                <i class="nav-icon fas  fa-copy"></i>
                                <p>
                                    Reports List
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ URL::to('/report_hospital') }}"
                                        class="nav-link {{ request()->is('report_hospital*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Institution Wise</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ URL::to('/report_approved_software') }}"
                                        class="nav-link {{ request()->is('report_approved_software*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>System Wise</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <?php }  ?>

                        <?php  if(session('user_category') == 'MOH - Health Information Unit Users')   { ?>
                            <li
                                class="nav-item {{ request()->is('decommission*') ? 'active menu-is-opening menu-open' : '' }}">
                                <a href="{{ URL::to('/decommission_list') }}"
                                    class="nav-link {{ request()->is('decommission*') ? 'active' : '' }}">
                                    <i class="nav-icon fas  fa-copy"></i>
                                    <p>
                                        Implemented List
                                        {{-- <i class="right fas fa-angle-left"></i> --}}
                                    </p>
                                </a>
                            </li>
                            <?php }  ?>

                               <!--  <li
                                class="nav-item {{ request()->is('user_guide*') ? 'active menu-is-opening menu-open' : '' }}">
                                <a href="{{ URL::to('/user_guide') }}"
                                    class="nav-link {{ request()->is('user_guide*') ? 'active' : '' }}">
                                    <i class="nav-icon fas  fa-copy"></i>
                                    <p>
                                        User Guide
                                        {{-- <i class="right fas fa-angle-left"></i> --}}
                                    </p>
                                </a>
                            </li> -->

                              <li
                            class="nav-item {{ request()->is('*docs') ? 'active menu-is-opening menu-open' : '' }}">
                            <a href="#"
                                class="nav-link {{ request()->is('*docs') ? 'active' : '' }}">
                                <i class="nav-icon fas  fa-copy"></i>
                                <p>
                                    Documents
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                 <li
                                class="nav-item {{ request()->is('user_guide_docs') ? 'active menu-is-opening menu-open' : '' }}">
                                <a href="{{ URL::to('/user_guide_docs') }}"
                                    class="nav-link {{ request()->is('user_guide_docs') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>
                                        User Guide
                                    </p>
                                </a>
                            </li>
                                <li class="nav-item">
                                    <a href="{{ URL::to('/moh_approved_forms_docs') }}"
                                        class="nav-link {{ request()->is('moh_approved_forms_docs*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p> MoH Approved Forms</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ URL::to('/SOP_docs') }}"
                                        class="nav-link {{ request()->is('SOP_docs*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>SOP</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="https://www.who.int/publications/i/item/WHO-RHR-18.06" target="_blank" 
                                        class="nav-link {{ request()->is('WHO_classification_docs*') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>
WHO classification</p>
                                    </a>
                                </li>
                            </ul>
                        </li>




                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>
        <?php } ?>

<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-info sidebar sidebar-dark accordion" id="accordionSidebar">
            <br>
         
            <br>
            <hr class="sidebar-divider my-0">
            <li class="nav-item active">
                <a class="nav-link" href="{{route('dashboard')}}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <hr class="sidebar-divider">
            <div class="sidebar-heading">
                Main Menu
            </div>
            
            
                
           
            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAuthentication" aria-expanded="true" aria-controls="collapseAuthentication">
                    <i class="fas fa-fw fa-fingerprint"></i>
                    <span>Add Users</span>
                </a>
                
            </li>
            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProjects" aria-expanded="true" aria-controls="collapseProjects">
                    <i class="fas fa-fw fa-file"></i>
                    <span>Projects Management</span>
                </a>
                <div id="collapseProjects" class="collapse" aria-labelledby="projects" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="admin-projects.html">Projects</a>
                        <a class="collapse-item" href="admin-project-add.html">Add Project</a>
                    </div>
                </div>
            </li>
            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTeam" aria-expanded="true" aria-controls="collapseTeam">
                    <i class="fas fa-fw fa-id-card"></i>
                    <span>Team Management</span>
                </a>
                <div id="collapseTeam" class="collapse" aria-labelledby="team" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="admin-team.html">Team</a>
                        <a class="collapse-item" href="admin-team-add.html">Add a Team Member</a>
                    </div>
                </div>
            </li>
            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFaqs" aria-expanded="true" aria-controls="collapseFaqs">
                    <i class="fas fa-fw fa-comments"></i>
                </a>
                <div id="collapseFaqs" class="collapse" aria-labelledby="faqs" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="admin-faqs.html">FAQs</a>
                        <a class="collapse-item" href="admin-faq-add.html">Add FAQ</a>
                    </div>
                </div>
            </li>
            <hr class="sidebar-divider d-none d-md-block">
            <li class="nav-item">
                <a class="nav-link" href="{{route('admin.logout')}}">
                    <i class="fas fa-power-off"></i>
                    <span>Logout</span>
                </a>
            </li>
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-0 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                        </li>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Admin</span>
                                <img class="img-profile rounded-circle" src="backend/images/profile.svg" alt="Company Name">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="admins.html">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="admin-update-password.html">
                                    <i class="fas fa-fingerprint fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Change Password
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="admin-logout.html" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <div class="sidebar sidebar-style-2" data-background-color="dark2">
                  <div class="sidebar-wrapper scrollbar scrollbar-inner">
                    <div class="sidebar-content">
                      <div class="user">
                        <div class="avatar-sm float-left mr-2">
                          <img src="assets/img/blank-user.jpg" alt="Admin Image" class="avatar-img rounded-circle">
                        </div>
                
                        <div class="info">
                          <a data-toggle="collapse" href="#adminProfileMenu" aria-expanded="true">
                            <span>
                              Admin Name
                              <span class="user-level">Super Admin</span>
                              <span class="caret"></span>
                            </span>
                          </a>
                          <div class="clearfix"></div>
                          <div class="collapse in" id="adminProfileMenu">
                            <ul class="nav">
                              <li><a href="#"><span class="link-collapse">Edit Profile</span></a></li>
                              <li><a href="#"><span class="link-collapse">Change Password</span></a></li>
                              <li><a href="#"><span class="link-collapse">Logout</span></a></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                
                  
                    </div>
                  </div>
                </div>
                
                <div class="sidebar">
  <div class="scrollbar-inner sidebar-wrapper">
    <div class="nav">
      <ul class="nav">
        <!-- Dashboard -->
        <li class="nav-item">
          <a href="{{ route('dashboard') }}">
            <i class="fal fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- User Management -->
        <li class="nav-item">
          <a href="{{ route('user.list') }}">
            <i class="fal fa-user-cog"></i>
            <p>User Management</p>
          </a>
        </li>

        <!-- Restaurants Management -->
        <li class="nav-item">
          <a href="{{ route('resturent.list') }}">
            <i class="fal fa-utensils"></i>
            <p>Restaurants Management</p>
          </a>
        </li>

        <!-- Report Feedback -->
        <li class="nav-item">
          <a href="{{ route('report.feedback') }}">
            <i class="fal fa-comment-dots"></i>
            <p>Report Feedback</p>
          </a>
        </li>
      </ul>
    </div>
  </div>
</div>

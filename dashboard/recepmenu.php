 <?php
 check_access(array('Receptionist'));
 ?>
 <!-- GLOBAL-LOADER -->
    <!-- <div id="global-loader">
        <img src="assets/images/loader.svg" class="loader-img" alt="Loader">
    </div> -->
    <!-- /GLOBAL-LOADER -->

    <!-- PAGE -->
    <div class="page">
        <div class="page-main">

            <!-- app-Header -->
            <div class="app-header header sticky">
                <div class="container-fluid main-container">
                    <div class="d-flex">
                        <a aria-label="Hide Sidebar" class="app-sidebar__toggle" data-bs-toggle="sidebar" href="javascript:void(0)"></a>
                        <!-- sidebar-toggle-->
                        <a class="logo-horizontal " href="recepdash.php">
                            <img src="assets/images/brand/logo-dark.png" class="header-brand-img desktop-logo" alt="logo">
                            <img src="assets/images/brand/logo-white.png" class="header-brand-img light-logo1"
                                alt="logo">
                        </a>
                        <!-- LOGO -->
                         
                        <div class="main-header-center ms-3 d-none d-lg-block">
                            <form action="search.php" method="post">
                            <input type="text" name="search" class="form-control" id="typehead" placeholder="Search for member...">
                            <button type="submit" class="btn px-0 pt-2"><i class="fe fe-search" aria-hidden="true"></i></button>
                            </form>
                        </div>
                        
                        <div class="d-flex order-lg-2 ms-auto header-right-icons">
                            <!-- SEARCH -->
                            <button class="navbar-toggler navresponsive-toggler d-lg-none ms-auto" type="button"
                                data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent-4"
                                aria-controls="navbarSupportedContent-4" aria-expanded="false"
                                aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon fe fe-more-vertical"></span>
                            </button>
                            <div class="navbar navbar-collapse responsive-navbar p-0">
                                <div class="collapse navbar-collapse" id="navbarSupportedContent-4">
                                    <div class="d-flex order-lg-2">
                                        <div class="dropdown d-lg-none d-flex">
                                            <a href="javascript:void(0)" class="nav-link icon" data-bs-toggle="dropdown">
                                                <i class="fe fe-search"></i>
                                            </a>
                                            <div class="dropdown-menu header-search dropdown-menu-start">
                                                <div class="input-group w-100 p-2">
                                                    <input type="text" class="form-control" placeholder="Search....">
                                                    <div class="input-group-text btn btn-primary">
                                                        <i class="fa fa-search" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- COUNTRY -->
                                        <div class="d-flex">
                                            <a class="nav-link icon theme-layout nav-link-bg layout-setting">
                                                <span class="dark-layout"><i class="fe fe-moon"></i></span>
                                                <span class="light-layout"><i class="fe fe-sun"></i></span>
                                            </a>
                                        </div>
                                        <!-- Theme-Layout -->
                             
                                        <!-- CART -->
                                        <div class="dropdown d-flex">
                                            <a class="nav-link icon full-screen-link nav-link-bg">
                                                <i class="fe fe-minimize fullscreen-button"></i>
                                            </a>
                                        </div>
                                        <!-- FULL-SCREEN -->
                                        <!--  -->
                                        <!-- NOTIFICATIONS -->
                                        
                                        <!-- MESSAGE-BOX -->
                                        
                                        <!-- SIDE-MENU -->
                                        <div class="dropdown d-flex profile-1">
                                            <a href="javascript:void(0)" data-bs-toggle="dropdown" class="nav-link leading-none d-flex">
                                                <img src="passport/<?php echo $session_passport?>" alt="profile-user"
                                                    class="avatar  profile-user brround cover-image">
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                                <div class="drop-heading">
                                                    <div class="text-center">
                                                        <h5 class="text-dark mb-0 fs-14 fw-semibold"><?php echo $session_fullname; ?></h5>
                                                        <small class="text-muted"><?php echo $session_role; ?></small>
                                                    </div>
                                                </div>
                                                <div class="dropdown-divider m-0"></div>
                                              
                                                <a class="dropdown-item" href="slogout.php" onclick="return confirm('Are you sure you want to sign out?')">
                                                    <i class="dropdown-icon fe fe-alert-circle"></i> Log out
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /app-Header -->

            <!--APP-SIDEBAR-->
            <div class="sticky">
                <div class="app-sidebar__overlay" data-bs-toggle="sidebar"></div>
                <div class="app-sidebar">
                    <div class="side-header">
                        <a class="header-brand1" href="recepdash.php">
                            <img src="assets/images/brand/logo-white.png" class="header-brand-img desktop-logo" alt="logo">
                            <img src="assets/images/brand/icon-white.png" class="header-brand-img toggle-logo"
                                alt="logo">
                            <img src="assets/images/brand/icon-dark.png" class="header-brand-img light-logo" alt="logo">
                            <img src="assets/images/brand/logo-dark.png" class="header-brand-img light-logo1"
                                alt="logo">
                        </a>
                        <!-- LOGO -->
                    </div>
                    <div class="main-sidemenu">
                        <div class="slide-left disabled" id="slide-left"><svg xmlns="http://www.w3.org/2000/svg"
                                fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                                <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z" />
                            </svg></div>
                        <ul class="side-menu">
                            <li class="sub-category">
                                <h5>Main</h5>
                            </li>
                            <li class="slide">
                                <a class="side-menu__item has-link" data-bs-toggle="slide" href="recepdash.php"><i
                                        class="side-menu__icon fe fe-home"></i><span
                                        class="side-menu__label">Dashboard</span></a>
                            </li>

                            <li class="sub-category">
                                <h5>Patient</h5>
                            </li>
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="register-patient.php"><i
                                        class="side-menu__icon fe fe-user-plus"></i><span
                                        class="side-menu__label">Register Patient</span><i
                                        class="angle fe fe-chevron-right hor-angle"></i>
                                </a>
                            </li>
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="research-patient.php"><i
                                        class="side-menu__icon fe fe-search"></i><span
                                        class="side-menu__label">Search Patient</span><i
                                        class="angle fe fe-chevron-right hor-angle"></i>
                                </a>
                            </li>

                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="all-patients-lists.php"><i
                                        class="side-menu__icon fe fe-users"></i><span
                                        class="side-menu__label">All Patients</span><i
                                        class="angle fe fe-chevron-right hor-angle"></i>
                                </a>
                            </li>
                             <li class="sub-category">
                                <h5>Scheduling</h5>
                            </li>
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="rebook-visit.php"><i
                                        class="side-menu__icon fe fe-e-passport"></i><span
                                        class="side-menu__label">Book Visit</span><i
                                        class="angle fe fe-chevron-right hor-angle"></i>
                                </a>
                            </li>
                            <li class="sub-category">
                                <h5>Records</h5>
                            </li>
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="retoday-patients.php"><i
                                        class="side-menu__icon fe fe-calendar-today"></i><span
                                        class="side-menu__label">Today's Patient</span><i
                                        class="angle fe fe-chevron-right hor-angle"></i>
                                </a>
                            </li>
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="visits-record.php"><i
                                        class="side-menu__icon fe fe-clipboard-list"></i><span
                                        class="side-menu__label">Visit Records</span><i
                                        class="angle fe fe-chevron-right hor-angle"></i>
                                </a>
                            </li>
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="appointments-record.php"><i
                                        class="side-menu__icon fe fe-calendar-check"></i><span
                                        class="side-menu__label">View Appointments</span><i
                                        class="angle fe fe-chevron-right hor-angle"></i>
                                </a>
                            </li>
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="walkin-lab-status.php"><i
                                        class="side-menu__icon fe fe-test-pipe-2"></i><span
                                        class="side-menu__label">Walk-In Lab Status</span><i
                                        class="angle fe fe-chevron-right hor-angle"></i>
                                </a>
                            </li>
                            <li class="sub-category">
                                <h5>Lab Only</h5>
                            </li>
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="lab-only-request.php"><i
                                        class="side-menu__icon fe fe-test-pipe"></i><span
                                        class="side-menu__label">Lab Only Request</span><i
                                        class="angle fe fe-chevron-right hor-angle"></i>
                                </a>
                            </li>
                            <li class="sub-category">
                                <h5>Payment</h5>
                            </li>
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="create_bill.php"><i
                                        class="side-menu__icon ti ti-receipt me-2"></i><span
                                        class="side-menu__label">Billing</span><i
                                        class="angle fe fe-chevron-right hor-angle"></i>
                                </a>
</li>

										</div>
										<div class="panel-body tabs-menu-body p-0 border-0">
										</div>
									</li>
								</ul>
                            </li>
                            </li>
                            
                            </li>
                            
                        </ul>
                        <!-- <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191"
                                width="24" height="24" viewBox="0 0 24 24">
                                <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z" />
                            </svg></div> -->
                    </div>
                </div>
            </div>
            <!--/APP-SIDEBAR-->
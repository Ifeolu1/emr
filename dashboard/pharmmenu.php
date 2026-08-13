 <?php
 check_access(array('Pharmacist'));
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
                        <a class="logo-horizontal " href="index.php">
                            <img src="assets/images/brand/white.png" class="header-brand-img desktop-logo" alt="logo">
                            <img src="assets/images/brand/white.png" class="header-brand-img light-logo1"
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
                                                <img src="../adminregister/passport/<?php echo $session_passport?>" alt="profile-user"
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
                                                <a class="dropdown-item" href="profile.php">
                                                    <i class="dropdown-icon fe fe-user"></i> Profile
                                                </a>
                                                <a class="dropdown-item" href="">
                                                    <i class="dropdown-icon fe fe-mail"></i> Inbox
                                                    <!-- <span class="badge bg-danger rounded-pill float-end">5</span> -->
                                                </a>
                                                <!-- <a class="dropdown-item" href="lockscreen.html">
                                                    <i class="dropdown-icon fe fe-lock"></i> Lockscreen
                                                </a> -->
                                                <a class="dropdown-item" href="logout.php" onclick="return confirm('Are you sure you want to sign out?')">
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
                        <a class="header-brand1" href="index.php">
                            <img src="assets/images/brand/white.png" class="header-brand-img desktop-logo" alt="logo">
                            <img src="assets/images/brand/iconwhite.png" class="header-brand-img toggle-logo"
                                alt="logo">
                            <img src="assets/images/brand/icondark.png" class="header-brand-img light-logo" alt="logo">
                            <img src="assets/images/brand/white.png" class="header-brand-img light-logo1"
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
                            
                            <li class="slide">
                                <a class="side-menu__item has-link" data-bs-toggle="slide" href="index.php"><i
                                        class="side-menu__icon fe fe-home"></i><span
                                        class="side-menu__label">Dashboard</span></a>
                            </li>
                            
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0)"><i
                                        class="side-menu__icon fe fe-slack"></i><span
                                        class="side-menu__label">Member</span><i
                                        class="angle fe fe-chevron-right"></i>
                                </a>
								<ul class="slide-menu">
									<li class="panel sidetab-menu">
										<div class="tab-menu-heading p-0 pb-2 border-0">
											<div class="tabs-menu ">
												<!-- Tabs -->
												<ul class="nav panel-tabs">
													<li><a href="#side1" class="d-flex active" data-bs-toggle="tab"><i class="fe fe-monitor me-2"></i><p>Home</p></a></li>
													<li><a href="#side2" data-bs-toggle="tab" class="d-flex"><i class="fe fe-message-square me-2"></i><p>Chat</p></a></li>
												</ul>
											</div>
										</div>
										<div class="panel-body tabs-menu-body p-0 border-0">
											<div class="tab-content">
												<div class="tab-pane active" id="side1">
													<ul class="sidemenu-list">
                                                        <li class="side-menu-label1"><a href="javascript:void(0)">Apps</a></li>
                                                        <li><a href="addnewmember.php" class="slide-item">Add New Member</a></li>
                                                        <li><a href="datatable.php" class="slide-item">View all Members</a></li>
                                                        <li><a href="#" class="slide-item" data-bs-target="#memreportbyspecialization" data-bs-toggle="modal"> Reports By Specialization</a></li>
                                                        <li><a href="membertransreportbydate.php" class="slide-item"  data-bs-target="#memreportbydate" data-bs-toggle="modal">Reports By Date</a></li>
                                                     
                                                    <div class="menutabs-content mt-5 p-0">
                                                        
                                                    </div>
                                                </div>
												<div class="tab-pane" id="side2">
													
                                                    <div class="main-chat-list tab-pane">
                                                        
                                                    </div>
												</div>
											</div>
										</div>
									</li>
								</ul>
                            </li>
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0)"><i
                                        class="side-menu__icon fe fe-package"></i><span
                                        class="side-menu__label">Transaction</span><i
                                        class="angle fe fe-chevron-right"></i>
                                </a>
								<ul class="slide-menu mega-slide-menu">
                                    <li class="panel sidetab-menu">
                                        <div class="tab-menu-heading p-0 pb-2 border-0">
                                            <div class="tabs-menu ">
                                                <!-- Tabs -->
                                                <ul class="nav panel-tabs">
													<li><a href="#side5" class="d-flex active" data-bs-toggle="tab"><i class="fe fe-monitor me-2"></i><p>Home</p></a></li>
													<li><a href="#side6" data-bs-toggle="tab" class="d-flex"><i class="fe fe-message-square me-2"></i><p>Chat</p></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="panel-body tabs-menu-body p-0 border-0">
                                            <div class="tab-content">
                                                <div class="tab-pane active" id="side5">
                                                    <ul class="sidemenu-list mega-menu-list">
                                                        <li class="side-menu-label1"><a href="javascript:void(0)">Bootstrap</a></li>
                                                        <li><a href="#" class="slide-item" data-bs-target="#reportbydate" data-bs-toggle="modal" class="slide-item"> Report By date</a></li>
                                                        <li><a href="#" class="slide-item" data-bs-target="#reportbypurpose" data-bs-toggle="modal"> Report By Donations</a></li>
                                                        <li><a href="#" class="slide-item" data-bs-target="#reportbytype" data-bs-toggle="modal"> Reports by Type</a></li>
                                                        <li><a href="#" class="slide-item" data-bs-target="#reportbymethod" data-bs-toggle="modal" > Report By Method</a></li>
                                                       
                                                    </ul>

                                                    

                                                    

                                                    <div class="menutabs-content mt-5 p-0">
                                                        
                                                    </div>
                                                </div>
                                                <div class="tab-pane" id="side6">
													
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </li>
                            
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0)"><i
                                        class="side-menu__icon fe fe-layers"></i><span
                                        class="side-menu__label">Table</span><i
                                        class="angle fe fe-chevron-right"></i>
                                </a>

								<ul class="slide-menu">
									<li class="panel sidetab-menu">
										<div class="tab-menu-heading p-0 pb-2 border-0">
											<div class="tabs-menu ">
												<!-- Tabs -->
												<ul class="nav panel-tabs">
													<li><a href="#side9" class="d-flex active" data-bs-toggle="tab"><i class="fe fe-monitor me-2"></i><p>Home</p></a></li>
													<li><a href="#side10" data-bs-toggle="tab" class="d-flex"><i class="fe fe-message-square me-2"></i><p>Chat</p></a></li>
												</ul>
											</div>
										</div>
										<div class="panel-body tabs-menu-body p-0 border-0">
											<div class="tab-content">
												<div class="tab-pane active" id="side9">
													<ul class="sidemenu-list">
                                                        <li class="side-menu-label1"><a href="javascript:void(0)">Pages</a></li>
                                                        <li><a href="profile.php" class="slide-item"> Profile</a></li>
                                                        
                                                        <li class="sub-slide">
                                                            <a class="sub-side-menu__item" data-bs-toggle="sub-slide" href="javascript:void(0)"><span
                                                                    class="sub-side-menu__label">Tables</span><i
                                                                    class="sub-angle fe fe-chevron-right"></i></a>
                                                            <ul class="sub-slide-menu">
                                                                <!-- <li><a href="tables.html" class="sub-slide-item">Default table</a></li> -->
                                                                <li><a href="datatable.php" class="sub-slide-item"> Data Tables</a></li>
                                                                <!-- <li><a href="edit-table.html" class="sub-slide-item"> Edit Tables</a></li> -->
                                                                <!-- <li><a href="extension-tables.html" class="sub-slide-item"> Extension Tables</a></li> -->
                                                            </ul>
                                                        </li>
                                                       
                                                    <div class="menutabs-content mt-5 p-0">
                                                        
                                                    </div>
												</div>
												<div class="tab-pane" id="side10">
													
                                                        
												</div>
											</div>
										</div>
									</li>
								</ul>
                            </li>
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0)"><i
                                        class="side-menu__icon fe fe-shopping-bag"></i><span
                                        class="side-menu__label">Loan</span><i
                                        class="angle fe fe-chevron-right"></i>
                                </a>
								<ul class="slide-menu">
									<li class="panel sidetab-menu">
										<div class="tab-menu-heading p-0 pb-2 border-0">
											<div class="tabs-menu ">
												<!-- Tabs -->
												<ul class="nav panel-tabs">
													<li><a href="#side13" class="d-flex active" data-bs-toggle="tab"><i class="fe fe-monitor me-2"></i><p>Home</p></a></li>
													<li><a href="#side14" data-bs-toggle="tab" class="d-flex"><i class="fe fe-message-square me-2"></i><p>Chat</p></a></li>
												</ul>
											</div>
										</div>
										<div class="panel-body tabs-menu-body p-0 border-0">
											<div class="tab-content">
												<div class="tab-pane active" id="side13">
													<ul class="sidemenu-list">
                                                        <li class="side-menu-label1"><a href="javascript:void(0)">E-Commerce</a></li>
                                                        <li><a href="shop.html" class="slide-item"> l</a></li>
                                                        <!-- <li><a href="shop-description.html" class="slide-item"> Product Details</a></li>
                                                        <li><a href="cart.html" class="slide-item"> Shopping Cart</a></li>
                                                        <li><a href="add-product.html" class="slide-item"> Add Product</a></li>
                                                        <li><a href="wishlist.html" class="slide-item"> Wishlist</a></li>
                                                        <li><a href="checkout.html" class="slide-item"> Checkout</a></li> -->
													</ul>
                                                    
									</li>
								</ul>
                            </li>
                            <li class="slide">
                                <a class="side-menu__item" data-bs-toggle="slide" href="javascript:void(0)"><i
                                        class="side-menu__icon fe fe-folder"></i><span class="side-menu__label">Employees</span><span class="badge bg-pink side-badge"></span><i
                                        class="angle fe fe-chevron-right hor-angle"></i>
                                </a>
								<ul class="slide-menu">
									<li class="panel sidetab-menu">
										<div class="tab-menu-heading p-0 pb-2 border-0">
											<div class="tabs-menu ">
												<!-- Tabs -->
												<ul class="nav panel-tabs">
													<li><a href="#side17" class="d-flex active" data-bs-toggle="tab"><i class="fe fe-monitor me-2"></i><p>Home</p></a></li>
													<li><a href="#side18" data-bs-toggle="tab" class="d-flex"><i class="fe fe-message-square me-2"></i><p>Chat</p></a></li>
												</ul>
											</div>
										</div>
										<div class="panel-body tabs-menu-body p-0 border-0">
											<div class="tab-content">
												<div class="tab-pane active" id="side17">
													<ul class="sidemenu-list">
                                                        <li class="side-menu-label1"><a href="javascript:void(0)">File Manager</a></li>
                                                        <li><a href="" data-bs-target="#addnewemployee" data-bs-toggle="modal" class="slide-item"> Add New Employees</a></li>
                                                        <li><a href="" class="slide-item"> View all Employees</a></li>
                                                        
													</ul>
                                                    <div class="menutabs-content mt-5 p-0">
                                                        
                                                    </div>
												</div>
												<div class="tab-pane" id="side18">
                                                        
												</div>
											</div>
										</div>
									</li>
								</ul>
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


            <!-- REPORT BY DATE -->
    <div class="modal fade" id="reportbydate">
        <div class="modal-dialog" role="document">
            <div class="modal-content  modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">Report By Date Transaction </h6>
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                   <form action="transreportbydate.php" method="post">
                    <div class="form_row">
                        
                    <div class="col-xl-12 mb-3">
                    <label for=""> Date From:
                    <input type="date" class="form-control" id="" value="" name="datefrom" required></label>
                     </div>

                    <div class="col-xl-12 mb-3">
                    <label for=""> Date to:
                    <input type="date" class="form-control" id="" value="" name="dateto" required></label>
                     </div>
                     <div class=" col-xl-6 mb-3">
                     <button class="btn btn-success btn-block" name="submit" type="submit">Generate Report</button>
                     </div>

                     </div>
                        
                     
                   </form>
                    
                </div>
            </div>
        </div>
    </div>
    <!-- End Select2 modal -->

            <!-- REPORT BY MOTHOD -->
    <div class="modal fade" id="reportbymethod">
        <div class="modal-dialog" role="document">
            <div class="modal-content  modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">Report By Method Transaction </h6>
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                   <form action="transreportbymethod.php" method="post">
                    <div class="form_row">
                        
                    <div class="col-xl-12 mb-3">
                    <label for=""> Date From:
                    <input type="date" class="form-control" id="" value="" name="datefrom" required></label>
                     </div>

                    <div class="col-xl-12 mb-3">
                    <label for=""> Date to:
                    <input type="date" class="form-control" id="" value="" name="dateto" required></label>
                     </div>
                     <div class="col-xl-12 mb-3">
                    <select name="method" id="" class="form-control select2" required>
                        <option selected disabled value="">METHOD</option>
                        <option value="POS">POS</option>
                        <option value="TRANSFER">TRANSFER</option>
                        <option value="CASH">CASH</option>
                        <option value="WITHDRAWAL">WITHDRAWAL</option>
                    </select>
                     </div>
                     <div class=" col-xl-6 mb-3">
                     <button class="btn btn-success btn-block" name="submit" type="submit">Generate Report</button>
                     </div>

                     </div>
                        
                     
                   </form>
                    
                </div>
            </div>
        </div>
    </div>
    <!-- End Select2 modal -->

            <!-- REPORT BY TYPE -->
    <div class="modal fade" id="reportbytype">
        <div class="modal-dialog" role="document">
            <div class="modal-content  modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">Report By Type Transaction </h6>
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                   <form action="transreportbytype.php" method="post">
                    <div class="form_row">
                        
                    <div class="col-xl-12 mb-3">
                    <label for=""> Date From:
                    <input type="date" class="form-control" id="" value="" name="datefrom" required></label>
                     </div>

                    <div class="col-xl-12 mb-3">
                    <label for=""> Date to:
                    <input type="date" class="form-control" id="" value="" name="dateto" required></label>
                     </div>
                     <div class="col-xl-12 mb-3">
                    <select name="type" id="" class="form-control select2" required>
                        <option selected disabled value="">TYPE</option>
                        <option value="credit">credit</option>
                        <option value="debit">debit</option>
                    </select>
                     </div>
                     <div class=" col-xl-6 mb-3">
                     <button class="btn btn-success btn-block" name="submit" type="submit">Generate Report</button>
                     </div>

                     </div>
                        
                     
                   </form>
                    
                </div>
            </div>
        </div>
    </div>
    <!-- End Select2 modal -->

            <!-- REPORT BY DONATIONS -->
    <div class="modal fade" id="reportbypurpose">
        <div class="modal-dialog" role="document">
            <div class="modal-content  modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">Report By Donation Transaction </h6>
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                   <form action="transreportbydonations.php" method="post">
                    <div class="form_row">
                        
                    <div class="col-xl-12 mb-3">
                    <label for=""> Date From:
                    <input type="date" class="form-control" id="" value="" name="datefrom" required></label>
                     </div>

                    <div class="col-xl-12 mb-3">
                    <label for=""> Date to:
                    <input type="date" class="form-control" id="" value="" name="dateto" required></label>
                     </div>
                     <div class="col-xl-12 mb-3">
                    <select name="purpose" id="" class="form-control select2" required>
                        <option selected disabled value="">TYPE</option>
                        <option value="donation">donation</option>
                        <option value="monthlyfee">monthly fee</option>
                        <option value="loan">loan</option>
                        <option value="withdraw">withdraw</option>
                    </select>
                     </div>
                     <div class=" col-xl-6 mb-3">
                     <button class="btn btn-success btn-block" name="submit" type="submit">Generate Report</button>
                     </div>

                     </div>
                        
                     
                   </form>
                    
                </div>
            </div>
        </div>
    </div>
    <!-- End Select2 modal -->





            <!-- REPORT BY DATE MEMBER -->
    <div class="modal fade" id="memreportbydate">
        <div class="modal-dialog" role="document">
            <div class="modal-content  modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">Report By Date Transaction </h6>
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                   <form action="membertransreportbydate.php" method="post">
                    <div class="form_row">
                        
                    <div class="col-xl-12 mb-3">
                    <label for=""> Date From:
                    <input type="date" class="form-control" id="" value="" name="datefrom" required></label>
                     </div>

                    <div class="col-xl-12 mb-3">
                    <label for=""> Date to:
                    <input type="date" class="form-control" id="" value="" name="dateto" required></label>
                     </div>
                     <div class=" col-xl-6 mb-3">
                     <button class="btn btn-success btn-block" name="submit" type="submit">Generate Report</button>
                     </div>

                     </div>
                        
                     
                   </form>
                    
                </div>
            </div>
        </div>
    </div>

    <!-- REPORT BY SPECIALIZATION MEMBER -->
    <div class="modal fade" id="memreportbyspecialization">
        <div class="modal-dialog" role="document">
            <div class="modal-content  modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">Report By Donation Specialization </h6>
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                   <form action="memtransreportbyspecialization.php" method="post">
                    <div class="form_row">
                        
                    <div class="col-xl-12 mb-3">
                    <label for=""> Date From:
                    <input type="date" class="form-control" id="" value="" name="datefrom" required></label>
                     </div>

                    <div class="col-xl-12 mb-3">
                    <label for=""> Date to:
                    <input type="date" class="form-control" id="" value="" name="dateto" required></label>
                     </div>
                     <div class="col-xl-12 mb-3">
                    <select name="specialization" id="" class="form-control select2" required>
                        <option selected disabledvalue="">Specialization
                                                <option>
                                                    <optgroup label="🩺 Clinical (Core Medical) Specialties">

                                                    <optgroup label="🧠 Internal Medicine & Subspecialties">
                                                        <option>Internal Medicine</option>
                                                        <option>Cardiology</option>
                                                        <option>Gastroenterology</option>
                                                        <option>Nephrology</option>
                                                        <option>Endocrinology</option>
                                                        <option>Pulmonology (Respiratory Medicine)</option>
                                                        <option>Rheumatology</option>
                                                        <option>Infectious Diseases</option>
                                                        <option>Geriatrics</option>
                                                    </optgroup>

                                                    <optgroup label="🔪 Surgery & Surgical Subspecialties">
                                                        <option>General Surgery</option>
                                                        <option>Orthopaedic Surgery</option>
                                                        <option>Neurosurgery</option>
                                                        <option>Cardiothoracic Surgery</option>
                                                        <option>Plastic & Reconstructive Surgery</option>
                                                        <option>Paediatric Surgery</option>
                                                        <option>Urology</option>
                                                        <option>Vascular Surgery</option>
                                                        <option>Oral & Maxillofacial Surgery</option>
                                                    </optgroup>

                                                    <optgroup label="👶 Paediatrics & Child Health">
                                                        <option>General Paediatrics</option>
                                                        <option>Neonatology</option>
                                                        <option>Paediatric Cardiology</option>
                                                        <option>Paediatric Neurology</option>
                                                        <option>Paediatric Endocrinology</option>
                                                        <option>Paediatric Nephrology</option>
                                                    </optgroup>

                                                    <optgroup label="🤰 Obstetrics & Gynaecology">
                                                        <option>Obstetrics</option>
                                                        <option>Gynaecology</option>
                                                        <option>Reproductive Endocrinology & Infertility</option>
                                                        <option>Gynaecological Oncology</option>
                                                        <option>Maternal-Fetal Medicine</option>
                                                    </optgroup>

                                                    <optgroup label="🧑‍⚕️ Family Medicine">
                                                        <option>Family Medicine (General Practice specialization)</option>
                                                    </optgroup>

                                                    </optgroup>

                                                    <optgroup label="🧪 Laboratory Medicine (Diagnostics)">
                                                        <option>Chemical Pathology</option>
                                                        <option>Haematology</option>
                                                        <option>Medical Microbiology</option>
                                                        <option>Histopathology</option>
                                                    </optgroup>

                                                    <optgroup label="🧬 Clinical Support Specialties">
                                                        <option>Radiology</option>
                                                        <option>Radiation Oncology</option>
                                                        <option>Anaesthesia</option>
                                                        <option>Emergency Medicine</option>
                                                        <option>Dermatology</option>
                                                        <option>Psychiatry</option>
                                                        <option>Ophthalmology</option>
                                                        <option>Otorhinolaryngology (ENT)</option>
                                                        <option>Dental & Maxillofacial Specialties</option>
                                                    <optgroup>

                             <optgroup label="🦷 Dentistry Specialties">
                             <option>Oral & Maxillofacial Surgery</option>
                     <option>Orthodontics</option>
                                                        <option>Periodontics</option>
                                                        <option>Prosthodontics</option>
                                                        <option>Paediatric Dentistry</option>
                                                        <option>Preventive Dentistry</option>
                                                        <option>Restorative Dentistry</option>
                                                    </optgroup>

                                                    <optgroup label="🌍 Public Health & Community Medicine">
                                                        <option>Community Medicine</option>
                                                        <option>Public Health</option>
                                                        <option>Epidemiology</option>
                                                        <option>Health Management / Health Policy</option>
                                                    </optgroup>

                                                    <optgroup label="🧑‍🔬 Academic & Research Fields">
                                                        <option>Medical Education</option>
                                                        <option>Clinical Research</option>
                                                        <option>Biomedical Research</option>
                                                        <option>Pharmacology</option>
                                                    </optgroup>

                                                    <optgroup label="💊 Other Emerging / Less Common Specialties">
                                                        <option>Sports Medicine</option>
                                                        <option>Palliative Medicine</option>
                                                        <option>Occupational Medicine</option>
                                                        <option>Aviation Medicine</option>
                                                        <option>Forensic Medicine</option>
                                                    </optgroup>
                    </select>
                     </div>
                     <div class=" col-xl-6 mb-3">
                     <button class="btn btn-success btn-block" name="submit" type="submit">Generate Report</button>
                     </div>

                     </div>
                        
                     
                   </form>
                    
                </div>
            </div>
        </div>
    </div>
    <!-- End Select2 modal -->
<?php
include_once("../config/auth.php");
 ?>
				 
						<!-- [ Header ] start -->
				<nav class="navbar header-navbar pcoded-header">
					<div class="navbar-wrapper">
						<div class="navbar-logo">
							<a href="../app/">
								<img class="img-fluid" style="margin-left:15px;height:28px;width:auto;" src="../files/assets/images/logo.png" alt="DIKA" />
							</a>
							<a class="mobile-menu" id="mobile-collapse" href="#!">
								<i class="feather icon-menu icon-toggle-right"></i>
							</a>
							<a class="mobile-options waves-effect waves-light">
								<i class="feather icon-more-horizontal"></i>
							</a>
						</div>
						<div class="navbar-container container-fluid">
							<ul class="nav-left">
								<li class="header-search">
									<div class="main-search morphsearch-search">
										<div class="input-group">
											<span class="input-group-text search-close">
												<i class="feather icon-x input-group-text"></i>
											</span>
											<input type="text" class="form-control" placeholder="Enter Keyword">
											<span class="input-group-text search-btn">
												<i class="feather icon-search input-group-text"></i>
											</span>
										</div>
									</div>
								</li>
								<li>
									<a href="#!" onclick="javascript:toggleFullScreen()" class="waves-effect waves-light">
										<i class="full-screen feather icon-maximize"></i>
									</a>
								</li>
							</ul>
							<ul class="nav-right">
								 
								 
                           <li class="user-profile header-notification">

									<div class="dropdown-primary dropdown">
										<div class="dropdown-toggle" data-bs-toggle="dropdown">
											<img src="<?php echo e($logo); ?>" class="img-radius" alt="User-Profile-Image">
											<span><?php echo e($nama); ?></span>
											<i class="feather icon-chevron-down"></i>
										</div>
										<ul class="show-notification profile-notification dropdown-menu" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
											<li>
												<a href="profil-usaha"> <i class="feather icon-briefcase"></i> Profil Usaha </a>
											</li>
											  <li>
												 <a href="ganti-password"> <i class="feather icon-lock"></i> Ganti Password </a>
											</li>
											<li>
												<a href="logout">
													<i class="feather icon-log-out"></i> Logout

												</a>
											</li>
										</ul>
									</div>
								</li>
							</ul>
						</div>
					</div>
				</nav>
				<!-- [ Header ] end -->
			 
	  

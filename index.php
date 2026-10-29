<?php 
session_start();
include_once("config/configuration.php");
include_once("config/auth.php");
if(isset($_POST["login"])){
	$user=$_POST["username"];
	$pass=$_POST["password"];
	$stmt = $pdo->prepare("SELECT
    `tb_user`.*
    , `tb_mitra`.`kode`
    , `tb_mitra`.`logo`
    , `tb_mitra`.`alamat`
	 , `tb_mitra`.`hp`
	  , `tb_mitra`.`email`
    , `tb_mitra`.`deskripsi`
    , `tb_mitra`.`latitude`
    , `tb_mitra`.`longitude`
    , `tb_mitra`.`id` AS id_mitra
FROM
    `pato_db`.`tb_user`
    INNER JOIN `pato_db`.`tb_mitra` 
        ON (`tb_user`.`username` = `tb_mitra`.`username`) WHERE tb_user.status=0 and (tb_mitra.status=0 or tb_user.akses=0) and tb_user.username=?");
	$stmt->execute([$user]);
	$data = $stmt->fetch();

	if($data && verify_password($pass, $data["password"], $perlu_rehash)){
		if($perlu_rehash){
			rehash_password($pdo, $data["id"], $pass);
		}
		session_regenerate_id(true);
		$_SESSION["id"]=$data["id"];
		$_SESSION["user"]=$data["username"];
		$_SESSION["id_mitra"]=$data["id_mitra"];
		$_SESSION["nama"]=$data["nama"];
		$_SESSION["alamat"]=$data["alamat"];
		$_SESSION["hp"]=$data["hp"];
		$_SESSION["email"]=$data["email"];
		$_SESSION["logo"]=$data["foto"];
		$_SESSION["pass"]=$data["password"];
		$_SESSION["akses"]=$data["akses"];
		$_SESSION["deskripsi"]=$data["deskripsi"];
		$_SESSION["kode"]=$data["kode"];
		$_SESSION["latitude"]=$data["latitude"];
		$_SESSION["longitude"]=$data["longitude"];
		echo "<div class='alert alert-success icons-alert alert-dismissible'>
					  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>&times;</button>
						Sukses!!".$data['nama']."
					  </div>";
		header("Location:app/");
	}else{
		echo "<center><div class='alert alert-danger icons-alert alert-dismissible'>
					   <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'>&times;</button>
						<b>User atau Password Anda Salah!  </b>
					  </div><center>";		
	}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title><?php echo $app_name; ?> | LOGIN</title>
    <!-- HTML5 Shim and Respond.js IE10 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 10]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- Meta -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="description" content="Aplikasi monitoring dan pemantauan transaksi toko" />
      <meta name="keywords" content="pos, kasir, poin of sales" />
      <meta name="author" content="colorlib" />
      <!-- Favicon icon -->

      <link rel="icon" href="files/assets/images/favicon.ico" type="image/x-icon">
      <!-- Google font-->     
      <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet"><link href="https://fonts.googleapis.com/css?family=Quicksand:500,700" rel="stylesheet">
      <!-- Required Fremwork -->
      <link rel="stylesheet" type="text/css" href="files/bower_components/bootstrap/css/bootstrap.min.css">
      <!-- waves.css -->
      <link rel="stylesheet" href="files/assets/pages/waves/css/waves.min.css" type="text/css" media="all"><!-- feather icon --> <link rel="stylesheet" type="text/css" href="files/assets/icon/feather/css/feather.css">
      <!-- themify-icons line icon -->
      <link rel="stylesheet" type="text/css" href="files/assets/icon/themify-icons/themify-icons.css">
      <!-- ico font -->
      <link rel="stylesheet" type="text/css" href="files/assets/icon/icofont/css/icofont.css">
      <!-- Font Awesome -->
      <link rel="stylesheet" type="text/css" href="files/assets/icon/font-awesome/css/font-awesome.min.css">
      <!-- Style.css -->
      <link rel="stylesheet" type="text/css" href="files/assets/css/style.css"><link rel="stylesheet" type="text/css" href="files/assets/css/pages.css">
  </head>

  <body themebg-pattern="theme1">
  <!-- Pre-loader start -->
  <div class="theme-loader">
      <div class="loader-track">
          <div class="preloader-wrapper">
              <div class="spinner-layer spinner-blue">
                  <div class="circle-clipper left">
                      <div class="circle"></div>
                  </div>
                  <div class="gap-patch">
                      <div class="circle"></div>
                  </div>
                  <div class="circle-clipper right">
                      <div class="circle"></div>
                  </div>
              </div>
              <div class="spinner-layer spinner-red">
                  <div class="circle-clipper left">
                      <div class="circle"></div>
                  </div>
                  <div class="gap-patch">
                      <div class="circle"></div>
                  </div>
                  <div class="circle-clipper right">
                      <div class="circle"></div>
                  </div>
              </div>
            
              <div class="spinner-layer spinner-yellow">
                  <div class="circle-clipper left">
                      <div class="circle"></div>
                  </div>
                  <div class="gap-patch">
                      <div class="circle"></div>
                  </div>
                  <div class="circle-clipper right">
                      <div class="circle"></div>
                  </div>
              </div>
            
              <div class="spinner-layer spinner-green">
                  <div class="circle-clipper left">
                      <div class="circle"></div>
                  </div>
                  <div class="gap-patch">
                      <div class="circle"></div>
                  </div>
                  <div class="circle-clipper right">
                      <div class="circle"></div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <!-- Pre-loader end -->
    <section class="login-block">
        <!-- Container-fluid starts -->
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <!-- Authentication card start -->
                    <form class="md-float-material form-material"  action="" method="post">
                        <div class="text-center">
                            <img src="logo.png" alt="logo.png" style="width:100px;">
                        </div>
                        <div class="auth-box card">
                            <div class="card-block">
                                <div class="row m-b-20">
                                    <div class="col-md-12">
                                        <h3 class="text-center txt-primary">Sign In</h3>
                                    </div>
                                </div>
                                
                                <p class="text-muted text-center p-b-5">Sign in with your regular account</p>
                                <div class="form-group form-primary">
                                    <input type="text" name="username" class="form-control" required="">
                                    <span class="form-bar"></span>
                                    <label class="form-label float-label">Username</label>
                                </div>
                                <div class="form-group form-primary">
                                    <input type="password" name="password" class="form-control" required="">
                                    <span class="form-bar"></span>
                                    <label class="form-label float-label">Password</label>
                                </div>
                                
                                <div class="row m-t-30">
                                    <div class="col-md-12">
                                        <div class="d-grid">
                                           
											 <input type="submit" name="login" class="btn btn-primary btn-md waves-effect text-center m-b-20" value="Sign In" />
                                        </div>
                                    </div>
                                </div>
                               
                            </div>
                        </div>
                    </form>
                        <!-- end of form -->
                    </div>
                    <!-- Authentication card end -->
                </div>
                <!-- end of col-sm-12 -->
            </div>
            <!-- end of row -->
        </div>
        <!-- end of container-fluid -->
    </section>
    <!-- Warning Section Starts -->
    <!-- Older IE warning message -->
    <!--[if lt IE 10]>
<div class="ie-warning">
    <h1>Warning!!</h1>
    <p>You are using an outdated version of Internet Explorer, please upgrade <br/>to any of the following web browsers to access this website.</p>
    <div class="iew-container">
        <ul class="iew-download">
            <li>
                <a href="http://www.google.com/chrome/">
                    <img src="files/assets/images/browser/chrome.png" alt="Chrome">
                    <div>Chrome</div>
                </a>
            </li>
            <li>
                <a href="https://www.mozilla.org/en-US/firefox/new/">
                    <img src="files/assets/images/browser/firefox.png" alt="Firefox">
                    <div>Firefox</div>
                </a>
            </li>
            <li>
                <a href="http://www.opera.com">
                    <img src="files/assets/images/browser/opera.png" alt="Opera">
                    <div>Opera</div>
                </a>
            </li>
            <li>
                <a href="https://www.apple.com/safari/">
                    <img src="files/assets/images/browser/safari.png" alt="Safari">
                    <div>Safari</div>
                </a>
            </li>
            <li>
                <a href="http://windows.microsoft.com/en-us/internet-explorer/download-ie">
                    <img src="files/assets/images/browser/ie.png" alt="">
                    <div>IE (9 & above)</div>
                </a>
            </li>
        </ul>
    </div>
    <p>Sorry for the inconvenience!</p>
</div>
<![endif]-->
<!-- Warning Section Ends -->
<!-- Required Jquery -->
<script type="text/javascript" src="files/bower_components/jquery/js/jquery.min.js"></script>
<script type="text/javascript" src="files/bower_components/jquery-ui/js/jquery-ui.min.js"></script>
<script type="text/javascript" src="files/bower_components/popper.js/js/popper.min.js"></script>
<script type="text/javascript" src="files/bower_components/bootstrap/js/bootstrap.min.js"></script>
<!-- waves js -->
<script src="files/assets/pages/waves/js/waves.min.js"></script>
<!-- jquery slimscroll js -->
<script type="text/javascript" src="files/bower_components/jquery-slimscroll/js/jquery.slimscroll.js"></script>
<!-- modernizr js -->
<script type="text/javascript" src="files/bower_components/modernizr/js/modernizr.js"></script>
<script type="text/javascript" src="files/bower_components/modernizr/js/css-scrollbars.js"></script>
<script type="text/javascript" src="files/assets/js/common-pages.js"></script>
<script src="files/assets/js/tampil-password.js?v=2"></script>
</body>

</html>

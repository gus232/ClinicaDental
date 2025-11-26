<?php error_reporting(0);?>
<style>
.current-user .username {
    font-weight: 600;
    font-size: 15px;
    color: #333;
    padding: 5px 10px;
    background: linear-gradient(135deg, #f5f7fa 0%, #e3e7ed 100%);
    border-radius: 8px;
    display: inline-block;
    margin-left: 8px;
}
.current-user img {
    border-radius: 50%;
    width: 40px;
    height: 40px;
    border: 2px solid #00a8b3;
}
</style>
<header class="navbar navbar-default navbar-static-top">
					<!-- start: NAVBAR HEADER -->
					<div class="navbar-header">
						<a href="#" class="sidebar-mobile-toggler pull-left hidden-md hidden-lg" class="btn btn-navbar sidebar-toggle" data-toggle-class="app-slide-off" data-toggle-target="#app" data-toggle-click-outside="#sidebar">
							<i class="ti-align-justify"></i>
						</a>
						<a class="navbar-brand" href="#">
							<h2 style="padding-top:20%; color:#000 ">HMS</h2>
						</a>
						<a href="#" class="sidebar-toggler pull-right visible-md visible-lg" data-toggle-class="app-sidebar-closed" data-toggle-target="#app">
							<i class="ti-align-justify"></i>
						</a>
						<a class="pull-right menu-toggler visible-xs-block" id="menu-toggler" data-toggle="collapse" href=".navbar-collapse">
							<span class="sr-only">Toggle navigation</span>
							<i class="ti-view-grid"></i>
						</a>
					</div>
					<!-- end: NAVBAR HEADER -->
					<!-- start: NAVBAR COLLAPSE -->
					<div class="navbar-collapse collapse">
						<ul class="nav navbar-right">
							<!-- start: MESSAGES DROPDOWN -->
								<li  style="padding-top:2% ">
								<h2>Clinica Dental Muelitas</h2>
							</li>
						
						
							<li class="dropdown current-user">
								<a href class="dropdown-toggle" data-toggle="dropdown">
									<img src="assets/images/images.jpg" > <span class="username">
									<?php 
									$query = mysqli_query($con, "SELECT full_name FROM users WHERE id='".$_SESSION['id']."'");
									if($row = mysqli_fetch_array($query)) {
										echo htmlspecialchars($row['full_name']);
									} else {
										echo "Admin";
									}
									?>
									<i class="ti-angle-down"></i></i></span>
								</a>
								<ul class="dropdown-menu dropdown-dark">
									<li>
										<a href="edit-profile.php">
											<i class="fa fa-user"></i> Mi Perfil
										</a>
									</li>
									<li>
										<a href="../change-password.php">
											<i class="fa fa-lock"></i> Cambiar Contraseña
										</a>
									</li>
									<li>
										<a href="logout.php">
											<i class="fa fa-sign-out"></i> Cerrar Sesión
										</a>
									</li>
								</ul>
							</li>
							<!-- end: USER OPTIONS DROPDOWN -->
						</ul>
						<!-- start: MENU TOGGLER FOR MOBILE DEVICES -->
						<div class="close-handle visible-xs-block menu-toggler" data-toggle="collapse" href=".navbar-collapse">
							<div class="arrow-left"></div>
							<div class="arrow-right"></div>
						</div>
						<!-- end: MENU TOGGLER FOR MOBILE DEVICES -->
					</div>
				
					
					<!-- end: NAVBAR COLLAPSE -->
				</header>

<!-- Session Timeout Handler -->
<script src="../assets/js/session-timeout-handler.js"></script>
<script>
<?php
// Cargar configuraciones de sesión
require_once(__DIR__ . '/../../include/SessionManager.php');
$sessionSettings = SessionManager::getSettings($con);
?>
// Inicializar manejador de timeout de sesión
if (typeof initSessionTimeout === 'function') {
    var sessionTimeout = <?php echo $sessionSettings['timeout_seconds']; ?>;
    var warningTime = <?php echo $sessionSettings['warning_seconds']; ?>;
    initSessionTimeout(sessionTimeout, warningTime);
}
</script>

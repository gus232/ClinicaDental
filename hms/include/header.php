<?php error_reporting(0);?>
<style>
/* Mejoras visuales para el header - FORZAR VISIBILIDAD */
.navbar-default {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    border: none !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1) !important;
    min-height: 70px !important;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    z-index: 1000 !important;
    width: 100% !important;
    visibility: visible !important;
    opacity: 1 !important;
}

header.navbar {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

/* Asegurar que el header siempre sea visible incluso con sidebar cerrado */
.app-sidebar-closed .navbar-default,
.app-sidebar-closed .navbar-header,
.app-sidebar-closed .navbar-brand,
.app-sidebar-closed .navbar-brand h2,
.app-sidebar-closed .navbar-collapse {
    visibility: visible !important;
    opacity: 1 !important;
    display: flex !important;
}

.navbar-brand {
    display: flex !important;
    align-items: center !important;
    height: 70px !important;
    visibility: visible !important;
    opacity: 1 !important;
    padding: 15px 20px !important;
}

.navbar-brand h2 {
    color: #FFFFFF !important;
    font-weight: 700 !important;
    font-size: 22px !important;
    margin: 0 !important;
    padding: 0 !important;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3) !important;
    letter-spacing: 0.5px !important;
    display: flex !important;
    align-items: center !important;
    white-space: nowrap !important;
    visibility: visible !important;
    opacity: 1 !important;
    line-height: 1.2 !important;
}

.navbar-brand h2:before {
    content: "\f0f8" !important;
    font-family: FontAwesome !important;
    margin-right: 12px !important;
    font-size: 28px !important;
    color: #FFFFFF !important;
}

.navbar-header {
    display: flex !important;
    align-items: center !important;
    min-height: 70px !important;
    visibility: visible !important;
    opacity: 1 !important;
    background: transparent !important;
}

/* Ocultar el botón de toggle del header */
.sidebar-toggler {
    display: none !important;
}

.navbar-collapse {
    min-height: 70px !important;
    display: flex !important;
    align-items: center !important;
    visibility: visible !important;
    opacity: 1 !important;
    background: transparent !important;
}

.navbar-collapse .nav {
    margin: 0 !important;
    margin-left: auto !important;
}

.navbar-collapse .navbar-right {
    float: right !important;
    margin-left: auto !important;
}

.navbar-collapse h2 {
    color: #FFFFFF !important;
    font-weight: 600 !important;
    font-size: 24px !important;
    margin: 0 !important;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3) !important;
    display: flex !important;
    align-items: center !important;
}

.navbar-collapse h2:before {
    content: "\f0f8" !important;
    font-family: FontAwesome !important;
    margin-right: 10px !important;
    font-size: 26px !important;
    color: #FFFFFF !important;
}

.current-user {
    display: flex !important;
    align-items: center !important;
    height: 70px !important;
    margin: 0 !important;
    margin-left: auto !important;
}

.current-user > a {
    display: flex !important;
    align-items: center !important;
    padding: 10px 15px !important;
    height: 100% !important;
}

.current-user .username {
    font-weight: 600 !important;
    font-size: 15px !important;
    color: #FFFFFF !important;
    padding: 8px 16px !important;
    background: rgba(255,255,255,0.25) !important;
    border-radius: 25px !important;
    display: inline-block !important;
    margin-left: 8px !important;
    backdrop-filter: blur(10px) !important;
    transition: all 0.3s ease !important;
}

.current-user .username:hover {
    background: rgba(255,255,255,0.35) !important;
}

.current-user img {
    border-radius: 50% !important;
    width: 45px !important;
    height: 45px !important;
    border: 3px solid white !important;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2) !important;
    transition: all 0.3s ease !important;
    vertical-align: middle !important;
}

.current-user img:hover {
    transform: scale(1.1) !important;
}

.current-user .ti-angle-down {
    color: #FFFFFF !important;
}

.sidebar-toggler i,
.sidebar-mobile-toggler i,
.menu-toggler i {
    color: #FFFFFF !important;
    font-size: 20px !important;
}

.dropdown-menu {
    border-radius: 10px !important;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
    border: none !important;
    margin-top: 10px !important;
}

.dropdown-menu li a {
    padding: 12px 20px !important;
    transition: all 0.3s ease !important;
}

.dropdown-menu li a:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
}

.dropdown-menu li a i {
    margin-right: 8px !important;
    width: 20px !important;
}

/* Sidebar styles - asegurar visibilidad */
.app-sidebar {
    background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%) !important;
}

.sidebar-menu li a {
    color: #ecf0f1 !important;
}

.sidebar-menu li a:hover {
    background: rgba(255,255,255,0.1) !important;
}

.menu-section-title {
    color: #95a5a6 !important;
}
</style>
<header class="navbar navbar-default navbar-static-top">
					<!-- start: NAVBAR HEADER -->
					<div class="navbar-header">
						<a href="#" class="sidebar-mobile-toggler pull-left hidden-md hidden-lg" class="btn btn-navbar sidebar-toggle" data-toggle-class="app-slide-off" data-toggle-target="#app" data-toggle-click-outside="#sidebar">
							<i class="ti-align-justify"></i>
						</a>
						<a class="navbar-brand" href="#">
							<h2>Clínica Dental Muelitas</h2>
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
							<!-- start: USER OPTIONS DROPDOWN -->
							<li class="dropdown current-user">
								<a href class="dropdown-toggle" data-toggle="dropdown">
									<img src="assets/images/images.jpg"> <span class="username">


									<?php $query=mysqli_query($con,"select full_name from users where id='".$_SESSION['id']."'");
while($row=mysqli_fetch_array($query))
{
	echo $row['full_name'];
}
									?> <i class="ti-angle-down"></i></i></span>
								</a>
								<ul class="dropdown-menu dropdown-dark">
									<li>
										<a href="edit-profile.php">
											<i class="fa fa-user"></i> Mi Perfil
										</a>
									</li>

									<li>
										<a href="change-password.php">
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
<script src="assets/js/session-timeout-handler.js"></script>
<script>
<?php
// Cargar configuraciones de sesión
require_once(__DIR__ . '/../include/SessionManager.php');
$sessionSettings = SessionManager::getSettings($con);
?>
// Inicializar manejador de timeout de sesión
if (typeof initSessionTimeout === 'function') {
    var sessionTimeout = <?php echo $sessionSettings['timeout_seconds']; ?>;
    var warningTime = <?php echo $sessionSettings['warning_seconds']; ?>;
    initSessionTimeout(sessionTimeout, warningTime);
}
</script>

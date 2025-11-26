<?php
/**
 * ============================================================================
 * FUNCIONES DE VERIFICACIÓN DE ACCESO ADMINISTRATIVO
 * ============================================================================
 */

/**
 * Verificar si existe sesión activa y timeout para ADMINS
 */
function check_login()
{
	// Verificar que exista sesión
	if(strlen($_SESSION['login'])==0)
	{
		$host = $_SERVER['HTTP_HOST'];
		$uri  = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
		$extra="./index.php";
		$_SESSION["login"]="";
		header("Location: http://$host$uri/$extra");
		exit();
	}

	// Verificar timeout de sesión
	global $con;
	if (isset($con)) {
		require_once(dirname(__FILE__) . '/../../include/SessionManager.php');

		$sessionManager = new SessionManager($con);

		// Si hay un POST activo, actualizar actividad PRIMERO
		// Esto evita que un formulario expire la sesión justo antes de procesarse
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$sessionManager->updateLastActivity();
		}

		$result = $sessionManager->checkSessionTimeout();

		if ($result['expired']) {
			// Sesión expirada
			$reason = $result['reason'];
			$sessionManager->destroySession($reason);

			// Redirigir a login con mensaje de timeout
			$host = $_SERVER['HTTP_HOST'];
			$uri  = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
			$extra = "./index.php?timeout=1&reason=" . $reason;
			header("Location: http://$host$uri/$extra");
			exit();
		}

		// Sesión válida, actualizar última actividad para GET requests
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			$sessionManager->updateLastActivity();
		}
	}
}

/**
 * Verificar si el usuario actual tiene un rol administrativo
 *
 * Roles administrativos permitidos:
 * - admin_tecnico (Administrador Técnico)
 * - admin_operativo (Administrador Operativo)
 * - oficial_seguridad_informacion (OSI)
 *
 * @return bool true si tiene rol admin, false si no
 */
if (!function_exists('isAdminRole')) {
	function isAdminRole()
	{
		// Verificar que exista sesión
		if (!isset($_SESSION['id'])) {
			return false;
		}

		// Nota: rbac-functions.php ya se incluye automáticamente en config.php
		// por lo tanto, hasRole() y hasPermission() ya están disponibles

		// Verificar si tiene alguno de los 3 roles administrativos
		$admin_roles = ['admin_tecnico', 'admin_operativo', 'oficial_seguridad_informacion'];

		foreach ($admin_roles as $role) {
			if (hasRole($role)) {
				return true;
			}
		}

		return false;
	}
}

/**
 * Verificar acceso administrativo (combina check_login + isAdminRole)
 * Usar esta función en páginas que requieren acceso administrativo
 */
function check_admin_access()
{
	// Primero verificar que exista sesión
	check_login();

	// Luego verificar que sea rol administrativo
	if (!isAdminRole()) {
		// Si no es admin, redirigir al dashboard apropiado según su rol
		$host = $_SERVER['HTTP_HOST'];
		$uri  = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');

		// Redirigir a la raíz del proyecto
		header("Location: http://$host/hospital/hms/");
		exit();
	}
}
?>
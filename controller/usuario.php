<?php 

require_once 'model/usuario.php';

class usuarioController{
	public $page_title;
	public $view;

	public function __construct() {
		$this->view = 'login';
		$this->page_title = '';
		$this->usuarioObj = new Usuario();
	}

	/* Mostrar formulario de login */
	public function login(){
		// Si ya hay sesión activa, redirigir al catálogo
		if($this->verificarSesion()){
			header('Location: index.php?controller=phone&action=list');
			exit();
		}
		
		$this->page_title = 'Iniciar Sesión';
		$this->view = 'login';
		return [];
	}

	/* Procesar el login */
	public function autenticar(){
		$this->view = 'login';
		$this->page_title = 'Iniciar Sesión';
		
		if($_SERVER['REQUEST_METHOD'] === 'POST'){
			$correo = $_POST['correo'] ?? '';
			$contrasena = $_POST['contrasena'] ?? '';
			
			$resultado = $this->usuarioObj->iniciarSesion($correo, $contrasena);
			
			if($resultado['exito']){
				// Crear sesión
				$this->crearSesion($resultado['usuario']);
				
				// Redirigir según el rol
				if($resultado['usuario']['rol'] === 'admin'){
					header('Location: index.php?controller=phone&action=list');
				} else {
					header('Location: index.php?controller=phone&action=catalogo');
				}
				exit();
			}
			
			return ['error' => $resultado['mensaje']];
		}
		
		return [];
	}

	/* Mostrar formulario de registro */
	public function registro(){
		$this->page_title = 'Crear Cuenta Nueva';
		$this->view = 'registro';
		return [];
	}

	/* Procesar el registro */
	public function guardarRegistro(){
		$this->view = 'registro';
		$this->page_title = 'Crear Cuenta Nueva';
		
		if($_SERVER['REQUEST_METHOD'] === 'POST'){
			$datos = [
				'nombre' => $_POST['nombre'] ?? '',
				'correo' => $_POST['correo'] ?? '',
				'contrasena' => $_POST['contrasena'] ?? '',
				'telefono' => $_POST['telefono'] ?? '',
				'rol' => 'usuario' // Por defecto siempre usuario
			];
			
			// Validar que las contraseñas coincidan
			if(isset($_POST['confirmar_contrasena']) && $_POST['contrasena'] !== $_POST['confirmar_contrasena']){
				return ['error' => 'Las contraseñas no coinciden'];
			}
			
			$resultado = $this->usuarioObj->registrar($datos);
			
			if($resultado['exito']){
				return ['exito' => true, 'mensaje' => $resultado['mensaje']];
			}
			
			return ['error' => $resultado['mensaje']];
		}
		
		return [];
	}

	/* Login para administradors*/
	public function loginAdmin(){
		$this->page_title = 'Acceso Administrador';
		$this->view = 'login_admin';
		return [];
	}

	/* Cerrar sesión*/
	public function cerrarSesion(){
		// Iniciar sesión si no está iniciada
		if(session_status() === PHP_SESSION_NONE){
			session_start();
		}
		
		// Limpiar todas las variables de sesión
		$_SESSION = array();
		
		// Destruir la cookie de sesión de PHP
		if(isset($_COOKIE[session_name()])){
			setcookie(session_name(), '', time() - 3600, '/');
		}
		
		// Destruir la sesión PHP
		session_destroy();
		
		// Destruir las cookies personalizadas
		setcookie('usuario_id', '', time() - 3600, '/', '', false, true);
		setcookie('usuario_nombre', '', time() - 3600, '/', '', false, false);
		setcookie('usuario_rol', '', time() - 3600, '/', '', false, true);
		setcookie('sesion_activa', '', time() - 3600, '/', '', false, false);
		
		// Redirigir al login con parámetro para limpiar almacenamiento
		header('Location: index.php?controller=usuario&action=login&sesion=cerrada');
		exit();
	}

	/* Listar todos los usuarios (solo admin) */
	public function listar(){
		if(!$this->verificarAdmin()){
			header('Location: index.php?controller=usuario&action=login');
			exit();
		}
		
		$this->page_title = 'Gestión de Usuarios';
		$this->view = 'listar_usuarios';
		return $this->usuarioObj->obtenerUsuarios();
	}

	/* Editar usuario (solo admin) */
	public function editar($id = null){
		if(!$this->verificarAdmin()){
			header('Location: index.php?controller=usuario&action=login');
			exit();
		}
		
		$this->page_title = 'Editar Usuario';
		$this->view = 'editar_usuario';
		
		if(isset($_GET["id"])) $id = $_GET["id"];
		return $this->usuarioObj->obtenerUsuarioPorId($id);
	}

	/* Guardar cambios de usuario */
	public function guardar(){
		if(!$this->verificarAdmin()){
			header('Location: index.php?controller=usuario&action=login');
			exit();
		}
		
		$this->view = 'editar_usuario';
		$this->page_title = 'Editar Usuario';
		
		if($_SERVER['REQUEST_METHOD'] === 'POST'){
			$datos = [
				'id' => $_POST['id'],
				'nombre' => $_POST['nombre'],
				'correo' => $_POST['correo'],
				'telefono' => $_POST['telefono'],
				'direccion' => $_POST['direccion'] ?? '',
				'rol' => $_POST['rol'],
				'activo' => isset($_POST['activo']) ? 1 : 0
			];
			
			$resultado = $this->usuarioObj->actualizar($datos);
			
			if($resultado['exito']){
				$_GET["respuesta"] = 'exito';
			} else {
				$_GET["respuesta"] = 'error';
				$_GET["mensaje"] = $resultado['mensaje'];
			}
			
			return $this->usuarioObj->obtenerUsuarioPorId($datos['id']);
		}
		
		return [];
	}

	/* Confirmar eliminación */
	public function confirmarEliminar(){
		if(!$this->verificarAdmin()){
			header('Location: index.php?controller=usuario&action=login');
			exit();
		}
		
		$this->page_title = 'Eliminar Usuario';
		$this->view = 'confirmar_eliminar_usuario';
		return $this->usuarioObj->obtenerUsuarioPorId($_GET["id"]);
	}

	/* Eliminar usuario */
	public function eliminar(){
		if(!$this->verificarAdmin()){
			header('Location: index.php?controller=usuario&action=login');
			exit();
		}
		
		$this->page_title = 'Gestión de Usuarios';
		$this->view = 'eliminar_usuario';
		
		if($_SERVER['REQUEST_METHOD'] === 'POST'){
			$resultado = $this->usuarioObj->eliminar($_POST["id"]);
			return $resultado;
		}
		
		return ['exito' => false];
	}

	/* Mi perfil (usuario logueado) */
	public function perfil(){
		if(!$this->verificarSesion()){
			header('Location: index.php?controller=usuario&action=login');
			exit();
		}
		
		$this->page_title = 'Mi Perfil';
		$this->view = 'perfil_usuario';
		
		$usuarioId = $_COOKIE['usuario_id'] ?? null;
		$usuario = $this->usuarioObj->obtenerUsuarioPorId($usuarioId);
		$estadisticas = $this->usuarioObj->obtenerEstadisticas($usuarioId);
		
		return [
			'usuario' => $usuario,
			'estadisticas' => $estadisticas
		];
	}

	/* ==========================================
	   MÉTODOS AUXILIARES
	   ========================================== */

	/* Crear sesión del usuario */
	private function crearSesion($usuario){
		// Iniciar sesión PHP
		if(session_status() === PHP_SESSION_NONE){
			session_start();
		}
		
		$_SESSION['usuario_id'] = $usuario['id'];
		$_SESSION['usuario_nombre'] = $usuario['nombre'];
		$_SESSION['usuario_correo'] = $usuario['correo'];
		$_SESSION['usuario_rol'] = $usuario['rol'];
		
		// Crear cookies seguras (duración: 7 días)
		$expiracion = time() + (86400 * 7);
		
		// Cookie HttpOnly para el ID (más segura)
		setcookie('usuario_id', $usuario['id'], $expiracion, '/', '', false, true);
		
		// Cookie para el nombre (puede ser leída por JavaScript para mostrar en UI)
		setcookie('usuario_nombre', $usuario['nombre'], $expiracion, '/', '', false, false);
		
		// Cookie HttpOnly para el rol
		setcookie('usuario_rol', $usuario['rol'], $expiracion, '/', '', false, true);
		
		// Cookie de preferencias (SameSite=Lax para CSRF protection)
		setcookie('sesion_activa', '1', $expiracion, '/', '', false, false);
	}

	/* Verificar si hay sesión activa */
	private function verificarSesion(){
		if(session_status() === PHP_SESSION_NONE){
			session_start();
		}
		
		// Verificar cookie o sesión
		$sesionPHP = isset($_SESSION['usuario_id']);
		$sesionCookie = isset($_COOKIE['usuario_id']) && isset($_COOKIE['sesion_activa']);
		
		return $sesionPHP || $sesionCookie;
	}

	/* Verificar si el usuario es administrador */
	private function verificarAdmin(){
		if(!$this->verificarSesion()){
			return false;
		}
		
		$rol = $_SESSION['usuario_rol'] ?? $_COOKIE['usuario_rol'] ?? '';
		return $rol === 'admin';
	}

}

?>
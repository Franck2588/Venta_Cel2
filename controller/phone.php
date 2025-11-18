<?php 

require_once 'model/phone.php';

class phoneController{
	public $page_title;
	public $view;

	public function __construct() {
		$this->view = 'list_phone';
		$this->page_title = '';
		$this->phoneObj = new Phone();
	}

	/* Verificar sesión activa */
	private function verificarSesion(){
		if(session_status() === PHP_SESSION_NONE){
			session_start();
		}
		
		$sesionPHP = isset($_SESSION['usuario_id']);
		$sesionCookie = isset($_COOKIE['usuario_id']) && isset($_COOKIE['sesion_activa']);
		
		return $sesionPHP || $sesionCookie;
	}

	/* Verificar si el usuario es administrador */
	private function esAdmin(){
		if(!$this->verificarSesion()){
			return false;
		}
		
		$rol = $_SESSION['usuario_rol'] ?? $_COOKIE['usuario_rol'] ?? '';
		return $rol === 'admin';
	}

	/* Listar productos (vista de administrador) */
	public function list(){
		if(!$this->esAdmin()){
			header('Location: index.php?controller=phone&action=catalogo');
			exit();
		}
		
		$this->page_title = 'Gestión de Productos';
		$this->view = 'list_phone';
		return $this->phoneObj->getPhones();
	}

	/* Catálogo para usuarios (con filtros) */
	public function catalogo(){
		if(!$this->verificarSesion()){
			header('Location: index.php?controller=usuario&action=login');
			exit();
		}
		
		$this->page_title = 'Catálogo de Celulares';
		$this->view = 'catalogo_usuario';
		
		// Obtener filtros
		$marca = $_GET['marca'] ?? null;
		$orden = $_GET['orden'] ?? null;
		$busqueda = $_GET['busqueda'] ?? null;
		
		// Obtener productos con filtros
		$productos = $this->phoneObj->obtenerConFiltros($marca, $orden, $busqueda);
		
		// Obtener todas las marcas para el filtro
		$marcas = $this->phoneObj->obtenerMarcas();
		
		return [
			'productos' => $productos,
			'marcas' => $marcas,
			'filtro_actual' => [
				'marca' => $marca,
				'orden' => $orden,
				'busqueda' => $busqueda
			]
		];
	}

	/* Ver detalle de un producto */
	public function detalle(){
		if(!$this->verificarSesion()){
			header('Location: index.php?controller=usuario&action=login');
			exit();
		}
		
		$this->page_title = 'Detalle del Producto';
		$this->view = 'detalle_producto';
		
		$id = $_GET['id'] ?? null;
		return $this->phoneObj->getPhoneById($id);
	}

	/* Editar celular  */
	public function edit($id = null){
		if(!$this->esAdmin()){
			header('Location: index.php?controller=phone&action=catalogo');
			exit();
		}
		
		$this->page_title = 'Editar Celular';
		$this->view = 'edit_phone';
		
		if(isset($_GET["id"])) $id = $_GET["id"];
		return $this->phoneObj->getPhoneById($id);
	}

	/* Guardar celular  */
	public function save(){
		if(!$this->esAdmin()){
			header('Location: index.php?controller=phone&action=catalogo');
			exit();
		}
		
		$this->view = 'edit_phone';
		$this->page_title = 'Editar Celular';
		$id = $this->phoneObj->save($_POST);
		$result = $this->phoneObj->getPhoneById($id);
		$_GET["response"] = true;
		return $result;
	}

	/* Confirmar eliminación (solo admin) */
	public function confirmDelete(){
		if(!$this->esAdmin()){
			header('Location: index.php?controller=phone&action=catalogo');
			exit();
		}
		
		$this->page_title = 'Eliminar Celular';
		$this->view = 'confirm_delete_phone';
		return $this->phoneObj->getPhoneById($_GET["id"]);
	}

	/* Eliminar celular (solo admin) */
	public function delete(){
		if(!$this->esAdmin()){
			header('Location: index.php?controller=phone&action=catalogo');
			exit();
		}
		
		$this->page_title = 'Catálogo de Celulares';
		$this->view = 'delete_phone';
		return $this->phoneObj->deletePhoneById($_POST["id"]);
	}

	/* Confirmar venta (solo admin) */
	public function confirmSell(){
		if(!$this->esAdmin()){
			header('Location: index.php?controller=phone&action=catalogo');
			exit();
		}
		
		$this->page_title = 'Vender Celular';
		$this->view = 'confirm_sell_phone';
		return $this->phoneObj->getPhoneById($_GET["id"]);
	}

	/* Realizar venta (solo admin) */
	public function sell(){
		if(!$this->esAdmin()){
			header('Location: index.php?controller=phone&action=catalogo');
			exit();
		}
		
		$this->page_title = 'Catálogo de Celulares';
		$this->view = 'sell_phone';
		$cantidad = isset($_POST["cantidad"]) ? $_POST["cantidad"] : 1;
		return $this->phoneObj->sellPhone($_POST["id"], $cantidad);
	}

}

?>
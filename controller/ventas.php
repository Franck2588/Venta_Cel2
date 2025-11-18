<?php 

require_once 'model/venta.php';

class ventasController{
	public $page_title;
	public $view;

	public function __construct() {
		$this->view = 'dashboard_ventas';
		$this->page_title = '';
		$this->ventaObj = new Venta();
	}

	/* Verificar sesión de administrador */
	private function verificarAdmin(){
		if(session_status() === PHP_SESSION_NONE){
			session_start();
		}
		
		$esAdmin = ($_SESSION['usuario_rol'] ?? $_COOKIE['usuario_rol'] ?? '') === 'admin';
		
		if(!$esAdmin){
			header('Location: index.php?controller=usuario&action=login');
			exit();
		}
		
		return true;
	}

	/* Dashboard principal de ventas */
	public function dashboard(){
		$this->verificarAdmin();
		
		$this->page_title = 'Dashboard de Ventas';
		$this->view = 'dashboard_ventas';
		
		// Obtener estadísticas generales
		$estadisticas = $this->ventaObj->obtenerEstadisticas();
		
		// Obtener todas las ventas
		$ventas = $this->ventaObj->obtenerTodasLasVentas();
		
		// Obtener productos más vendidos
		$productosMasVendidos = $this->ventaObj->obtenerProductosMasVendidos(5);
		
		return [
			'estadisticas' => $estadisticas,
			'ventas' => $ventas,
			'productos_mas_vendidos' => $productosMasVendidos
		];
	}

	/* Listar todas las ventas */
	public function listar(){
		$this->verificarAdmin();
		
		$this->page_title = 'Historial de Ventas';
		$this->view = 'listar_ventas';
		
		return $this->ventaObj->obtenerTodasLasVentas();
	}

	/* Ver detalle de una venta específica */
	public function detalle(){
		$this->verificarAdmin();
		
		$this->page_title = 'Detalle de Venta';
		$this->view = 'detalle_venta';
		
		$ventaId = $_GET['id'] ?? null;
		
		if(!$ventaId){
			header('Location: index.php?controller=ventas&action=listar');
			exit();
		}
		
		// Obtener venta principal
		$ventas = $this->ventaObj->obtenerTodasLasVentas();
		$venta = null;
		
		foreach($ventas as $v){
			if($v['id'] == $ventaId){
				$venta = $v;
				break;
			}
		}
		
		if(!$venta){
			header('Location: index.php?controller=ventas&action=listar');
			exit();
		}
		
		// Obtener detalles de productos
		$detalles = $this->ventaObj->obtenerDetallesVenta($ventaId);
		
		return [
			'venta' => $venta,
			'detalles' => $detalles
		];
	}

}

?>
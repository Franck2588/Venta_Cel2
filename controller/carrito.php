<?php 

require_once 'model/phone.php';
require_once 'model/venta.php';

class carritoController{
	public $page_title;
	public $view;

	public function __construct() {
		$this->view = 'carrito';
		$this->page_title = '';
		$this->phoneObj = new Phone();
		$this->ventaObj = new Venta();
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

	/* Mostrar el carrito */
	public function ver(){
		if(!$this->verificarSesion()){
			header('Location: index.php?controller=usuario&action=login');
			exit();
		}
		
		$this->page_title = 'Mi Carrito de Compras';
		$this->view = 'carrito';
		return [];
	}

	/* Procesar la compra del carrito */
	public function procesarCompra(){
		if(!$this->verificarSesion()){
			header('Location: index.php?controller=usuario&action=login');
			exit();
		}
		
		$this->page_title = 'Procesando Compra';
		$this->view = 'procesar_compra';
		
		// Los datos del carrito vienen por POST desde JavaScript
		if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['carrito_data'])){
			$carritoData = json_decode($_POST['carrito_data'], true);
			
			if(!$carritoData || empty($carritoData)){
				return ['exito' => false, 'mensaje' => 'El carrito está vacío'];
			}
			
			// Obtener usuario ID
			$usuarioId = $_SESSION['usuario_id'] ?? $_COOKIE['usuario_id'] ?? null;
			
			if(!$usuarioId){
				return ['exito' => false, 'mensaje' => 'Usuario no identificado'];
			}
			
			// Validar stock y calcular total
			$productosValidados = [];
			$totalGeneral = 0;
			$cantidadTotalProductos = 0;
			
			foreach($carritoData as $item){
				$producto = $this->phoneObj->getPhoneById($item['id']);
				
				if(!$producto){
					return ['exito' => false, 'mensaje' => 'Producto no encontrado: ' . $item['modelo']];
				}
				
				if($producto['stock'] < $item['cantidad']){
					return ['exito' => false, 'mensaje' => 'Stock insuficiente para: ' . $producto['modelo'] . '. Disponible: ' . $producto['stock']];
				}
				
				$subtotal = $producto['precio'] * $item['cantidad'];
				$totalGeneral += $subtotal;
				$cantidadTotalProductos += $item['cantidad'];
				
				$productosValidados[] = [
					'id' => $producto['id'],
					'modelo' => $producto['modelo'],
					'marca' => $producto['marca'],
					'cantidad' => $item['cantidad'],
					'precio_unitario' => $producto['precio'],
					'subtotal' => $subtotal
				];
			}
			
			// Registrar la venta
			$resultado = $this->ventaObj->registrarVenta($usuarioId, $totalGeneral, $cantidadTotalProductos, $productosValidados);
			
			if($resultado['exito']){
				// Actualizar stock de productos
				foreach($productosValidados as $prod){
					$productoActual = $this->phoneObj->getPhoneById($prod['id']);
					$nuevoStock = $productoActual['stock'] - $prod['cantidad'];
					
					// Actualizar el stock
					$this->phoneObj->actualizarStock($prod['id'], $nuevoStock);
				}
				
				return [
					'exito' => true,
					'mensaje' => '¡Compra realizada exitosamente!',
					'venta_id' => $resultado['venta_id'],
					'total' => $totalGeneral,
					'productos' => $productosValidados
				];
			}
			
			return $resultado;
		}
		
		return ['exito' => false, 'mensaje' => 'Datos de compra no válidos'];
	}

	/* Ver historial de compras del usuario */
	public function misCompras(){
		if(!$this->verificarSesion()){
			header('Location: index.php?controller=usuario&action=login');
			exit();
		}
		
		$this->page_title = 'Mis Compras';
		$this->view = 'mis_compras';
		
		$usuarioId = $_SESSION['usuario_id'] ?? $_COOKIE['usuario_id'] ?? null;
		
		if($usuarioId){
			return $this->ventaObj->obtenerComprasPorUsuario($usuarioId);
		}
		
		return [];
	}

}

?>
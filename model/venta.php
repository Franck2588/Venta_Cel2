<?php 

class Venta {

	private $tablaVentas = 'ventas';
	private $tablaDetalles = 'detalle_ventas';
	private $conexion;

	public function __construct() {
		
	}

	/* Método para obtener la conexión */
	public function obtenerConexion(){
		$dbObj = new Db();
		$this->conexion = $dbObj->conection;
	}

	/* Registrar una venta completa */
	public function registrarVenta($usuarioId, $total, $cantidadProductos, $productosArray){
		$this->obtenerConexion();
		
		try {
			// Iniciar transacción
			$this->conexion->beginTransaction();
			
			// Insertar la venta principal
			$sql = "INSERT INTO ".$this->tablaVentas." (usuario_id, total, cantidad_productos, estado) 
					VALUES (?, ?, ?, 'completada')";
			$stmt = $this->conexion->prepare($sql);
			$stmt->execute([$usuarioId, $total, $cantidadProductos]);
			
			$ventaId = $this->conexion->lastInsertId();
			
			// Insertar los detalles de la venta
			$sqlDetalle = "INSERT INTO ".$this->tablaDetalles." (venta_id, producto_id, cantidad, precio_unitario, subtotal, modelo, marca) 
						   VALUES (?, ?, ?, ?, ?, ?, ?)";
			$stmtDetalle = $this->conexion->prepare($sqlDetalle);
			
			foreach($productosArray as $producto){
				$stmtDetalle->execute([
					$ventaId,
					$producto['id'],
					$producto['cantidad'],
					$producto['precio_unitario'],
					$producto['subtotal'],
					$producto['modelo'],
					$producto['marca']
				]);
			}
			
			// Confirmar transacción
			$this->conexion->commit();
			
			return [
				'exito' => true,
				'mensaje' => 'Venta registrada exitosamente',
				'venta_id' => $ventaId
			];
			
		} catch (Exception $e) {
			// Revertir transacción en caso de error
			$this->conexion->rollBack();
			return [
				'exito' => false,
				'mensaje' => 'Error al registrar la venta: ' . $e->getMessage()
			];
		}
	}

	/* Obtener todas las ventas */
	public function obtenerTodasLasVentas(){
		$this->obtenerConexion();
		
		$sql = "SELECT v.*, u.nombre as nombre_usuario, u.correo as correo_usuario
				FROM ".$this->tablaVentas." v
				INNER JOIN usuarios u ON v.usuario_id = u.id
				ORDER BY v.fecha_venta DESC";
		
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute();
		
		return $stmt->fetchAll();
	}

	/* Obtener compras de un usuario específico */
	public function obtenerComprasPorUsuario($usuarioId){
		$this->obtenerConexion();
		
		$sql = "SELECT v.*, 
				(SELECT GROUP_CONCAT(CONCAT(dv.marca, ' ', dv.modelo, ' (x', dv.cantidad, ')') SEPARATOR ', ')
				 FROM ".$this->tablaDetalles." dv 
				 WHERE dv.venta_id = v.id) as productos
				FROM ".$this->tablaVentas." v
				WHERE v.usuario_id = ?
				ORDER BY v.fecha_venta DESC";
		
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute([$usuarioId]);
		
		return $stmt->fetchAll();
	}

	/* Obtener detalles de una venta */
	public function obtenerDetallesVenta($ventaId){
		$this->obtenerConexion();
		
		$sql = "SELECT dv.*, p.imagen
				FROM ".$this->tablaDetalles." dv
				LEFT JOIN phone p ON dv.producto_id = p.id
				WHERE dv.venta_id = ?";
		
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute([$ventaId]);
		
		return $stmt->fetchAll();
	}

	/* Obtener estadísticas de ventas */
	public function obtenerEstadisticas(){
		$this->obtenerConexion();
		
		$sql = "SELECT 
					COUNT(*) as total_ventas,
					SUM(total) as total_vendido,
					SUM(cantidad_productos) as productos_vendidos,
					AVG(total) as ticket_promedio
				FROM ".$this->tablaVentas."
				WHERE estado = 'completada'";
		
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute();
		
		return $stmt->fetch();
	}

	/* Obtener ventas por rango de fechas */
	public function obtenerVentasPorFecha($fechaInicio, $fechaFin){
		$this->obtenerConexion();
		
		$sql = "SELECT DATE(fecha_venta) as fecha, 
					   COUNT(*) as cantidad_ventas,
					   SUM(total) as total_dia
				FROM ".$this->tablaVentas."
				WHERE estado = 'completada'
				AND DATE(fecha_venta) BETWEEN ? AND ?
				GROUP BY DATE(fecha_venta)
				ORDER BY fecha DESC";
		
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute([$fechaInicio, $fechaFin]);
		
		return $stmt->fetchAll();
	}

	/* Obtener productos más vendidos */
	public function obtenerProductosMasVendidos($limite = 10){
		$this->obtenerConexion();
		
		// Validar y convertir límite a entero
		$limite = (int)$limite;
		
		$sql = "SELECT 
					dv.producto_id,
					dv.marca,
					dv.modelo,
					SUM(dv.cantidad) as total_vendido,
					SUM(dv.subtotal) as ingresos_generados,
					p.imagen
				FROM ".$this->tablaDetalles." dv
				INNER JOIN ventas v ON dv.venta_id = v.id
				LEFT JOIN phone p ON dv.producto_id = p.id
				WHERE v.estado = 'completada'
				GROUP BY dv.producto_id, dv.marca, dv.modelo, p.imagen
				ORDER BY total_vendido DESC
				LIMIT ".$limite;
		
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute();
		
		return $stmt->fetchAll();
	}

}

?>
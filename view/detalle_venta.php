<?php
$venta = $dataToView["data"]["venta"] ?? [];
$detalles = $dataToView["data"]["detalles"] ?? [];
?>

<div class="row mb-3">
	<div class="col-md-12">
		<a href="index.php?controller=ventas&action=listar" class="btn btn-outline-secondary">
			<i class="bi bi-arrow-left"></i> Volver al Listado de Ventas
		</a>
		<a href="index.php?controller=ventas&action=dashboard" class="btn btn-outline-info">
			<i class="bi bi-graph-up"></i> Dashboard
		</a>
	</div>
</div>

<?php if($venta): ?>
<div class="row">
	<!-- Información de la Venta -->
	<div class="col-md-4">
		<div class="card shadow mb-3">
			<div class="card-header bg-primary text-white">
				<h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Información de la Venta</h5>
			</div>
			<div class="card-body">
				<div class="mb-3 text-center">
					<h2 class="text-primary">#<?php echo str_pad($venta['id'], 6, '0', STR_PAD_LEFT); ?></h2>
					<?php if($venta['estado'] === 'completada'): ?>
						<span class="badge bg-success fs-6"><i class="bi bi-check-circle"></i> Completada</span>
					<?php elseif($venta['estado'] === 'pendiente'): ?>
						<span class="badge bg-warning fs-6"><i class="bi bi-hourglass-split"></i> Pendiente</span>
					<?php else: ?>
						<span class="badge bg-danger fs-6"><i class="bi bi-x-circle"></i> Cancelada</span>
					<?php endif; ?>
				</div>
				
				<hr>
				
				<h6 class="text-muted mb-3">Información del Cliente</h6>
				<p class="mb-2">
					<strong>Nombre:</strong><br>
					<?php echo htmlspecialchars($venta['nombre_usuario']); ?>
				</p>
				<p class="mb-2">
					<strong>Correo:</strong><br>
					<small><?php echo htmlspecialchars($venta['correo_usuario']); ?></small>
				</p>
				
				<hr>
				
				<h6 class="text-muted mb-3">Detalles de la Transacción</h6>
				<p class="mb-2">
					<strong>Fecha:</strong><br>
					<?php echo date('d/m/Y', strtotime($venta['fecha_venta'])); ?>
				</p>
				<p class="mb-2">
					<strong>Hora:</strong><br>
					<?php echo date('H:i:s', strtotime($venta['fecha_venta'])); ?>
				</p>
				<p class="mb-2">
					<strong>Cantidad de Productos:</strong><br>
					<span class="badge bg-info"><?php echo $venta['cantidad_productos']; ?> unidades</span>
				</p>
				
				<hr>
				
				<div class="text-center">
					<p class="text-muted mb-1">Total de la Venta</p>
					<h2 class="text-success mb-0">$<?php echo number_format($venta['total'], 2); ?></h2>
				</div>
			</div>
		</div>
		
		<!-- Acciones Rápidas -->
		<div class="card shadow">
			<div class="card-header">
				<h6 class="mb-0"><i class="bi bi-lightning"></i> Acciones Rápidas</h6>
			</div>
			<div class="card-body">
				<div class="d-grid gap-2">
					<button class="btn btn-outline-primary btn-sm" onclick="imprimirVenta()">
						<i class="bi bi-printer"></i> Imprimir Factura
					</button>
					<button class="btn btn-outline-success btn-sm" onclick="descargarPDF()">
						<i class="bi bi-file-earmark-pdf"></i> Descargar PDF
					</button>
					<button class="btn btn-outline-info btn-sm" onclick="enviarPorCorreo()">
						<i class="bi bi-envelope"></i> Enviar por Correo
					</button>
				</div>
			</div>
		</div>
	</div>
	
	<!-- Detalles de Productos -->
	<div class="col-md-8">
		<div class="card shadow">
			<div class="card-header bg-success text-white">
				<h5 class="mb-0"><i class="bi bi-box-seam"></i> Productos Vendidos</h5>
			</div>
			<div class="card-body">
				<?php if(count($detalles) > 0): ?>
					<?php foreach($detalles as $detalle): ?>
					<div class="card mb-3 border">
						<div class="card-body">
							<div class="row align-items-center">
								<div class="col-md-2">
									<?php if($detalle['imagen']): ?>
										<img src="uploads/<?php echo $detalle['imagen']; ?>" 
											 class="img-fluid rounded" 
											 alt="<?php echo $detalle['modelo']; ?>">
									<?php else: ?>
										<div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" 
											 style="height: 80px;">
											<small>Sin imagen</small>
										</div>
									<?php endif; ?>
								</div>
								<div class="col-md-10">
									<div class="row">
										<div class="col-md-6">
											<h5 class="mb-1"><?php echo $detalle['marca'].' '.$detalle['modelo']; ?></h5>
											<p class="text-muted mb-2">
												<strong>Precio Unitario:</strong> 
												$<?php echo number_format($detalle['precio_unitario'], 2); ?>
											</p>
										</div>
										<div class="col-md-3 text-center">
											<p class="text-muted mb-1">Cantidad</p>
											<h4 class="mb-0">
												<span class="badge bg-info"><?php echo $detalle['cantidad']; ?></span>
											</h4>
										</div>
										<div class="col-md-3 text-end">
											<p class="text-muted mb-1">Subtotal</p>
											<h4 class="text-success mb-0">
												$<?php echo number_format($detalle['subtotal'], 2); ?>
											</h4>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php endforeach; ?>
					
					<!-- Resumen Total -->
					<div class="card bg-light mt-3">
						<div class="card-body">
							<div class="row">
								<div class="col-md-8 text-end">
									<h5 class="mb-0">TOTAL DE LA VENTA:</h5>
								</div>
								<div class="col-md-4 text-end">
									<h3 class="text-success mb-0">
										$<?php echo number_format($venta['total'], 2); ?>
									</h3>
								</div>
							</div>
						</div>
					</div>
					
				<?php else: ?>
					<div class="alert alert-warning">
						No se encontraron detalles de productos para esta venta.
					</div>
				<?php endif; ?>
			</div>
		</div>
		
		<!-- Información Adicional -->
		<div class="card shadow mt-3">
			<div class="card-header">
				<h6 class="mb-0"><i class="bi bi-info-circle"></i> Información Adicional</h6>
			</div>
			<div class="card-body">
				<div class="row">
					<div class="col-md-6">
						<p class="mb-2">
							<strong>ID de Transacción:</strong><br>
							<code><?php echo str_pad($venta['id'], 10, '0', STR_PAD_LEFT); ?></code>
						</p>
						<p class="mb-2">
							<strong>Método de Pago:</strong><br>
							<?php echo $venta['metodo_pago'] ?? 'No especificado'; ?>
						</p>
					</div>
					<div class="col-md-6">
						<p class="mb-2">
							<strong>Estado de la Orden:</strong><br>
							<?php echo ucfirst($venta['estado']); ?>
						</p>
						<p class="mb-2">
							<strong>Timestamp:</strong><br>
							<small class="text-muted"><?php echo $venta['fecha_venta']; ?></small>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php else: ?>
<div class="alert alert-danger">
	<h5 class="alert-heading"><i class="bi bi-x-circle"></i> Venta no encontrada</h5>
	<p>No se pudo encontrar la información de esta venta.</p>
	<hr>
	<a href="index.php?controller=ventas&action=listar" class="btn btn-primary">
		Volver al Listado
	</a>
</div>
<?php endif; ?>

<script>
// Guardar datos de la venta en sessionStorage
const ventaData = <?php echo json_encode($venta); ?>;
const detallesData = <?php echo json_encode($detalles); ?>;

sessionStorage.setItem('venta_actual', JSON.stringify({
	venta: ventaData,
	detalles: detallesData
}));

// Funciones de acciones
function imprimirVenta(){
	window.print();
}

function descargarPDF(){
	alert('Función de descarga PDF en desarrollo.\nPróximamente podrás descargar la factura en PDF.');
}

function enviarPorCorreo(){
	const correo = '<?php echo $venta["correo_usuario"] ?? ""; ?>';
	alert('Función de envío por correo en desarrollo.\nSe enviará a: ' + correo);
}
</script>

<style>
@media print {
	.btn, nav, header, .card-header {
		display: none !important;
	}
	
	.card {
		border: 1px solid #000 !important;
		box-shadow: none !important;
	}
}
</style>
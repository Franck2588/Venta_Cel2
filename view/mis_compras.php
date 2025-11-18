<div class="row mb-3">
	<div class="col-md-12">
		<a href="index.php?controller=phone&action=catalogo" class="btn btn-outline-secondary">
			<i class="bi bi-arrow-left"></i> Volver al Catálogo
		</a>
	</div>
</div>

<div class="row">
	<div class="col-md-12">
		<?php if(count($dataToView["data"]) > 0): ?>
			<div class="card">
				<div class="card-header bg-info text-white">
					<h5 class="mb-0"><i class="bi bi-bag-check"></i> Mi Historial de Compras</h5>
				</div>
				<div class="card-body">
					<?php foreach($dataToView["data"] as $compra): ?>
					<div class="card mb-3 border-left-info">
						<div class="card-body">
							<div class="row">
								<div class="col-md-8">
									<h6 class="card-subtitle mb-2 text-muted">
										Pedido #<?php echo str_pad($compra['id'], 6, '0', STR_PAD_LEFT); ?>
										<span class="badge bg-<?php echo $compra['estado'] === 'completada' ? 'success' : 'warning'; ?> ms-2">
											<?php if($compra['estado'] === 'completada'): ?>
												<i class="bi bi-check-circle"></i>
											<?php else: ?>
												<i class="bi bi-hourglass-split"></i>
											<?php endif; ?>
											<?php echo ucfirst($compra['estado']); ?>
										</span>
									</h6>
									<p class="card-text mb-2">
										<strong>Productos:</strong> <?php echo $compra['productos']; ?>
									</p>
									<p class="card-text mb-2">
										<small class="text-muted">
											<i class="bi bi-calendar-event"></i> 
											<?php echo date('d/m/Y H:i', strtotime($compra['fecha_venta'])); ?>
										</small>
									</p>
								</div>
								<div class="col-md-4 text-end">
									<p class="mb-1">
										<small class="text-muted">Cantidad de productos:</small><br>
										<span class="badge bg-info"><?php echo $compra['cantidad_productos']; ?> unidades</span>
									</p>
									<p class="mb-0">
										<small class="text-muted">Total pagado:</small><br>
										<strong class="text-success fs-4">$<?php echo number_format($compra['total'], 2); ?></strong>
									</p>
								</div>
							</div>
							<hr class="my-2">
							<div class="text-end">
								<button class="btn btn-sm btn-outline-primary" onclick="verDetalleCompra(<?php echo $compra['id']; ?>)">
									<i class="bi bi-eye"></i> Ver Detalles
								</button>
							</div>
						</div>
					</div>
					<?php endforeach; ?>
					
					<!-- Resumen Total -->
					<div class="card bg-light mt-4">
						<div class="card-body">
							<div class="row text-center">
								<div class="col-md-4">
									<h3 class="text-primary"><?php echo count($dataToView["data"]); ?></h3>
									<p class="mb-0 text-muted">Total de Compras</p>
								</div>
								<div class="col-md-4">
									<h3 class="text-info">
										<?php 
										$totalProductos = array_sum(array_column($dataToView["data"], 'cantidad_productos'));
										echo $totalProductos; 
										?>
									</h3>
									<p class="mb-0 text-muted">Productos Comprados</p>
								</div>
								<div class="col-md-4">
									<h3 class="text-success">
										$<?php 
										$totalGastado = array_sum(array_column($dataToView["data"], 'total'));
										echo number_format($totalGastado, 2); 
										?>
									</h3>
									<p class="mb-0 text-muted">Total Gastado</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
		<?php else: ?>
			<div class="card">
				<div class="card-body text-center py-5">
					<i class="bi bi-cart-x" style="font-size: 5rem; color: #ddd;"></i>
					<h5 class="text-muted mt-3">Aún no has realizado compras</h5>
					<p class="text-muted">Explora nuestro catálogo y encuentra los mejores celulares</p>
					<a href="index.php?controller=phone&action=catalogo" class="btn btn-primary">
						<i class="bi bi-shop"></i> Ver Catálogo de Productos
					</a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>

<style>
.card-left-info {
	border-left: 4px solid #0dcaf0;
}
</style>

<script>
function verDetalleCompra(ventaId){
	// Aquí podrías implementar un modal o redirigir a una página de detalles
	alert('Función de detalle para venta #' + ventaId + '\nEn desarrollo...');
	// window.location.href = 'index.php?controller=carrito&action=detalleCompra&id=' + ventaId;
}

// Guardar historial en localStorage para acceso offline
const historialCompras = <?php echo json_encode($dataToView["data"]); ?>;
localStorage.setItem('historial_compras', JSON.stringify(historialCompras));
</script>
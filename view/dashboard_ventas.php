<?php
$estadisticas = $dataToView["data"]["estadisticas"] ?? [];
$ventas = $dataToView["data"]["ventas"] ?? [];
$productosMasVendidos = $dataToView["data"]["productos_mas_vendidos"] ?? [];
?>

<div class="row mb-3">
	<div class="col-md-12">
		<div class="d-flex justify-content-between align-items-center">
			<div>
				<a href="index.php?controller=phone&action=list" class="btn btn-outline-primary">
					← Catálogo de Productos
				</a>
				<a href="index.php?controller=usuario&action=listar" class="btn btn-outline-secondary">
					👥 Gestión de Usuarios
				</a>
			</div>
			<a href="index.php?controller=usuario&action=cerrarSesion" class="btn btn-outline-danger">
				Cerrar Sesión
			</a>
		</div>
		<hr/>
	</div>
</div>

<!-- Tarjetas de Estadísticas Principales -->
<div class="row mb-4">
	<div class="col-md-3">
		<div class="card text-center shadow-sm">
			<div class="card-body">
				<div class="display-4 text-success mb-2"><i class="bi bi-currency-dollar"></i></div>
				<h2 class="text-success">
					$<?php echo number_format($estadisticas['total_vendido'] ?? 0, 2); ?>
				</h2>
				<p class="text-muted mb-0"><strong>TOTAL VENDIDO</strong></p>
				<small class="text-muted">Ingresos totales generados</small>
			</div>
		</div>
	</div>
	
	<div class="col-md-3">
		<div class="card text-center shadow-sm">
			<div class="card-body">
				<div class="display-4 text-primary mb-2"><i class="bi bi-graph-up"></i></div>
				<h2 class="text-primary"><?php echo $estadisticas['total_ventas'] ?? 0; ?></h2>
				<p class="text-muted mb-0"><strong>TOTAL VENTAS</strong></p>
				<small class="text-muted">Transacciones completadas</small>
			</div>
		</div>
	</div>
	
	<div class="col-md-3">
		<div class="card text-center shadow-sm">
			<div class="card-body">
				<div class="display-4 text-info mb-2"><i class="bi bi-box-seam"></i></div>
				<h2 class="text-info"><?php echo $estadisticas['productos_vendidos'] ?? 0; ?></h2>
				<p class="text-muted mb-0"><strong>PRODUCTOS VENDIDOS</strong></p>
				<small class="text-muted">Unidades totales</small>
			</div>
		</div>
	</div>
	
	<div class="col-md-3">
		<div class="card text-center shadow-sm">
			<div class="card-body">
				<div class="display-4 text-warning mb-2"><i class="bi bi-bullseye"></i></div>
				<h2 class="text-warning">
					$<?php echo number_format($estadisticas['ticket_promedio'] ?? 0, 2); ?>
				</h2>
				<p class="text-muted mb-0"><strong>TICKET PROMEDIO</strong></p>
				<small class="text-muted">Por transacción</small>
			</div>
		</div>
	</div>
</div>

<!-- Productos Más Vendidos -->
<div class="row mb-4">
	<div class="col-md-6">
		<div class="card shadow">
			<div class="card-header bg-info text-white">
				<h5 class="mb-0"><i class="bi bi-trophy"></i> Top 5 - Productos Más Vendidos</h5>
			</div>
			<div class="card-body">
				<?php if(count($productosMasVendidos) > 0): ?>
					<div class="list-group list-group-flush">
						<?php foreach($productosMasVendidos as $index => $producto): ?>
						<div class="list-group-item">
							<div class="row align-items-center">
								<div class="col-auto">
									<span class="badge bg-primary fs-5">#<?php echo $index + 1; ?></span>
								</div>
								<div class="col-auto">
									<?php if($producto['imagen']): ?>
										<img src="uploads/<?php echo $producto['imagen']; ?>" style="width: 50px; height: 50px; object-fit: cover;" class="rounded">
									<?php else: ?>
										<div class="bg-secondary" style="width: 50px; height: 50px;"></div>
									<?php endif; ?>
								</div>
								<div class="col">
									<strong><?php echo $producto['marca'].' '.$producto['modelo']; ?></strong><br>
									<small class="text-muted">
										Vendidos: <span class="badge bg-success"><?php echo $producto['total_vendido']; ?></span> |
										Ingresos: <span class="text-success">$<?php echo number_format($producto['ingresos_generados'], 2); ?></span>
									</small>
								</div>
							</div>
						</div>
						<?php endforeach; ?>
					</div>
				<?php else: ?>
					<p class="text-muted text-center py-3">No hay datos de ventas aún</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	
	<!-- Últimas Ventas -->
	<div class="col-md-6">
		<div class="card shadow">
			<div class="card-header bg-success text-white">
				<h5 class="mb-0"><i class="bi bi-clock"></i> Últimas Ventas Registradas</h5>
			</div>
			<div class="card-body" style="max-height: 400px; overflow-y: auto;">
				<?php if(count($ventas) > 0): ?>
					<div class="list-group list-group-flush">
						<?php 
						$ultimasVentas = array_slice($ventas, 0, 10);
						foreach($ultimasVentas as $venta): 
						?>
						<div class="list-group-item">
							<div class="d-flex justify-content-between align-items-center">
								<div>
									<strong>Venta #<?php echo str_pad($venta['id'], 6, '0', STR_PAD_LEFT); ?></strong><br>
									<small class="text-muted">
										Cliente: <?php echo $venta['nombre_usuario']; ?><br>
										<?php echo date('d/m/Y H:i', strtotime($venta['fecha_venta'])); ?>
									</small>
								</div>
								<div class="text-end">
									<strong class="text-success">$<?php echo number_format($venta['total'], 2); ?></strong><br>
									<small class="text-muted"><?php echo $venta['cantidad_productos']; ?> productos</small>
								</div>
							</div>
						</div>
						<?php endforeach; ?>
					</div>
				<?php else: ?>
					<p class="text-muted text-center py-3">No hay ventas registradas</p>
				<?php endif; ?>
			</div>
			<div class="card-footer">
				<a href="index.php?controller=ventas&action=listar" class="btn btn-outline-success btn-sm w-100">
					Ver Todas las Ventas →
				</a>
			</div>
		</div>
	</div>
</div>

<!-- Tabla de Ventas Recientes -->
<div class="row">
	<div class="col-md-12">
		<div class="card shadow">
			<div class="card-header bg-primary text-white">
				<h5 class="mb-0"><i class="bi bi-clipboard-data"></i> Historial Completo de Ventas</h5>
			</div>
			<div class="card-body">
				<?php if(count($ventas) > 0): ?>
					<div class="table-responsive">
						<table class="table table-hover align-middle">
							<thead class="table-light">
								<tr>
									<th>ID Venta</th>
									<th>Cliente</th>
									<th>Correo</th>
									<th class="text-center">Productos</th>
									<th class="text-center">Estado</th>
									<th>Fecha</th>
									<th class="text-end">Total</th>
									<th class="text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach($ventas as $venta): ?>
								<tr>
									<td><strong>#<?php echo str_pad($venta['id'], 6, '0', STR_PAD_LEFT); ?></strong></td>
									<td><?php echo htmlspecialchars($venta['nombre_usuario']); ?></td>
									<td><small><?php echo htmlspecialchars($venta['correo_usuario']); ?></small></td>
									<td class="text-center">
										<span class="badge bg-info"><?php echo $venta['cantidad_productos']; ?></span>
									</td>
									<td class="text-center">
										<span class="badge bg-<?php echo $venta['estado'] === 'completada' ? 'success' : 'warning'; ?>">
											<?php echo ucfirst($venta['estado']); ?>
										</span>
									</td>
									<td><small><?php echo date('d/m/Y H:i', strtotime($venta['fecha_venta'])); ?></small></td>
									<td class="text-end"><strong class="text-success">$<?php echo number_format($venta['total'], 2); ?></strong></td>
									<td class="text-center">
										<a href="index.php?controller=ventas&action=detalle&id=<?php echo $venta['id']; ?>" class="btn btn-sm btn-outline-primary">
											Ver Detalle
										</a>
									</td>
								</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php else: ?>
					<p class="text-muted text-center py-4">No hay ventas registradas en el sistema</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<style>
.card {
	transition: transform 0.2s ease;
}

.card:hover {
	transform: translateY(-5px);
}

.display-4 {
	font-size: 3rem;
}
</style>

<script>
// Guardar estadísticas en sessionStorage
const estadisticas = <?php echo json_encode($estadisticas); ?>;
sessionStorage.setItem('estadisticas_ventas', JSON.stringify(estadisticas));

// Actualizar cada 30 segundos (opcional)
setInterval(function(){
	console.log('Actualizar estadísticas...');
	// location.reload();
}, 30000);
</script>
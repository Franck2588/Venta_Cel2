<div class="row mb-3">
	<div class="col-md-12">
		<div class="d-flex justify-content-between align-items-center">
			<div>
				<a href="index.php?controller=ventas&action=dashboard" class="btn btn-outline-secondary">
					<i class="bi bi-arrow-left"></i> Volver al Dashboard
				</a>
			</div>
			<div>
				<a href="index.php?controller=phone&action=list" class="btn btn-outline-primary">
					<i class="bi bi-box-seam"></i> Productos
				</a>
				<a href="index.php?controller=usuario&action=listar" class="btn btn-outline-info">
					<i class="bi bi-people"></i> Usuarios
				</a>
			</div>
		</div>
		<hr/>
	</div>
</div>

<!-- Resumen General de Ventas -->
<?php 
$totalVentas = count($dataToView["data"]);
$totalIngresos = 0;
$totalProductos = 0;

foreach($dataToView["data"] as $venta){
	if($venta['estado'] === 'completada'){
		$totalIngresos += $venta['total'];
		$totalProductos += $venta['cantidad_productos'];
	}
}
?>

<div class="row mb-4">
	<div class="col-md-4">
		<div class="card text-center shadow-sm">
			<div class="card-body">
				<div class="display-4 text-primary mb-2"><i class="bi bi-graph-up"></i></div>
				<h2 class="text-primary"><?php echo $totalVentas; ?></h2>
				<p class="text-muted mb-0"><strong>Total de Ventas</strong></p>
				<small class="text-muted">Transacciones registradas</small>
			</div>
		</div>
	</div>
	
	<div class="col-md-4">
		<div class="card text-center shadow-sm">
			<div class="card-body">
				<div class="display-4 text-success mb-2"><i class="bi bi-currency-dollar"></i></div>
				<h2 class="text-success">$<?php echo number_format($totalIngresos, 2); ?></h2>
				<p class="text-muted mb-0"><strong>Total Vendido</strong></p>
				<small class="text-muted">Ingresos totales generados</small>
			</div>
		</div>
	</div>
	
	<div class="col-md-4">
		<div class="card text-center shadow-sm">
			<div class="card-body">
				<div class="display-4 text-info mb-2"><i class="bi bi-box-seam"></i></div>
				<h2 class="text-info"><?php echo $totalProductos; ?></h2>
				<p class="text-muted mb-0"><strong>Productos Vendidos</strong></p>
				<small class="text-muted">Unidades totales</small>
			</div>
		</div>
	</div>
</div>

<!-- Tabla de Ventas -->
<div class="row">
	<div class="col-md-12">
		<div class="card shadow">
			<div class="card-header bg-primary text-white">
				<h5 class="mb-0"><i class="bi bi-clipboard-data"></i> Historial Completo de Ventas</h5>
			</div>
			<div class="card-body">
				<?php if(count($dataToView["data"]) > 0): ?>
					<div class="table-responsive">
						<table class="table table-hover align-middle" id="tablaVentas">
							<thead class="table-light">
								<tr>
									<th>ID Venta</th>
									<th>Cliente</th>
									<th>Correo</th>
									<th class="text-center">Productos</th>
									<th class="text-center">Estado</th>
									<th>Fecha y Hora</th>
									<th class="text-end">Total</th>
									<th class="text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach($dataToView["data"] as $venta): ?>
								<tr>
									<td>
										<strong class="text-primary">#<?php echo str_pad($venta['id'], 6, '0', STR_PAD_LEFT); ?></strong>
									</td>
									<td>
										<strong><?php echo htmlspecialchars($venta['nombre_usuario']); ?></strong>
									</td>
									<td>
										<small class="text-muted"><?php echo htmlspecialchars($venta['correo_usuario']); ?></small>
									</td>
									<td class="text-center">
										<span class="badge bg-info fs-6"><?php echo $venta['cantidad_productos']; ?></span>
									</td>
									<td class="text-center">
										<?php if($venta['estado'] === 'completada'): ?>
											<span class="badge bg-success"><i class="bi bi-check-circle"></i> Completada</span>
										<?php elseif($venta['estado'] === 'pendiente'): ?>
											<span class="badge bg-warning"><i class="bi bi-hourglass-split"></i> Pendiente</span>
										<?php else: ?>
											<span class="badge bg-danger"><i class="bi bi-x-circle"></i> Cancelada</span>
										<?php endif; ?>
									</td>
									<td>
										<div>
											<strong><?php echo date('d/m/Y', strtotime($venta['fecha_venta'])); ?></strong>
										</div>
										<small class="text-muted"><?php echo date('H:i:s', strtotime($venta['fecha_venta'])); ?></small>
									</td>
									<td class="text-end">
										<strong class="text-success fs-5">$<?php echo number_format($venta['total'], 2); ?></strong>
									</td>
									<td class="text-center">
										<a href="index.php?controller=ventas&action=detalle&id=<?php echo $venta['id']; ?>" 
										   class="btn btn-sm btn-outline-primary">
											<i class="bi bi-eye"></i> Ver Detalle
										</a>
									</td>
								</tr>
								<?php endforeach; ?>
							</tbody>
							<tfoot class="table-light">
								<tr>
									<th colspan="6" class="text-end">TOTAL GENERAL:</th>
									<th class="text-end text-success">
										<h5 class="mb-0">$<?php echo number_format($totalIngresos, 2); ?></h5>
									</th>
									<th></th>
								</tr>
							</tfoot>
						</table>
					</div>
				<?php else: ?>
					<div class="text-center py-5">
						<div class="mb-3">
							<i class="bi bi-inbox" style="font-size: 5rem; color: #ddd;"></i>
						</div>
						<h5 class="text-muted">No hay ventas registradas</h5>
						<p class="text-muted">Las ventas aparecerán aquí cuando los usuarios realicen compras</p>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<!-- Filtros de búsqueda -->
<div class="row mt-4">
	<div class="col-md-12">
		<div class="card">
			<div class="card-header">
				<h6 class="mb-0"><i class="bi bi-search"></i> Filtrar Ventas</h6>
			</div>
			<div class="card-body">
				<div class="row">
					<div class="col-md-4">
						<label class="form-label">Buscar por Cliente o Correo</label>
						<input type="text" id="buscarVenta" class="form-control" placeholder="Escribe para buscar...">
					</div>
					<div class="col-md-3">
						<label class="form-label">Estado</label>
						<select id="filtroEstado" class="form-control">
							<option value="">Todos</option>
							<option value="completada">Completadas</option>
							<option value="pendiente">Pendientes</option>
							<option value="cancelada">Canceladas</option>
						</select>
					</div>
					<div class="col-md-3">
						<label class="form-label">Fecha</label>
						<input type="date" id="filtroFecha" class="form-control">
					</div>
					<div class="col-md-2 d-flex align-items-end">
						<button class="btn btn-outline-secondary w-100" onclick="limpiarFiltros()">
							Limpiar
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<style>
.table-responsive {
	box-shadow: 0 2px 8px rgba(0,0,0,0.1);
	border-radius: 12px;
	overflow: hidden;
}

.table {
	margin-bottom: 0;
}

.table thead th {
	border-bottom: 2px solid #dee2e6;
	font-weight: 600;
	text-transform: uppercase;
	font-size: 0.85rem;
	letter-spacing: 0.5px;
}

.table tbody tr {
	transition: all 0.2s ease;
}

.table tbody tr:hover {
	background-color: #f8f9fa;
	transform: scale(1.005);
}
</style>

<script>
// Datos de ventas para almacenamiento
const ventasData = <?php echo json_encode($dataToView["data"]); ?>;

// Guardar en sessionStorage
sessionStorage.setItem('ventas_listado', JSON.stringify(ventasData));

// Búsqueda en tiempo real
document.getElementById('buscarVenta')?.addEventListener('input', function(){
	filtrarTabla();
});

document.getElementById('filtroEstado')?.addEventListener('change', function(){
	filtrarTabla();
});

document.getElementById('filtroFecha')?.addEventListener('change', function(){
	filtrarTabla();
});

function filtrarTabla(){
	const busqueda = document.getElementById('buscarVenta').value.toLowerCase();
	const estado = document.getElementById('filtroEstado').value.toLowerCase();
	const fecha = document.getElementById('filtroFecha').value;
	
	const filas = document.querySelectorAll('#tablaVentas tbody tr');
	
	filas.forEach(fila => {
		const textoFila = fila.textContent.toLowerCase();
		const estadoFila = fila.querySelector('.badge').textContent.toLowerCase();
		const fechaFila = fila.cells[5].textContent.trim();
		
		let mostrar = true;
		
		// Filtro de búsqueda
		if(busqueda && !textoFila.includes(busqueda)){
			mostrar = false;
		}
		
		// Filtro de estado
		if(estado && !estadoFila.includes(estado)){
			mostrar = false;
		}
		
		// Filtro de fecha
		if(fecha && !fechaFila.includes(formatearFecha(fecha))){
			mostrar = false;
		}
		
		fila.style.display = mostrar ? '' : 'none';
	});
}

function formatearFecha(fecha){
	const [año, mes, dia] = fecha.split('-');
	return `${dia}/${mes}/${año}`;
}

function limpiarFiltros(){
	document.getElementById('buscarVenta').value = '';
	document.getElementById('filtroEstado').value = '';
	document.getElementById('filtroFecha').value = '';
	filtrarTabla();
}

// Log de estadísticas
console.log('📊 Ventas Totales:', <?php echo $totalVentas; ?>);
console.log('💰 Total Vendido: $', <?php echo $totalIngresos; ?>);
console.log('📦 Productos Vendidos:', <?php echo $totalProductos; ?>);
</script>
<div class="row">
	<div class="col-md-12 text-right mb-3">
		<a href="index.php?controller=phone&action=list" class="btn btn-outline-secondary">
			<i class="bi bi-arrow-left"></i> Volver al Catálogo
		</a>
		<a href="index.php?controller=ventas&action=dashboard" class="btn btn-outline-info">
			<i class="bi bi-graph-up"></i> Dashboard
		</a>
		<a href="index.php?controller=usuario&action=registro" class="btn btn-success">
			<i class="bi bi-person-plus"></i> Agregar Usuario
		</a>
		<hr/>
	</div>

	<div class="col-md-12">
		<?php if(count($dataToView["data"]) > 0): ?>
			<div class="table-responsive">
				<table class="table table-hover align-middle">
					<thead class="table-dark">
						<tr>
							<th>ID</th>
							<th>Nombre</th>
							<th>Correo</th>
							<th>Teléfono</th>
							<th>Rol</th>
							<th>Estado</th>
							<th>Fecha Registro</th>
							<th>Último Acceso</th>
							<th class="text-center">Acciones</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($dataToView["data"] as $usuario): ?>
						<tr>
							<td><strong>#<?php echo $usuario['id']; ?></strong></td>
							<td>
								<div>
									<strong><?php echo htmlspecialchars($usuario['nombre']); ?></strong>
								</div>
							</td>
							<td>
								<small><?php echo htmlspecialchars($usuario['correo']); ?></small>
							</td>
							<td><?php echo htmlspecialchars($usuario['telefono'] ?? 'N/A'); ?></td>
							<td>
								<?php if($usuario['rol'] === 'admin'): ?>
									<span class="badge bg-danger"><i class="bi bi-award"></i> Administrador</span>
								<?php else: ?>
									<span class="badge bg-info"><i class="bi bi-person"></i> Usuario</span>
								<?php endif; ?>
							</td>
							<td>
								<?php if($usuario['activo']): ?>
									<span class="badge bg-success"><i class="bi bi-check-circle"></i> Activo</span>
								<?php else: ?>
									<span class="badge bg-secondary"><i class="bi bi-x-circle"></i> Inactivo</span>
								<?php endif; ?>
							</td>
							<td>
								<small><?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?></small>
							</td>
							<td>
								<small>
									<?php 
									if($usuario['ultimo_acceso']){
										echo date('d/m/Y H:i', strtotime($usuario['ultimo_acceso']));
									} else {
										echo 'Nunca';
									}
									?>
								</small>
							</td>
							<td class="text-center">
								<div class="btn-group btn-group-sm" role="group">
									<a href="index.php?controller=usuario&action=editar&id=<?php echo $usuario['id']; ?>" 
									   class="btn btn-primary" 
									   title="Editar">
										<i class="bi bi-pencil"></i>
									</a>
									<?php if($usuario['id'] != 1): ?>
									<a href="index.php?controller=usuario&action=confirmarEliminar&id=<?php echo $usuario['id']; ?>" 
									   class="btn btn-danger" 
									   title="Eliminar">
										<i class="bi bi-trash"></i>
									</a>
									<?php endif; ?>
								</div>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>

			<!-- Resumen de usuarios -->
			<div class="row mt-4">
				<div class="col-md-3">
					<div class="card text-center">
						<div class="card-body">
							<h3 class="text-primary"><?php echo count($dataToView["data"]); ?></h3>
							<p class="mb-0 small text-muted">Total Usuarios</p>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="card text-center">
						<div class="card-body">
							<h3 class="text-success">
								<?php 
								$activos = array_filter($dataToView["data"], function($u){ return $u['activo'] == 1; });
								echo count($activos); 
								?>
							</h3>
							<p class="mb-0 small text-muted">Usuarios Activos</p>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="card text-center">
						<div class="card-body">
							<h3 class="text-danger">
								<?php 
								$admins = array_filter($dataToView["data"], function($u){ return $u['rol'] == 'admin'; });
								echo count($admins); 
								?>
							</h3>
							<p class="mb-0 small text-muted">Administradores</p>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="card text-center">
						<div class="card-body">
							<h3 class="text-info">
								<?php 
								$usuarios = array_filter($dataToView["data"], function($u){ return $u['rol'] == 'usuario'; });
								echo count($usuarios); 
								?>
							</h3>
							<p class="mb-0 small text-muted">Clientes</p>
						</div>
					</div>
				</div>
			</div>

		<?php else: ?>
			<div class="alert alert-info">
				No hay usuarios registrados en el sistema.
			</div>
		<?php endif; ?>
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
	transform: scale(1.01);
}

.btn-group-sm .btn {
	padding: 0.25rem 0.5rem;
}
</style>

<script>
// Guardar filtros y búsquedas en localStorage
const tablaDatos = <?php echo json_encode($dataToView["data"]); ?>;

// Guardar en localStorage para acceso rápido
localStorage.setItem('usuarios_cache', JSON.stringify({
	datos: tablaDatos,
	timestamp: new Date().toISOString(),
	total: tablaDatos.length
}));

// Funcionalidad de búsqueda en tiempo real (opcional)
function filtrarTabla(texto) {
	const filas = document.querySelectorAll('tbody tr');
	filas.forEach(fila => {
		const contenido = fila.textContent.toLowerCase();
		if(contenido.includes(texto.toLowerCase())) {
			fila.style.display = '';
		} else {
			fila.style.display = 'none';
		}
	});
}
</script>
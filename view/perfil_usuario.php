<?php
$usuario = $dataToView["data"]["usuario"] ?? [];
$estadisticas = $dataToView["data"]["estadisticas"] ?? [];
?>

<div class="row">
	<div class="col-md-4">
		<div class="card shadow">
			<div class="card-body text-center">
				<div class="mb-3">
					<div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px; font-size: 3rem;">
						<i class="bi bi-person-circle"></i>
					</div>
				</div>
				<h4><?php echo htmlspecialchars($usuario['nombre']); ?></h4>
				<p class="text-muted mb-2"><?php echo htmlspecialchars($usuario['correo']); ?></p>
				<p class="mb-0">
					<?php if($usuario['rol'] === 'admin'): ?>
						<span class="badge bg-danger"><i class="bi bi-award"></i> Administrador</span>
					<?php else: ?>
						<span class="badge bg-info"><i class="bi bi-person"></i> Cliente</span>
					<?php endif; ?>
				</p>
			</div>
			<div class="card-footer">
				<small class="text-muted">
					<strong>Miembro desde:</strong><br>
					<?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?>
				</small>
			</div>
		</div>
		
		<?php if($usuario['rol'] === 'usuario'): ?>
		<!-- Estadísticas del Usuario -->
		<div class="card shadow mt-3">
			<div class="card-header bg-info text-white">
				<h6 class="mb-0"><i class="bi bi-graph-up"></i> Mis Estadísticas</h6>
			</div>
			<div class="card-body">
				<div class="row text-center">
					<div class="col-6 mb-3">
						<h3 class="text-primary"><?php echo $estadisticas['total_compras'] ?? 0; ?></h3>
						<small class="text-muted">Compras</small>
					</div>
					<div class="col-6 mb-3">
						<h3 class="text-success">$<?php echo number_format($estadisticas['total_gastado'] ?? 0, 2); ?></h3>
						<small class="text-muted">Gastado</small>
					</div>
				</div>
				<?php if(isset($estadisticas['ultima_compra']) && $estadisticas['ultima_compra']): ?>
				<hr>
				<small class="text-muted">
					<strong>Última compra:</strong><br>
					<?php echo date('d/m/Y H:i', strtotime($estadisticas['ultima_compra'])); ?>
				</small>
				<?php endif; ?>
			</div>
		</div>
		<?php endif; ?>
	</div>
	
	<div class="col-md-8">
		<div class="card shadow">
			<div class="card-header bg-primary text-white">
				<h5 class="mb-0"><i class="bi bi-clipboard-data"></i> Información Personal</h5>
			</div>
			<div class="card-body">
				<table class="table table-borderless">
					<tbody>
						<tr>
							<td width="30%"><strong>Nombre Completo:</strong></td>
							<td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
						</tr>
						<tr>
							<td><strong>Correo Electrónico:</strong></td>
							<td><?php echo htmlspecialchars($usuario['correo']); ?></td>
						</tr>
						<tr>
							<td><strong>Teléfono:</strong></td>
							<td><?php echo htmlspecialchars($usuario['telefono'] ?? 'No registrado'); ?></td>
						</tr>
						<tr>
							<td><strong>Dirección:</strong></td>
							<td><?php echo htmlspecialchars($usuario['direccion'] ?? 'No registrada'); ?></td>
						</tr>
						<tr>
							<td><strong>Tipo de Cuenta:</strong></td>
							<td>
								<?php if($usuario['rol'] === 'admin'): ?>
									<span class="badge bg-danger">Administrador</span>
								<?php else: ?>
									<span class="badge bg-info">Cliente</span>
								<?php endif; ?>
							</td>
						</tr>
						<tr>
							<td><strong>Estado:</strong></td>
							<td>
								<?php if($usuario['activo']): ?>
									<span class="badge bg-success"><i class="bi bi-check-circle"></i> Activa</span>
								<?php else: ?>
									<span class="badge bg-secondary"><i class="bi bi-x-circle"></i> Inactiva</span>
								<?php endif; ?>
							</td>
						</tr>
						<tr>
							<td><strong>Último Acceso:</strong></td>
							<td>
								<?php 
								if($usuario['ultimo_acceso']){
									echo date('d/m/Y H:i', strtotime($usuario['ultimo_acceso']));
								} else {
									echo 'Primer acceso';
								}
								?>
							</td>
						</tr>
					</tbody>
				</table>
				
				<hr>
				
				<div class="d-grid gap-2 d-md-flex justify-content-md-end">
					<button class="btn btn-outline-primary" onclick="alert('Función de editar perfil en desarrollo')">
						<i class="bi bi-pencil"></i> Editar Perfil
					</button>
					<button class="btn btn-outline-secondary" onclick="alert('Función de cambiar contraseña en desarrollo')">
						<i class="bi bi-shield-lock"></i> Cambiar Contraseña
					</button>
				</div>
			</div>
		</div>
		
		<!-- Accesos Rápidos -->
		<div class="card shadow mt-3">
			<div class="card-header">
				<h6 class="mb-0"><i class="bi bi-rocket-takeoff"></i> Accesos Rápidos</h6>
			</div>
			<div class="card-body">
				<div class="row">
					<?php if($usuario['rol'] === 'admin'): ?>
						<div class="col-md-6 mb-2">
							<a href="index.php?controller=ventas&action=dashboard" class="btn btn-outline-success w-100">
								<i class="bi bi-graph-up"></i> Dashboard de Ventas
							</a>
						</div>
						<div class="col-md-6 mb-2">
							<a href="index.php?controller=phone&action=list" class="btn btn-outline-primary w-100">
								<i class="bi bi-box-seam"></i> Gestionar Productos
							</a>
						</div>
						<div class="col-md-6 mb-2">
							<a href="index.php?controller=usuario&action=listar" class="btn btn-outline-info w-100">
								<i class="bi bi-people"></i> Gestionar Usuarios
							</a>
						</div>
						<div class="col-md-6 mb-2">
							<a href="index.php?controller=ventas&action=listar" class="btn btn-outline-warning w-100">
								<i class="bi bi-currency-dollar"></i> Ver Todas las Ventas
							</a>
						</div>
					<?php else: ?>
						<div class="col-md-6 mb-2">
							<a href="index.php?controller=phone&action=catalogo" class="btn btn-outline-primary w-100">
								<i class="bi bi-shop"></i> Ver Catálogo
							</a>
						</div>
						<div class="col-md-6 mb-2">
							<a href="index.php?controller=carrito&action=ver" class="btn btn-outline-success w-100">
								<i class="bi bi-cart3"></i> Mi Carrito
							</a>
						</div>
						<div class="col-md-6 mb-2">
							<a href="index.php?controller=carrito&action=misCompras" class="btn btn-outline-info w-100">
								<i class="bi bi-bag-check"></i> Mis Compras
							</a>
						</div>
						<div class="col-md-6 mb-2">
							<a href="index.php?controller=phone&action=catalogo?orden=desc" class="btn btn-outline-warning w-100">
								<i class="bi bi-star-fill"></i> Productos Destacados
							</a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
// Guardar datos del usuario en sessionStorage
const datosUsuario = <?php echo json_encode($usuario); ?>;
sessionStorage.setItem('perfil_usuario', JSON.stringify(datosUsuario));

// Verificar última actualización
const ultimaActualizacion = new Date().toISOString();
localStorage.setItem('ultima_actualizacion_perfil', ultimaActualizacion);
</script>
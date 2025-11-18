<div class="row justify-content-center">
	<div class="col-md-6">
		<div class="card shadow">
			<div class="card-header bg-danger text-white">
				<h5 class="mb-0">⚠️ Confirmar Eliminación</h5>
			</div>
			<div class="card-body">
				<form action="index.php?controller=usuario&action=eliminar" method="POST">
					<input type="hidden" name="id" value="<?php echo $dataToView["data"]["id"]; ?>" />
					
					<div class="alert alert-warning border-0">
						<strong>¿Estás seguro que deseas eliminar este usuario?</strong><br>
						Esta acción no se puede deshacer.
					</div>

					<div class="card mb-3">
						<div class="card-body">
							<h6 class="card-subtitle mb-2 text-muted">Información del Usuario</h6>
							<ul class="list-unstyled mb-0">
								<li><strong>Nombre:</strong> <?php echo htmlspecialchars($dataToView["data"]["nombre"]); ?></li>
								<li><strong>Correo:</strong> <?php echo htmlspecialchars($dataToView["data"]["correo"]); ?></li>
								<li><strong>Teléfono:</strong> <?php echo htmlspecialchars($dataToView["data"]["telefono"] ?? 'N/A'); ?></li>
								<li><strong>Rol:</strong> 
									<?php if($dataToView["data"]["rol"] === 'admin'): ?>
										<span class="badge bg-danger">Administrador</span>
									<?php else: ?>
										<span class="badge bg-info">Usuario</span>
									<?php endif; ?>
								</li>
							</ul>
						</div>
					</div>

					<div class="alert alert-info">
						<small>
							<strong>📋 Nota:</strong> Se eliminarán todos los datos asociados a este usuario, incluyendo su historial de compras.
						</small>
					</div>

					<div class="d-flex justify-content-between">
						<a href="index.php?controller=usuario&action=listar" class="btn btn-outline-secondary">
							Cancelar
						</a>
						<button type="submit" class="btn btn-danger">
							<i class="bi bi-trash"></i> Eliminar Usuario
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
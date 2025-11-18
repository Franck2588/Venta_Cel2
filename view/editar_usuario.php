<?php
$id = $nombre = $correo = $telefono = $direccion = $rol = "";
$activo = 1;

if(isset($dataToView["data"]["id"])) $id = $dataToView["data"]["id"];
if(isset($dataToView["data"]["nombre"])) $nombre = $dataToView["data"]["nombre"];
if(isset($dataToView["data"]["correo"])) $correo = $dataToView["data"]["correo"];
if(isset($dataToView["data"]["telefono"])) $telefono = $dataToView["data"]["telefono"];
if(isset($dataToView["data"]["direccion"])) $direccion = $dataToView["data"]["direccion"];
if(isset($dataToView["data"]["rol"])) $rol = $dataToView["data"]["rol"];
if(isset($dataToView["data"]["activo"])) $activo = $dataToView["data"]["activo"];
?>

<div class="row justify-content-center">
	<div class="col-md-8">
		<?php if(isset($_GET["respuesta"]) && $_GET["respuesta"] === 'exito'): ?>
			<div class="alert alert-success alert-dismissible fade show">
				<strong>✓ Éxito!</strong> Usuario actualizado correctamente.
				<a href="index.php?controller=usuario&action=listar" class="alert-link">Ver todos los usuarios</a>
				<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
			</div>
		<?php endif; ?>

		<?php if(isset($_GET["respuesta"]) && $_GET["respuesta"] === 'error'): ?>
			<div class="alert alert-danger alert-dismissible fade show">
				<strong>✗ Error!</strong> <?php echo $_GET["mensaje"] ?? 'No se pudo actualizar el usuario'; ?>
				<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
			</div>
		<?php endif; ?>

		<div class="card shadow">
			<div class="card-header bg-primary text-white">
				<h5 class="mb-0">
					<i class="bi bi-person-gear"></i> 
					<?php echo $id ? 'Editar Usuario' : 'Nuevo Usuario'; ?>
				</h5>
			</div>
			<div class="card-body">
				<form action="index.php?controller=usuario&action=guardar" method="POST">
					<input type="hidden" name="id" value="<?php echo $id; ?>" />

					<div class="row">
						<div class="col-md-6">
							<div class="form-group mb-3">
								<label class="form-label">Nombre Completo *</label>
								<input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($nombre); ?>" required>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group mb-3">
								<label class="form-label">Correo Electrónico *</label>
								<input type="email" name="correo" class="form-control" value="<?php echo htmlspecialchars($correo); ?>" required>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-6">
							<div class="form-group mb-3">
								<label class="form-label">Teléfono</label>
								<input type="tel" name="telefono" class="form-control" value="<?php echo htmlspecialchars($telefono); ?>">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group mb-3">
								<label class="form-label">Rol *</label>
								<select name="rol" class="form-control" required>
									<option value="usuario" <?php echo $rol === 'usuario' ? 'selected' : ''; ?>>👤 Usuario</option>
									<option value="admin" <?php echo $rol === 'admin' ? 'selected' : ''; ?>>👑 Administrador</option>
								</select>
							</div>
						</div>
					</div>

					<div class="form-group mb-3">
						<label class="form-label">Dirección</label>
						<textarea name="direccion" class="form-control" rows="2"><?php echo htmlspecialchars($direccion); ?></textarea>
					</div>

					<div class="form-check mb-3">
						<input class="form-check-input" type="checkbox" name="activo" id="activo" <?php echo $activo ? 'checked' : ''; ?>>
						<label class="form-check-label" for="activo">
							Usuario Activo
						</label>
					</div>

					<?php if($id == 1): ?>
						<div class="alert alert-warning">
							<small><strong>⚠️ Advertencia:</strong> Este es el usuario administrador principal. No se puede eliminar ni cambiar ciertos datos críticos.</small>
						</div>
					<?php endif; ?>

					<hr>

					<div class="d-flex justify-content-between">
						<a href="index.php?controller=usuario&action=listar" class="btn btn-outline-secondary">
							Cancelar
						</a>
						<button type="submit" class="btn btn-primary">
							<i class="bi bi-save"></i> Guardar Cambios
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
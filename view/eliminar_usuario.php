<div class="row justify-content-center">
	<div class="col-md-6">
		<?php if($dataToView["data"]["exito"]): ?>
			<div class="alert alert-success alert-dismissible fade show">
				<h5 class="alert-heading">✓ Usuario Eliminado</h5>
				<p><?php echo $dataToView["data"]["mensaje"]; ?></p>
				<hr>
				<a href="index.php?controller=usuario&action=listar" class="btn btn-success">
					Volver a la Lista de Usuarios
				</a>
			</div>
		<?php else: ?>
			<div class="alert alert-danger alert-dismissible fade show">
				<h5 class="alert-heading">✗ Error al Eliminar</h5>
				<p><?php echo $dataToView["data"]["mensaje"]; ?></p>
				<hr>
				<a href="index.php?controller=usuario&action=listar" class="btn btn-primary">
					Volver a la Lista de Usuarios
				</a>
			</div>
		<?php endif; ?>
	</div>
</div>
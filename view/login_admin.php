<div class="row justify-content-center">
	<div class="col-md-5">
		<div class="card shadow-lg">
			<div class="card-header text-center" style="background: linear-gradient(135deg, #1f2937 0%, #111827 100%); color: white;">
				<h4 class="mb-0"><i class="bi bi-shield-lock"></i> Acceso Administrador</h4>
				<p class="mb-0 small">Panel de Control</p>
			</div>
			<div class="card-body p-4">
				<?php if(isset($dataToView["data"]["error"])): ?>
					<div class="alert alert-danger alert-dismissible fade show">
						<strong>¡Error!</strong> <?php echo $dataToView["data"]["error"]; ?>
						<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
					</div>
				<?php endif; ?>

				<div class="alert alert-warning border-0">
					<small>
						<strong><i class="bi bi-exclamation-triangle"></i> Área restringida</strong><br>
						Solo usuarios con permisos de administrador pueden acceder.
					</small>
				</div>

				<form action="index.php?controller=usuario&action=autenticar" method="POST">
					<input type="hidden" name="tipo_login" value="admin">
					
					<div class="form-group mb-3">
						<label class="form-label">
							<i class="bi bi-shield-check"></i> Correo de Administrador
						</label>
						<input type="email" name="correo" class="form-control" placeholder="admin@phonestore.com" required autofocus>
					</div>

					<div class="form-group mb-3">
						<label class="form-label">
							<i class="bi bi-key"></i> Contraseña Maestra
						</label>
						<input type="password" name="contrasena" class="form-control" placeholder="••••••••" required>
					</div>

					<div class="form-check mb-3">
						<input class="form-check-input" type="checkbox" id="recordar_admin">
						<label class="form-check-label" for="recordar_admin">
							Recordar sesión en este dispositivo
						</label>
					</div>

					<div class="d-grid gap-2 mb-3">
						<button type="submit" class="btn btn-dark btn-lg">
							<i class="bi bi-unlock"></i> Acceder al Panel
						</button>
					</div>
				</form>

				<hr>

				<div class="text-center">
					<a href="index.php?controller=usuario&action=login" class="btn btn-outline-secondary btn-sm">
						<i class="bi bi-arrow-left"></i> Volver al Login Normal
					</a>
				</div>
			</div>
			<div class="card-footer text-center text-muted small">
				<p class="mb-0"><i class="bi bi-lock"></i> Conexión segura con cifrado SSL</p>
			</div>
		</div>


	</div>
</div>

<style>
.btn-dark {
	background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
	border: none;
}

.btn-dark:hover {
	background: linear-gradient(135deg, #374151 0%, #1f2937 100%);
	transform: translateY(-2px);
	box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
}
</style>

<!-- Script para cookies con preferencia de recordar sesión -->
<script>
// Verificar si existe preferencia guardada
window.addEventListener('load', function(){
	const recordarAdmin = localStorage.getItem('recordar_admin');
	if(recordarAdmin === 'true'){
		document.getElementById('recordar_admin').checked = true;
	}
});

// Guardar preferencia en localStorage
document.getElementById('recordar_admin').addEventListener('change', function(){
	if(this.checked){
		localStorage.setItem('recordar_admin', 'true');
	} else {
		localStorage.removeItem('recordar_admin');
	}
});

// Al enviar el formulario, guardar en sessionStorage
document.querySelector('form').addEventListener('submit', function(e){
	const recordar = document.getElementById('recordar_admin').checked;
	
	sessionStorage.setItem('sesion_admin', JSON.stringify({
		tipo: 'admin',
		recordar: recordar,
		timestamp: new Date().toISOString()
	}));
});
</script>
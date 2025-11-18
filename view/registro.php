<div class="row justify-content-center">
	<div class="col-md-6">
		<div class="card shadow-lg">
			<div class="card-header text-center" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
				<h4 class="mb-0"><i class="bi bi-pencil-square"></i> Crear Cuenta Nueva</h4>
				<p class="mb-0 small">Únete a Phone Store</p>
			</div>
			<div class="card-body p-4">
				<?php if(isset($dataToView["data"]["error"])): ?>
					<div class="alert alert-danger alert-dismissible fade show">
						<strong>¡Error!</strong> <?php echo $dataToView["data"]["error"]; ?>
						<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
					</div>
				<?php endif; ?>

				<?php if(isset($dataToView["data"]["exito"])): ?>
					<div class="alert alert-success alert-dismissible fade show">
						<h5 class="alert-heading"><i class="bi bi-check-circle"></i> ¡Registro Exitoso!</h5>
						<p><?php echo $dataToView["data"]["mensaje"]; ?></p>
						<hr>
						<p class="mb-0">
							<a href="index.php?controller=usuario&action=login" class="btn btn-success">
								Ir al Login
							</a>
						</p>
					</div>
				<?php else: ?>

				<form action="index.php?controller=usuario&action=guardarRegistro" method="POST" id="formRegistro">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group mb-3">
								<label class="form-label">
									<i class="bi bi-person"></i> Nombre Completo *
								</label>
								<input type="text" name="nombre" class="form-control" placeholder="Juan Pérez" required>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group mb-3">
								<label class="form-label">
									<i class="bi bi-envelope"></i> Correo Electrónico *
								</label>
								<input type="email" name="correo" class="form-control" placeholder="tu@correo.com" required>
								<small class="text-muted">Este será tu usuario para iniciar sesión</small>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group mb-3">
								<label class="form-label">
									<i class="bi bi-phone"></i> Teléfono *
								</label>
								<input type="tel" name="telefono" class="form-control" placeholder="70123456" required>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-6">
							<div class="form-group mb-3">
								<label class="form-label">
									<i class="bi bi-lock"></i> Contraseña *
								</label>
								<input type="password" name="contrasena" id="contrasena" class="form-control" placeholder="••••••••" required minlength="6">
								<small class="text-muted">Mínimo 6 caracteres</small>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group mb-3">
								<label class="form-label">
									<i class="bi bi-lock-fill"></i> Confirmar Contraseña *
								</label>
								<input type="password" name="confirmar_contrasena" id="confirmar_contrasena" class="form-control" placeholder="••••••••" required minlength="6">
							</div>
						</div>
					</div>

					<div class="form-check mb-3">
						<input class="form-check-input" type="checkbox" id="aceptar_terminos" required>
						<label class="form-check-label" for="aceptar_terminos">
							Acepto los <a href="#" class="text-decoration-none">términos y condiciones</a>
						</label>
					</div>

					<div class="d-grid gap-2 mb-3">
						<button type="submit" class="btn btn-success btn-lg">
							<i class="bi bi-check-circle"></i> Crear Mi Cuenta
						</button>
					</div>
				</form>

				<hr>

				<div class="text-center">
					<p class="mb-0">¿Ya tienes una cuenta? 
						<a href="index.php?controller=usuario&action=login" class="text-decoration-none fw-bold">
							Iniciar Sesión
						</a>
					</p>
				</div>

				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<style>
.btn-success {
	background: linear-gradient(135deg, #10b981 0%, #059669 100%);
	border: none;
}

.btn-success:hover {
	background: linear-gradient(135deg, #059669 0%, #047857 100%);
	transform: translateY(-2px);
	box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);
}

.form-control.is-invalid {
	border-color: #ef4444;
}

.form-control.is-valid {
	border-color: #10b981;
}
</style>

<!-- Script para validación de contraseñas -->
<script>
// Validar que las contraseñas coincidan
const form = document.getElementById('formRegistro');
const contrasena = document.getElementById('contrasena');
const confirmarContrasena = document.getElementById('confirmar_contrasena');

form?.addEventListener('submit', function(e){
	if(contrasena.value !== confirmarContrasena.value){
		e.preventDefault();
		confirmarContrasena.classList.add('is-invalid');
		alert('Las contraseñas no coinciden. Por favor verifica.');
		return false;
	}
	
	// Guardar datos en sessionStorage para recuperación
	const datosRegistro = {
		nombre: form.nombre.value,
		correo: form.correo.value,
		telefono: form.telefono.value,
		fecha: new Date().toISOString()
	};
	
	sessionStorage.setItem('ultimo_registro', JSON.stringify(datosRegistro));
});

// Validación en tiempo real
confirmarContrasena?.addEventListener('input', function(){
	if(this.value === contrasena.value){
		this.classList.remove('is-invalid');
		this.classList.add('is-valid');
	} else {
		this.classList.remove('is-valid');
		this.classList.add('is-invalid');
	}
});

// Mostrar fuerza de contraseña
contrasena?.addEventListener('input', function(){
	const fuerza = calcularFuerzaContrasena(this.value);
	// Aquí podrías añadir un indicador visual de fuerza
});

function calcularFuerzaContrasena(password){
	let fuerza = 0;
	if(password.length >= 8) fuerza++;
	if(/[a-z]/.test(password)) fuerza++;
	if(/[A-Z]/.test(password)) fuerza++;
	if(/[0-9]/.test(password)) fuerza++;
	if(/[^a-zA-Z0-9]/.test(password)) fuerza++;
	return fuerza;
}
</script>
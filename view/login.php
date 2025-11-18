<div class="row justify-content-center">
	<div class="col-md-5">
		<div class="card shadow-lg">
			<div class="card-header text-center" style="background: linear-gradient(135deg, #ea6666ff 0%, #a24b4bff 100%); color: white;">
				<h4 class="mb-0"><i class="bi bi-phone"></i> Phone Store</h4>
				<p class="mb-0 small">Bienvenido de vuelta</p>
			</div>
			<div class="card-body p-4">
				<!-- Mensaje de sesión cerrada -->
				<?php if(isset($_GET['sesion']) && $_GET['sesion'] === 'cerrada'): ?>
					<div class="alert alert-success alert-dismissible fade show">
						<strong><i class="bi bi-check-circle"></i> Sesión cerrada correctamente</strong><br>
						Has cerrado sesión de forma segura.
						<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
					</div>
				<?php endif; ?>
				
				<?php if(isset($dataToView["data"]["error"])): ?>
					<div class="alert alert-danger alert-dismissible fade show">
						<strong>¡Error!</strong> <?php echo $dataToView["data"]["error"]; ?>
						<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
					</div>
				<?php endif; ?>

				<form action="index.php?controller=usuario&action=autenticar" method="POST">
					<div class="form-group mb-3">
						<label class="form-label">
							<i class="bi bi-envelope"></i> Correo Electrónico
						</label>
						<input type="email" name="correo" class="form-control" placeholder="tu@correo.com" required autofocus>
					</div>

					<div class="form-group mb-3">
						<label class="form-label">
							<i class="bi bi-lock"></i> Contraseña
						</label>
						<input type="password" name="contrasena" class="form-control" placeholder="••••••••" required>
					</div>

					<div class="d-grid gap-2 mb-3">
						<button type="submit" class="btn btn-primary btn-lg">
							Iniciar Sesión
						</button>
					</div>
				</form>

				<hr>

				<div class="row text-center">
					<div class="col-md-6 mb-2">
						<a href="index.php?controller=usuario&action=loginAdmin" class="btn btn-outline-secondary btn-sm w-100">
							<i class="bi bi-shield-lock"></i> Ingresar como Administrador
						</a>
					</div>
					<div class="col-md-6 mb-2">
						<a href="index.php?controller=usuario&action=registro" class="btn btn-outline-primary btn-sm w-100">
							<i class="bi bi-pencil-square"></i> Crear Nuevo Usuario
						</a>
					</div>
				</div>
			</div>
			<div class="card-footer text-center text-muted small">
				<p class="mb-0">¿Olvidaste tu contraseña? <a href="#" class="text-decoration-none">Recuperar acceso</a></p>
			</div>
		</div>

		
	</div>
</div>

<style>
.card {
	border: none;
	border-radius: 15px;
	overflow: hidden;
}

.form-control:focus {
	border-color: #000f52ff;
	box-shadow: 0 0 0 0.2rem rgba(7, 42, 197, 0.25);
}

.btn-primary {
	background: linear-gradient(135deg, #66eac2ff 0%, #4ba279ff 100%);
	border: none;
}

.btn-primary:hover {
	background: linear-gradient(135deg, #add355ff 0%, #568a42ff 100%);
	transform: translateY(-2px);
	box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}
</style>

<!-- Script para manejar SessionStorage -->
<script>
// Limpiar sessionStorage al cargar el login
if(sessionStorage.getItem('usuario_sesion')){
	sessionStorage.removeItem('usuario_sesion');
}

// Limpiar sessionStorage de admin si existe
if(sessionStorage.getItem('sesion_admin')){
	sessionStorage.removeItem('sesion_admin');
}

// Verificar si viene de un cierre de sesión
const urlParams = new URLSearchParams(window.location.search);
if(urlParams.get('sesion') === 'cerrada'){
	// Limpiar TODO el almacenamiento
	sessionStorage.clear();
	// Mostrar mensaje de sesión cerrada
	console.log('✓ Sesión cerrada correctamente - Almacenamiento limpiado');
}

// Guardar intento de login en sessionStorage
document.querySelector('form').addEventListener('submit', function(e){
	const correo = document.querySelector('input[name="correo"]').value;
	const timestamp = new Date().toISOString();
	
	// Guardar en sessionStorage
	sessionStorage.setItem('ultimo_intento_login', JSON.stringify({
		correo: correo,
		fecha: timestamp
	}));
});
</script>
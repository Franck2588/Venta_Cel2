<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Phone Store - <?php echo $controller->page_title; ?></title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	<!-- Bootstrap Icons -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
	<?php
	// Verificar sesión activa
	if(session_status() === PHP_SESSION_NONE){
		session_start();
	}
	
	$usuarioNombre = $_SESSION['usuario_nombre'] ?? $_COOKIE['usuario_nombre'] ?? null;
	$usuarioRol = $_SESSION['usuario_rol'] ?? $_COOKIE['usuario_rol'] ?? null;
	$sesionActiva = $usuarioNombre !== null;
	?>
	
	<!-- Barra de Navegación Superior -->
	<?php if($sesionActiva): ?>
	<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
		<div class="container-fluid">
			<a class="navbar-brand fw-bold" href="index.php">
				<i class="bi bi-phone"></i> Phone Store
			</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav me-auto">
					<?php if($usuarioRol === 'admin'): ?>
						<!-- Menú Administrador -->
						<li class="nav-item">
							<a class="nav-link" href="index.php?controller=ventas&action=dashboard">
								<i class="bi bi-graph-up"></i> Dashboard
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="index.php?controller=phone&action=list">
								<i class="bi bi-box-seam"></i> Productos
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="index.php?controller=usuario&action=listar">
								<i class="bi bi-people"></i> Usuarios
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="index.php?controller=ventas&action=listar">
								<i class="bi bi-currency-dollar"></i> Ventas
							</a>
						</li>
					<?php else: ?>
						<!-- Menú Usuario -->
						<li class="nav-item">
							<a class="nav-link" href="index.php?controller=phone&action=catalogo">
								<i class="bi bi-shop"></i> Catálogo
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="index.php?controller=carrito&action=misCompras">
								<i class="bi bi-bag-check"></i> Mis Compras
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="index.php?controller=carrito&action=ver">
								<i class="bi bi-cart3"></i> Carrito
							</a>
						</li>
					<?php endif; ?>
				</ul>
				<ul class="navbar-nav">
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
							<i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($usuarioNombre); ?>
							<?php if($usuarioRol === 'admin'): ?>
								<span class="badge bg-danger">Admin</span>
							<?php endif; ?>
						</a>
						<ul class="dropdown-menu dropdown-menu-end">
							<li>
								<a class="dropdown-item" href="index.php?controller=usuario&action=perfil">
									<i class="bi bi-person"></i> Mi Perfil
								</a>
							</li>
							<li><hr class="dropdown-divider"></li>
							<li>
								<a class="dropdown-item text-danger" href="#" onclick="confirmarCerrarSesion(event)">
									<i class="bi bi-box-arrow-right"></i> Cerrar Sesión
								</a>
							</li>
						</ul>
					</li>
				</ul>
			</div>
		</div>
	</nav>
	<?php endif; ?>
	
	<div class="container">
		<header class="mb-5">
			<div class="p-5 text-center header-gradient" style="margin-top: <?php echo $sesionActiva ? '20px' : '58px'; ?>;">
				<h1 class="mb-3"><?php echo $controller->page_title; ?></h1>
				<?php if($sesionActiva && $usuarioRol): ?>
					<h6 class="mb-0 opacity-75">
						<?php echo $usuarioRol === 'admin' ? '<i class="bi bi-shield-check"></i> Panel de Administración' : '<i class="bi bi-cart-check"></i> Tienda Online'; ?>
					</h6>
				<?php endif; ?>
			</div>
		</header>

<script>
// Función para confirmar cierre de sesión
function confirmarCerrarSesion(event) {
	event.preventDefault();
	
	if(confirm('¿Estás seguro que deseas cerrar sesión?')) {
		// Limpiar todos los datos de almacenamiento
		localStorage.clear();
		sessionStorage.clear();
		
		// Redirigir al cierre de sesión
		window.location.href = 'index.php?controller=usuario&action=cerrarSesion';
	}
}
</script>